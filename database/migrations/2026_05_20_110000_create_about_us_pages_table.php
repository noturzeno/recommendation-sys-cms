<?php

use App\Models\AboutUsPage;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('about_us_pages', function (Blueprint $table) {
            $table->id();
            $table->text('intro_text')->nullable();
            $table->json('philosophy')->nullable();
            $table->json('core_values')->nullable();
            $table->json('vision')->nullable();
            $table->json('merchant_featured')->nullable();
            $table->json('video')->nullable();
            $table->json('collaboration')->nullable();
            $table->json('partners')->nullable();
            $table->json('clients')->nullable();
            $table->json('faq_items')->nullable();
            $table->json('contact_section')->nullable();
            $table->timestamps();
        });

        $now = now();
        DB::table('about_us_pages')->insert([
            'intro_text' => null,
            'philosophy' => json_encode(AboutUsPage::defaultPhilosophy()),
            'core_values' => json_encode(AboutUsPage::defaultCoreValues()),
            'vision' => json_encode(AboutUsPage::defaultVision()),
            'merchant_featured' => json_encode(AboutUsPage::defaultMerchantFeatured()),
            'video' => json_encode(AboutUsPage::defaultVideo()),
            'collaboration' => json_encode(AboutUsPage::defaultCollaboration()),
            'partners' => json_encode(AboutUsPage::defaultPartners()),
            'clients' => json_encode(AboutUsPage::defaultClients()),
            'faq_items' => json_encode([]),
            'contact_section' => json_encode(AboutUsPage::defaultContactSection()),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('about_us_pages');
    }
};
