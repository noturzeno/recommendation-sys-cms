<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shops', function (Blueprint $table) {
            $table->boolean('is_sponsored')->default(false)->after('is_recommended');
            $table->unsignedInteger('sponsorship_sort_order')->default(0)->after('is_sponsored');
        });
    }

    public function down(): void
    {
        Schema::table('shops', function (Blueprint $table) {
            $table->dropColumn(['is_sponsored', 'sponsorship_sort_order']);
        });
    }
};
