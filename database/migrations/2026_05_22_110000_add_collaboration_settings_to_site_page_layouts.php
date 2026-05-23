<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_page_layouts', function (Blueprint $table) {
            $table->json('collaboration_settings')->nullable()->after('home_settings');
        });
    }

    public function down(): void
    {
        Schema::table('site_page_layouts', function (Blueprint $table) {
            $table->dropColumn('collaboration_settings');
        });
    }
};
