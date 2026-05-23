<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Backfill name_en from name_tc where name_en is null
        DB::table('blog_categories')
            ->whereNull('name_en')
            ->update(['name_en' => DB::raw('name_tc')]);

        Schema::table('blog_categories', function (Blueprint $table) {
            $table->dropColumn('name_tc');
        });
    }

    public function down(): void
    {
        Schema::table('blog_categories', function (Blueprint $table) {
            $table->string('name_tc')->after('id');
        });
        DB::table('blog_categories')->update(['name_tc' => DB::raw('name_en')]);
    }
};
