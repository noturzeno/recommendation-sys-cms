<?php

use App\Models\LegalDocument;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('legal_documents', 'is_active')) {
            Schema::table('legal_documents', function (Blueprint $table) {
                $table->boolean('is_active')->default(true)->after('banner_image');
                $table->index('is_active');
            });
        }

        if (Schema::getConnection()->getDriverName() === 'mysql') {
            DB::statement("
                ALTER TABLE legal_documents
                MODIFY COLUMN type VARCHAR(120) NOT NULL COMMENT 'Document type key'
            ");
        }

        DB::table('legal_documents')
            ->whereNull('is_active')
            ->update(['is_active' => true]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('legal_documents')
            ->whereNotIn('type', LegalDocument::FIXED_TYPES)
            ->whereNull('deleted_at')
            ->update([
                'type' => LegalDocument::TYPE_TERMS_AND_CONDITIONS,
                'updated_at' => now(),
            ]);

        if (Schema::getConnection()->getDriverName() === 'mysql') {
            DB::statement("
                ALTER TABLE legal_documents
                MODIFY COLUMN type ENUM(
                    'privacy',
                    'terms_and_conditions',
                    'merchant_terms_of_service',
                    'copyright_policy'
                ) NOT NULL COMMENT 'Document type'
            ");
        }

        if (Schema::hasColumn('legal_documents', 'is_active')) {
            Schema::table('legal_documents', function (Blueprint $table) {
                $table->dropIndex(['is_active']);
                $table->dropColumn('is_active');
            });
        }
    }
};
