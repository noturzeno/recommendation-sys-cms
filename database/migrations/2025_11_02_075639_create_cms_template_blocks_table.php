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
        Schema::create('cms_template_blocks', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->foreignId('template_id')
                ->constrained('cms_templates')
                ->cascadeOnDelete();

            $table->string('block_type', 255);
            $table->json('content');
            $table->enum('width', ['full', 'two-thirds', 'half', 'third', 'quarter'])->default('full');
            $table->unsignedInteger('order')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cms_template_blocks');
    }
};
