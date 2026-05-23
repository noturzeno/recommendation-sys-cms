<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('coupons', function (Blueprint $table) {
            $table->dropForeign(['owner_shop_id']);
        });

        Schema::table('coupons', function (Blueprint $table) {
            $table->unsignedBigInteger('issuer_shop_id')->nullable()->after('coupon_id');
            $table->string('title')->nullable()->after('issuer_shop_id');
            $table->string('promo_code')->nullable()->after('title');
            $table->text('terms_conditions')->nullable()->after('promo_code');
            $table->dateTime('expiry_date')->nullable()->after('terms_conditions');
            $table->unsignedInteger('user_limit')->nullable()->after('expiry_date')->comment('Max per user');
        });

        DB::table('coupons')->update([
            'issuer_shop_id' => DB::raw('owner_shop_id'),
            'title' => DB::raw('coupon_name'),
            'promo_code' => DB::raw('coupon_code'),
            'expiry_date' => DB::raw('end_date'),
            'user_limit' => DB::raw('max_uses_per_customer'),
        ]);

        Schema::table('coupons', function (Blueprint $table) {
            $table->dropColumn('owner_shop_id');
            $table->foreign('issuer_shop_id')->references('id')->on('shops')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('coupons', function (Blueprint $table) {
            $table->dropForeign(['issuer_shop_id']);
        });

        Schema::table('coupons', function (Blueprint $table) {
            $table->unsignedBigInteger('owner_shop_id')->nullable()->after('coupon_id');
        });

        DB::table('coupons')->update(['owner_shop_id' => DB::raw('issuer_shop_id')]);

        Schema::table('coupons', function (Blueprint $table) {
            $table->dropColumn(['issuer_shop_id', 'title', 'promo_code', 'terms_conditions', 'expiry_date', 'user_limit']);
            $table->foreign('owner_shop_id')->references('id')->on('shops')->onDelete('set null');
        });
    }
};
