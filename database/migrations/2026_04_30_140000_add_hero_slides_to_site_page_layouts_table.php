<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('site_page_layouts', function (Blueprint $table) {
            $table->json('hero_slides')->nullable();
        });

        DB::table('site_page_layouts')->whereNull('hero_slides')->update([
            'hero_slides' => json_encode([]),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('site_page_layouts', function (Blueprint $table) {
            $table->dropColumn('hero_slides');
        });
    }
};
