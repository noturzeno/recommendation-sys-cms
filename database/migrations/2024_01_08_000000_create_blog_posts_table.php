<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blog_posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admin_id')->constrained('users')->onDelete('cascade');
            $table->string('title_en');
            $table->string('title_tc');
            $table->longText('content_en');
            $table->longText('content_tc');
            $table->string('image_url')->nullable();
            $table->string('meta_title_en')->nullable();
            $table->string('meta_title_tc')->nullable();
            $table->text('meta_description_en')->nullable();
            $table->text('meta_description_tc')->nullable();
            $table->string('meta_image')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blog_posts');
    }
};
