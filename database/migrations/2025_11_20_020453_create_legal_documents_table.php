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
        Schema::create('legal_documents', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['privacy', 'terms_and_conditions'])->comment('Document type: privacy or terms_and_conditions');
            $table->date('updated_date')->nullable();
            $table->string('banner_image')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Indexes for better query performance
            $table->index('type');
        });

        Schema::create('legal_document_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('legal_document_id')
                ->constrained('legal_documents')
                ->onDelete('cascade');
            $table->string('locale')->index();
            $table->longText('description')->nullable();
            $table->timestamps();

            // Unique constraint to ensure one translation per locale per document
            $table->unique(['legal_document_id', 'locale'], 'legal_document_trans_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('legal_document_translations');
        Schema::dropIfExists('legal_documents');
    }
};
