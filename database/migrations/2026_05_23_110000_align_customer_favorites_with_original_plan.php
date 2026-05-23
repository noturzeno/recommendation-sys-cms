<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('customer_blog_post_favorites')) {
            Schema::create('customer_blog_post_favorites', function (Blueprint $table) {
                $table->id();
                $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();
                $table->foreignId('blog_post_id')->constrained('blog_posts')->cascadeOnDelete();
                $table->timestamp('favorited_at')->useCurrent();
                $table->timestamps();

                $table->unique(['customer_id', 'blog_post_id'], 'cbpf_customer_blog_post_unique');
            });
        }

        if (Schema::hasTable('blog_categories') && ! Schema::hasColumn('blog_categories', 'portal_section')) {
            Schema::table('blog_categories', function (Blueprint $table) {
                $table->string('portal_section', 20)->nullable()->after('slug');
            });
        }

        if (Schema::hasTable('blog_posts') && ! Schema::hasColumn('blog_posts', 'guide_badge_type')) {
            Schema::table('blog_posts', function (Blueprint $table) {
                $table->string('guide_badge_type', 30)->nullable()->after('is_sponsored');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('blog_posts') && Schema::hasColumn('blog_posts', 'guide_badge_type')) {
            Schema::table('blog_posts', function (Blueprint $table) {
                $table->dropColumn('guide_badge_type');
            });
        }

        if (Schema::hasTable('blog_categories') && Schema::hasColumn('blog_categories', 'portal_section')) {
            Schema::table('blog_categories', function (Blueprint $table) {
                $table->dropColumn('portal_section');
            });
        }

        Schema::dropIfExists('customer_blog_post_favorites');
    }
};
