<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('merchant_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('request_type', 64)->default('new_shop');
            $table->string('name_tc', 255);
            $table->string('name_en', 255)->nullable();
            $table->foreignId('region_id')->nullable()->constrained('regions')->nullOnDelete();
            $table->string('address_tc', 500)->nullable();
            $table->string('address_en', 500)->nullable();
            $table->string('phone_primary', 64)->nullable();
            $table->string('phone_secondary', 64)->nullable();
            $table->boolean('phone_secondary_is_whatsapp')->default(false);

            $table->json('merchant_categories')->nullable();
            $table->json('opening_hours')->nullable();
            $table->json('other_info')->nullable();

            $table->string('shop_front_image_path', 2048)->nullable();
            $table->string('account_banner_image_path', 2048)->nullable();

            $table->string('contact_name', 255)->nullable();
            $table->string('contact_email', 255)->nullable();
            $table->boolean('is_owner_contact')->default(false);
            $table->string('contact_phone', 64)->nullable();

            $table->text('merchant_overview')->nullable();
            $table->string('online_booking_status', 32)->default('no_info');
            $table->string('online_booking_note', 500)->nullable();
            $table->string('accessibility_status', 32)->default('no_info');
            $table->string('accessibility_note', 500)->nullable();
            $table->string('pet_friendly_status', 32)->default('no_info');
            $table->string('pet_friendly_note', 500)->nullable();
            $table->string('sea_view_status', 32)->default('no_info');
            $table->string('sea_view_note', 500)->nullable();
            $table->string('parking_status', 32)->default('no_info');
            $table->string('parking_note', 500)->nullable();

            $table->json('interest_tags')->nullable();
            $table->string('interest_other', 500)->nullable();
            $table->text('customer_tip')->nullable();
            $table->text('internal_note')->nullable();

            $table->string('admin_status', 32)->default('draft');
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('merchant_profiles');
    }
};
