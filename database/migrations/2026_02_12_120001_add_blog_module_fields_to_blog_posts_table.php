<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('blog_posts', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('title_tc');
            $table->text('excerpt_en')->nullable()->after('content_tc');
            $table->text('excerpt_tc')->nullable()->after('excerpt_en');
            $table->foreignId('blog_category_id')->nullable()->after('admin_id')->constrained('blog_categories')->nullOnDelete();
            $table->string('status', 20)->default('draft')->after('published_at'); // draft, published, archived
            $table->unsignedInteger('views_count')->default(0)->after('status');
            $table->unsignedInteger('likes_count')->default(0)->after('views_count');
            $table->boolean('is_featured')->default(false)->after('likes_count');
            $table->string('featured_image_url')->nullable()->after('image_url'); // hero image for single post
        });

        // Add unique slug index after migration (slug can be null for legacy rows)
        Schema::table('blog_posts', function (Blueprint $table) {
            $table->unique('slug');
        });
    }

    public function down(): void
    {
        Schema::table('blog_posts', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropForeign(['blog_category_id']);
            $table->dropColumn([
                'slug',
                'excerpt_en',
                'excerpt_tc',
                'blog_category_id',
                'status',
                'views_count',
                'likes_count',
                'is_featured',
                'featured_image_url',
            ]);
        });
    }
};
