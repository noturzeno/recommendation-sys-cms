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
        Schema::create('click_trackings', function (Blueprint $table) {
            $table->id();
            $table->string('event_type'); // 'course_click', 'timeslot_click', 'vendor_click', 'filter_click'
            $table->string('element_type'); // 'course_card', 'course_title', 'course_image', 'timeslot', 'vendor_name', 'vendor_info', 'filter_option'
            $table->string('element_id')->nullable(); // ID of the clicked element (course_id, timeslot_id, vendor_id, filter_value)
            $table->string('element_name')->nullable(); // Human-readable name of the element
            $table->string('page_url'); // URL where the click occurred
            $table->string('referrer_url')->nullable(); // Previous page URL
            $table->string('user_agent')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('session_id')->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->json('metadata')->nullable(); // Additional data like filter values, search terms, etc.
            $table->timestamp('clicked_at');
            $table->timestamps();

            // Indexes for better performance
            $table->index(['event_type', 'clicked_at']);
            $table->index(['element_type', 'element_id']);
            $table->index(['user_id', 'clicked_at']);
            $table->index('session_id');
            $table->index('clicked_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('click_trackings');
    }
};
