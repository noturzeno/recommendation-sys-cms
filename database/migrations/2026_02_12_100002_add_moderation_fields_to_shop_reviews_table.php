<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('shop_reviews', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('shop_id')->constrained('users')->nullOnDelete();
            $table->json('images')->nullable()->after('comment');
            $table->string('status', 20)->default('pending')->after('images');
            $table->text('admin_reply')->nullable()->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('shop_reviews', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn(['images', 'status', 'admin_reply']);
        });
    }
};
