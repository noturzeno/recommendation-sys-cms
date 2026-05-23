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
        Schema::create('system_health_metrics', function (Blueprint $table) {
            $table->id();
            $table->string('component'); // database, cache, storage, memory, cpu
            $table->enum('status', ['healthy', 'warning', 'critical'])->default('healthy');
            $table->string('status_color')->default('green'); // green, yellow, red
            $table->text('status_text')->nullable(); // Human-readable status
            $table->decimal('usage_percentage', 5, 2)->nullable(); // For storage, memory, cpu
            $table->text('metadata')->nullable(); // JSON data for additional metrics
            $table->string('response_time')->nullable(); // For database, in milliseconds
            $table->text('error_message')->nullable(); // Error details if any
            $table->timestamps();

            // Indexes for better performance
            $table->index('component');
            $table->index('status');
            $table->index('created_at');
            $table->index(['component', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('system_health_metrics');
    }
};
