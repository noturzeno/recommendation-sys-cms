<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->string('public_membership_number', 24)->nullable()->unique()->after('remember_token');
        });

        Schema::create('customer_claimed_simple_coupons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();
            $table->foreignId('simple_coupon_id')->constrained('simple_coupons')->cascadeOnDelete();
            $table->timestamp('claimed_at')->useCurrent();
            $table->timestamp('voided_at')->nullable();
            $table->string('not_applicable_reason', 500)->nullable();
            $table->timestamps();

            $table->unique(['customer_id', 'simple_coupon_id'], 'ccsc_customer_coupon_unique');
        });

        // Back-fill membership numbers for existing customers (SQLite + MySQL)
        $ids = DB::table('customers')
            ->where(function ($query) {
                $query->whereNull('public_membership_number')
                    ->orWhere('public_membership_number', '');
            })
            ->pluck('id');

        foreach ($ids as $id) {
            $code = self::allocateUniqueMembershipCode();
            DB::table('customers')->where('id', $id)->update([
                'public_membership_number' => $code,
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_claimed_simple_coupons');

        Schema::table('customers', function (Blueprint $table) {
            $table->dropUnique(['public_membership_number']);
            $table->dropColumn('public_membership_number');
        });
    }

    private static function allocateUniqueMembershipCode(): string
    {
        do {
            $code = 'XB-'.Str::upper(Str::random(8));
        } while (
            Schema::hasTable('customers') &&
            DB::table('customers')->where('public_membership_number', $code)->exists()
        );

        return $code;
    }
};
