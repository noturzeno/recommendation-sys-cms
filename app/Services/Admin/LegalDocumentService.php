<?php

namespace App\Services\Admin;

use App\Models\LegalDocument;
use App\Repositories\Admin\LegalDocumentRepository;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

/**
 * LegalDocumentService contains business logic for legal document management
 * This service handles fixed legal documents with locale-aware content
 */
class LegalDocumentService
{
    protected LegalDocumentRepository $legalDocumentRepository;

    protected ActivityLogService $activityLogService;

    public function __construct(
        LegalDocumentRepository $legalDocumentRepository,
        ActivityLogService $activityLogService
    ) {
        $this->legalDocumentRepository = $legalDocumentRepository;
        $this->activityLogService = $activityLogService;
    }

    public function getLegalDocuments(array $filters = [], int $perPage = 15, ?Request $request = null): LengthAwarePaginator
    {
        $documents = $this->legalDocumentRepository->getAll($filters, $perPage);

        // Log activity if user is authenticated
        if (Auth::check() && $request) {
            $this->activityLogService->logAction(
                Auth::user(),
                'viewed',
                'Viewed legal documents list',
                null,
                ['filters' => $filters, 'total' => $documents->total()],
                $request
            );
        }

        return $documents;
    }

    /**
     * @param  array{
     *   start: int,
     *   length: int,
     *   search: string,
     *   type?: string|null,
     *   is_active?: string|null,
     *   order_column?: int,
     *   order_dir?: string
     * }  $params
     * @return array{data: array<int, array<string, mixed>>, recordsTotal: int, recordsFiltered: int}
     */
    public function getForDataTables(array $params, ?Request $request = null): array
    {
        return $this->legalDocumentRepository->getForDataTables($params);
    }

    public function getLegalDocumentById(int $id, ?Request $request = null): ?object
    {
        $document = $this->legalDocumentRepository->findById($id);

        // Log activity if user is authenticated and document exists
        if (Auth::check() && $document && $request) {
            $this->activityLogService->logViewed(
                Auth::user(),
                $document,
                $request
            );
        }

        return $document;
    }

    public function getLegalDocumentByType(string $type, ?Request $request = null): ?object
    {
        $document = $this->legalDocumentRepository->findByType($type);

        // Log activity if user is authenticated and document exists
        if (Auth::check() && $document && $request) {
            $this->activityLogService->logViewed(
                Auth::user(),
                $document,
                $request
            );
        }

        return $document;
    }

    public function createLegalDocument(array $data, ?Request $request = null): object
    {
        // Ensure updated_date is set
        if (! isset($data['updated_date'])) {
            $data['updated_date'] = now()->toDateString();
        }
        if (! array_key_exists('is_active', $data)) {
            $data['is_active'] = true;
        }

        $document = $this->legalDocumentRepository->create($data);

        // Log activity if user is authenticated
        if (Auth::check() && $request) {
            $this->activityLogService->logCreated(
                Auth::user(),
                $document,
                $request
            );
        }

        return $document;
    }

    public function updateLegalDocument(int $id, array $data, ?Request $request = null): bool
    {
        $document = $this->legalDocumentRepository->findById($id);
        if (! $document) {
            throw ValidationException::withMessages([
                'document' => 'Legal document not found',
            ]);
        }

        // Store original values for change tracking
        $originalData = $document->toArray();

        // Ensure updated_date is set when updating
        if (! isset($data['updated_date'])) {
            $data['updated_date'] = now()->toDateString();
        }

        $result = $this->legalDocumentRepository->update($id, $data);

        // Log activity if user is authenticated
        if (Auth::check() && $result && $request) {
            // Reload document to get updated state
            $updatedDocument = $this->legalDocumentRepository->findById($id);
            if ($updatedDocument) {
                // Calculate changes
                $changes = [];
                foreach ($updatedDocument->getAttributes() as $key => $value) {
                    if (isset($originalData[$key]) && $originalData[$key] != $value) {
                        $changes[$key] = [
                            'old' => $originalData[$key],
                            'new' => $value,
                        ];
                    }
                }

                $this->activityLogService->logUpdated(
                    Auth::user(),
                    $updatedDocument,
                    $changes,
                    $request
                );
            }
        }

        return $result;
    }

    public function deleteLegalDocument(int $id, ?Request $request = null): bool
    {
        $document = $this->legalDocumentRepository->findById($id);
        if (! $document) {
            throw ValidationException::withMessages([
                'document' => 'Legal document not found',
            ]);
        }

        $result = $this->legalDocumentRepository->delete($id);

        // Log activity if user is authenticated
        if (Auth::check() && $result && $request) {
            $this->activityLogService->logDeleted(
                Auth::user(),
                $document,
                $request
            );
        }

        return $result;
    }

    public function toggleActive(int $id, ?Request $request = null): LegalDocument
    {
        $document = $this->legalDocumentRepository->findById($id);
        if (! $document) {
            throw ValidationException::withMessages([
                'document' => 'Legal document not found',
            ]);
        }

        $newValue = ! (bool) $document->is_active;
        $this->legalDocumentRepository->update($id, [
            'is_active' => $newValue,
        ]);

        $updatedDocument = $this->legalDocumentRepository->findById($id);
        if (! $updatedDocument) {
            throw ValidationException::withMessages([
                'document' => 'Legal document not found after update',
            ]);
        }

        if (Auth::check() && $request) {
            $this->activityLogService->logUpdated(
                Auth::user(),
                $updatedDocument,
                [
                    'is_active' => [
                        'old' => ! $newValue,
                        'new' => $newValue,
                    ],
                ],
                $request
            );
        }

        return $updatedDocument;
    }

    public function getLegalDocumentStatistics(): array
    {
        return $this->legalDocumentRepository->getStatistics();
    }

    public function getFormData(): array
    {
        $fixedTypeLabels = LegalDocument::fixedTypeLabels();
        $existingTypes = $this->legalDocumentRepository->getDistinctTypes();
        $missingFixedTypes = array_values(array_diff(array_keys($fixedTypeLabels), $existingTypes));
        $customTypes = array_values(array_diff($existingTypes, array_keys($fixedTypeLabels)));

        return [
            'types' => $existingTypes,
            'fixed_type_labels' => $fixedTypeLabels,
            'missing_fixed_types' => $missingFixedTypes,
            'custom_types' => $customTypes,
            'locales' => ['tc'],
        ];
    }
}
