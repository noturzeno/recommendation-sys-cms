<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_page_layouts', function (Blueprint $table) {
            $table->json('home_category_carousel')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('site_page_layouts', function (Blueprint $table) {
            $table->dropColumn('home_category_carousel');
        });
    }
};
