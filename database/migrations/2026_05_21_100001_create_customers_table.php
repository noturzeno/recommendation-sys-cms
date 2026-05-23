<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('username')->unique()->nullable();
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password')->nullable();
            $table->boolean('is_blacklisted')->default(false);
            $table->enum('account_status', ['invited', 'expired', 'pending', 'active', 'inactive', 'suspended'])->default('invited');
            $table->date('dob')->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('whatsapp', 20)->nullable();
            $table->string('profile_image')->nullable();
            $table->text('bio')->nullable();
            $table->json('preferences')->nullable();
            $table->string('timezone', 50)->default('UTC');
            $table->string('language', 10)->default('en');
            $table->string('date_format', 20)->default('Y-m-d');
            $table->string('time_format', 10)->default('24h');
            $table->boolean('email_notifications')->default(true);
            $table->boolean('push_notifications')->default(true);
            $table->boolean('sms_notifications')->default(false);
            $table->string('theme', 20)->default('light');
            $table->integer('items_per_page')->default(15);
            $table->boolean('auto_save')->default(true);
            $table->boolean('show_tooltips')->default(true);
            $table->boolean('compact_mode')->default(false);
            // Merged from user_customers extension
            $table->enum('member_level', ['bronze', 'silver', 'gold', 'platinum'])->default('bronze');
            $table->foreignId('region_id')->nullable()->constrained('regions')->nullOnDelete();
            $table->foreignId('district_id')->nullable()->constrained('districts')->nullOnDelete();
            $table->foreignId('area_id')->nullable()->constrained('areas')->nullOnDelete();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('customer_password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_password_reset_tokens');
        Schema::dropIfExists('customers');
    }
};
