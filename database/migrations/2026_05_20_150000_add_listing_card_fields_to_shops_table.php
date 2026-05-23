<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shops', function (Blueprint $table) {
            $table->string('card_badge', 100)->nullable()->after('is_recommended');
            $table->string('promo_highlight', 100)->nullable()->after('card_badge');
            $table->string('promo_highlight_2', 100)->nullable()->after('promo_highlight');
            $table->unsignedInteger('listing_sort_order')->default(0)->after('promo_highlight_2');
        });
    }

    public function down(): void
    {
        Schema::table('shops', function (Blueprint $table) {
            $table->dropColumn([
                'card_badge',
                'promo_highlight',
                'promo_highlight_2',
                'listing_sort_order',
            ]);
        });
    }
};
