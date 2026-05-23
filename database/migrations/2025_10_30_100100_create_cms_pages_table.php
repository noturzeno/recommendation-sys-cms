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
        Schema::create('cms_pages', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('title', 255);
            $table->string('slug', 255)->unique();

            $table->foreignId('author_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('template_id')
                ->nullable()
                ->constrained('cms_templates')
                ->restrictOnDelete();

            $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
            $table->string('seo_title', 255)->nullable();
            $table->text('seo_description')->nullable();
            $table->text('custom_css')->nullable();
            $table->string('body_bg_color', 7)->nullable();
            $table->string('card_bg_color', 7)->nullable();
            $table->timestamp('published_at')->nullable();

            $table->timestamps();

            // Add index on published_at for faster queries in scheduled publishing
            $table->index('published_at');

            // Add composite index on (status, published_at) for even better performance
            // when querying for scheduled pages (status = draft AND published_at <= now)
            $table->index(['status', 'published_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cms_pages');
    }
};
