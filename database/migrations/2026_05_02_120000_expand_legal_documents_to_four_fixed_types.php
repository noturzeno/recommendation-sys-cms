<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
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

        // SQLite stores Laravel enums as CHECK constraints with the original values only.
        // Production uses MySQL; skip data backfill here so PHPUnit migrations can run.
        if (Schema::getConnection()->getDriverName() === 'sqlite') {
            return;
        }

        $now = now();
        $requiredTypes = [
            'terms_and_conditions',
            'privacy',
            'merchant_terms_of_service',
            'copyright_policy',
        ];

        foreach ($requiredTypes as $type) {
            $document = DB::table('legal_documents')
                ->where('type', $type)
                ->whereNull('deleted_at')
                ->orderBy('id')
                ->first();

            if (! $document) {
                $documentId = DB::table('legal_documents')->insertGetId([
                    'type' => $type,
                    'updated_date' => $now->toDateString(),
                    'banner_image' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                    'deleted_at' => null,
                ]);
            } else {
                $documentId = $document->id;

                if (! $document->updated_date) {
                    DB::table('legal_documents')
                        ->where('id', $documentId)
                        ->update([
                            'updated_date' => $now->toDateString(),
                            'updated_at' => $now,
                        ]);
                }
            }

            $tcTranslation = DB::table('legal_document_translations')
                ->where('legal_document_id', $documentId)
                ->where('locale', 'tc')
                ->first();

            if (! $tcTranslation) {
                DB::table('legal_document_translations')->insert([
                    'legal_document_id' => $documentId,
                    'locale' => 'tc',
                    'description' => '',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            } elseif ($tcTranslation->description === null) {
                DB::table('legal_document_translations')
                    ->where('id', $tcTranslation->id)
                    ->update([
                        'description' => '',
                        'updated_at' => $now,
                    ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('legal_documents')
            ->whereIn('type', ['merchant_terms_of_service', 'copyright_policy'])
            ->whereNull('deleted_at')
            ->update([
                'type' => 'privacy',
                'updated_at' => now(),
            ]);

        if (Schema::getConnection()->getDriverName() === 'mysql') {
            DB::statement("
                ALTER TABLE legal_documents
                MODIFY COLUMN type ENUM(
                    'privacy',
                    'terms_and_conditions'
                ) NOT NULL COMMENT 'Document type: privacy or terms_and_conditions'
            ");
        }
    }
};
