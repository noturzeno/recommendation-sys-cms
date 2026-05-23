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
        Schema::create('cms_page_blocks', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->foreignId('page_id')
                ->constrained('cms_pages')
                ->cascadeOnDelete();

            $table->string('block_type', 255);
            $table->json('content');
            $table->enum('width', ['full', 'two-thirds', 'half', 'third', 'quarter'])->default('full');
            $table->unsignedInteger('order')->default(0);
            $table->text('note')->nullable();
            $table->json('visibility_rules')->nullable();

            $table->timestamps();

            // Add composite index on (page_id, order) to optimize sorting queries
            $table->index(['page_id', 'order'], 'idx_page_blocks_page_order');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cms_page_blocks');
    }
};
