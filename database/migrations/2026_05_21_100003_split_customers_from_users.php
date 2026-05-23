<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('customers')) {
            return;
        }

        Schema::disableForeignKeyConstraints();

        try {
            $customerUserIds = DB::table('users')->where('role', 'customer')->pluck('id')->all();

            if ($customerUserIds !== []) {
                $this->copyUsersToCustomers();
            }

            if (Schema::hasTable('user_customers')) {
                Schema::drop('user_customers');
            }

            if ($customerUserIds !== []) {
                DB::table('personal_access_tokens')
                    ->where('tokenable_type', 'App\\Models\\User')
                    ->whereIn('tokenable_id', $customerUserIds)
                    ->delete();
            }

            // Retarget schema to `customers` even when there are no migrated rows (fresh installs).
            $this->retargetCustomerForeignKeys();
            $this->migrateUserCouponsToCustomerId();
            $this->migrateShopReviewsReviewerToCustomer();

            $this->migrateActivityLogs($customerUserIds);
            $this->migrateLoginSessions($customerUserIds);
            $this->migrateOnboardingProgress($customerUserIds);
            $this->migrateClickTrackings($customerUserIds);

            $this->cleanupSpatieRolesForCustomerUsers($customerUserIds);

            if ($customerUserIds !== []) {
                DB::table('users')->whereIn('id', $customerUserIds)->delete();
            }

            $this->narrowUsersRoleEnumMysql();
        } finally {
            Schema::enableForeignKeyConstraints();
        }
    }

    public function down(): void
    {
        // Irreversible data split.
    }

    private function copyUsersToCustomers(): void
    {
        $hasWhatsapp = Schema::hasColumn('users', 'whatsapp');

        $users = DB::table('users')->where('role', 'customer')->get();

        foreach ($users as $u) {
            $uc = DB::table('user_customers')->where('user_id', $u->id)->first();

            DB::table('customers')->insert([
                'id' => $u->id,
                'name' => $u->name,
                'username' => $u->username,
                'email' => $u->email,
                'email_verified_at' => $u->email_verified_at,
                'password' => $u->password,
                'is_blacklisted' => $u->is_blacklisted,
                'account_status' => $u->account_status,
                'dob' => $u->dob,
                'phone' => $u->phone,
                'whatsapp' => $hasWhatsapp ? ($u->whatsapp ?? null) : null,
                'profile_image' => $u->profile_image,
                'bio' => $u->bio,
                'preferences' => $u->preferences,
                'timezone' => $u->timezone,
                'language' => $u->language,
                'date_format' => $u->date_format,
                'time_format' => $u->time_format,
                'email_notifications' => $u->email_notifications,
                'push_notifications' => $u->push_notifications,
                'sms_notifications' => $u->sms_notifications,
                'theme' => $u->theme,
                'items_per_page' => $u->items_per_page,
                'auto_save' => $u->auto_save,
                'show_tooltips' => $u->show_tooltips,
                'compact_mode' => $u->compact_mode,
                'member_level' => $uc?->member_level ?? 'bronze',
                'region_id' => $uc?->region_id ?? null,
                'district_id' => $uc?->district_id ?? null,
                'area_id' => $uc?->area_id ?? null,
                'remember_token' => $u->remember_token,
                'created_at' => $u->created_at,
                'updated_at' => $u->updated_at,
            ]);
        }
    }

    private function retargetCustomerForeignKeys(): void
    {
        if (Schema::hasTable('reviews')) {
            Schema::table('reviews', function (Blueprint $table) {
                $table->dropForeign(['customer_id']);
            });
            Schema::table('reviews', function (Blueprint $table) {
                $table->foreign('customer_id')->references('id')->on('customers')->cascadeOnDelete();
            });
        }

        if (Schema::hasTable('customer_coupon_assignments')) {
            Schema::table('customer_coupon_assignments', function (Blueprint $table) {
                $table->dropForeign(['customer_id']);
            });
            Schema::table('customer_coupon_assignments', function (Blueprint $table) {
                $table->foreign('customer_id')->references('id')->on('customers')->cascadeOnDelete();
            });
        }
    }

    private function migrateUserCouponsToCustomerId(): void
    {
        if (! Schema::hasTable('user_coupons')) {
            return;
        }

        Schema::table('user_coupons', function (Blueprint $table) {
            $table->unsignedBigInteger('customer_id')->nullable()->after('id');
        });

        DB::statement('UPDATE user_coupons SET customer_id = user_id WHERE user_id IS NOT NULL');

        Schema::table('user_coupons', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });

        Schema::table('user_coupons', function (Blueprint $table) {
            $table->foreign('customer_id')->references('id')->on('customers')->cascadeOnDelete();
        });
    }

    private function migrateShopReviewsReviewerToCustomer(): void
    {
        if (! Schema::hasTable('shop_reviews') || ! Schema::hasColumn('shop_reviews', 'user_id')) {
            return;
        }

        Schema::table('shop_reviews', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });

        Schema::table('shop_reviews', function (Blueprint $table) {
            $table->renameColumn('user_id', 'customer_id');
        });

        Schema::table('shop_reviews', function (Blueprint $table) {
            $table->foreign('customer_id')->references('id')->on('customers')->nullOnDelete();
        });
    }

    /**
     * @param  array<int, int|string>  $customerUserIds
     */
    private function migrateActivityLogs(array $customerUserIds): void
    {
        if (! Schema::hasTable('activity_logs')) {
            return;
        }

        Schema::table('activity_logs', function (Blueprint $table) {
            $table->unsignedBigInteger('customer_id')->nullable()->after('user_id');
        });

        if ($customerUserIds !== []) {
            DB::table('activity_logs')
                ->whereIn('user_id', $customerUserIds)
                ->update([
                    'customer_id' => DB::raw('user_id'),
                    'user_id' => null,
                ]);
        }

        Schema::table('activity_logs', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });

        if (Schema::getConnection()->getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE activity_logs MODIFY user_id BIGINT UNSIGNED NULL');
        } elseif (Schema::getConnection()->getDriverName() === 'sqlite') {
            $this->sqliteRebuildActivityLogs();
        }

        Schema::table('activity_logs', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('customer_id')->references('id')->on('customers')->nullOnDelete();
        });
    }

    private function sqliteRebuildActivityLogs(): void
    {
        DB::statement('CREATE TABLE activity_logs_rev (
            id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
            user_id INTEGER NULL,
            customer_id INTEGER NULL,
            action VARCHAR NOT NULL,
            model_type VARCHAR NULL,
            model_id INTEGER NULL,
            description VARCHAR NOT NULL,
            properties TEXT NULL,
            ip_address VARCHAR NULL,
            user_agent VARCHAR NULL,
            url VARCHAR NULL,
            method VARCHAR NULL,
            created_at DATETIME NULL,
            updated_at DATETIME NULL
        )');

        DB::statement(
            'INSERT INTO activity_logs_rev (id, user_id, customer_id, action, model_type, model_id, description, properties, ip_address, user_agent, url, method, created_at, updated_at)
            SELECT id, user_id, customer_id, action, model_type, model_id, description, properties, ip_address, user_agent, url, method, created_at, updated_at FROM activity_logs'
        );

        Schema::drop('activity_logs');
        Schema::rename('activity_logs_rev', 'activity_logs');

        Schema::table('activity_logs', function (Blueprint $table) {
            $table->index(['user_id', 'created_at']);
            $table->index(['model_type', 'model_id']);
            $table->index('action');
        });
    }

    /**
     * @param  array<int, int|string>  $customerUserIds
     */
    private function migrateLoginSessions(array $customerUserIds): void
    {
        if (! Schema::hasTable('user_login_sessions')) {
            return;
        }

        Schema::table('user_login_sessions', function (Blueprint $table) {
            $table->unsignedBigInteger('customer_id')->nullable()->after('user_id');
        });

        if ($customerUserIds !== []) {
            DB::table('user_login_sessions')
                ->whereIn('user_id', $customerUserIds)
                ->update([
                    'customer_id' => DB::raw('user_id'),
                    'user_id' => null,
                ]);
        }

        Schema::table('user_login_sessions', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });

        if (Schema::getConnection()->getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE user_login_sessions MODIFY user_id BIGINT UNSIGNED NULL');
        } elseif (Schema::getConnection()->getDriverName() === 'sqlite') {
            $this->sqliteRebuildLoginSessions();
        }

        Schema::table('user_login_sessions', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('customer_id')->references('id')->on('customers')->cascadeOnDelete();
        });
    }

    private function sqliteRebuildLoginSessions(): void
    {
        DB::statement('CREATE TABLE user_login_sessions_rev (
            id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
            user_id INTEGER NULL,
            customer_id INTEGER NULL,
            ip_address VARCHAR NULL,
            user_agent TEXT NULL,
            device_type VARCHAR NULL,
            browser VARCHAR NULL,
            operating_system VARCHAR NULL,
            country VARCHAR NULL,
            city VARCHAR NULL,
            login_at DATETIME NOT NULL,
            logout_at DATETIME NULL,
            last_activity_at DATETIME NULL,
            is_active TINYINT(1) NOT NULL DEFAULT 1,
            session_id VARCHAR NULL,
            additional_data TEXT NULL,
            created_at DATETIME NULL,
            updated_at DATETIME NULL
        )');

        DB::statement(
            'INSERT INTO user_login_sessions_rev (id, user_id, customer_id, ip_address, user_agent, device_type, browser, operating_system, country, city, login_at, logout_at, last_activity_at, is_active, session_id, additional_data, created_at, updated_at)
            SELECT id, user_id, customer_id, ip_address, user_agent, device_type, browser, operating_system, country, city, login_at, logout_at, last_activity_at, is_active, session_id, additional_data, created_at, updated_at FROM user_login_sessions'
        );

        Schema::drop('user_login_sessions');
        Schema::rename('user_login_sessions_rev', 'user_login_sessions');

        Schema::table('user_login_sessions', function (Blueprint $table) {
            $table->index(['user_id', 'login_at']);
            $table->index(['is_active', 'login_at']);
            $table->index('session_id');
        });
    }

    /**
     * @param  array<int, int|string>  $customerUserIds
     */
    private function migrateOnboardingProgress(array $customerUserIds): void
    {
        if (! Schema::hasTable('user_onboarding_progress')) {
            return;
        }

        if ($customerUserIds !== []) {
            DB::table('user_onboarding_progress')->whereNotIn('user_id', $customerUserIds)->delete();
        } else {
            DB::table('user_onboarding_progress')->delete();
        }

        // MySQL requires dropping FK before dropping the composite unique that backs it.
        Schema::table('user_onboarding_progress', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });

        Schema::table('user_onboarding_progress', function (Blueprint $table) {
            $table->dropUnique(['user_id', 'flow_name']);
        });

        Schema::table('user_onboarding_progress', function (Blueprint $table) {
            $table->renameColumn('user_id', 'customer_id');
        });

        Schema::table('user_onboarding_progress', function (Blueprint $table) {
            $table->foreign('customer_id')->references('id')->on('customers')->cascadeOnDelete();
            $table->unique(['customer_id', 'flow_name']);
        });
    }

    /**
     * @param  array<int, int|string>  $customerUserIds
     */
    private function migrateClickTrackings(array $customerUserIds): void
    {
        if (! Schema::hasTable('click_trackings')) {
            return;
        }

        Schema::table('click_trackings', function (Blueprint $table) {
            $table->unsignedBigInteger('customer_id')->nullable()->after('user_id');
        });

        if ($customerUserIds !== []) {
            DB::table('click_trackings')
                ->whereIn('user_id', $customerUserIds)
                ->update([
                    'customer_id' => DB::raw('user_id'),
                    'user_id' => null,
                ]);
        }

        Schema::table('click_trackings', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });

        Schema::table('click_trackings', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
            $table->foreign('customer_id')->references('id')->on('customers')->nullOnDelete();
        });
    }

    /**
     * @param  array<int, int|string>  $customerUserIds
     */
    private function cleanupSpatieRolesForCustomerUsers(array $customerUserIds): void
    {
        if ($customerUserIds === [] || ! Schema::hasTable('model_has_roles')) {
            return;
        }

        DB::table('model_has_roles')
            ->where('model_type', 'App\\Models\\User')
            ->whereIn('model_id', $customerUserIds)
            ->delete();
    }

    private function narrowUsersRoleEnumMysql(): void
    {
        if (Schema::getConnection()->getDriverName() !== 'mysql') {
            return;
        }

        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin','vendor') NOT NULL DEFAULT 'admin'");
    }
};
