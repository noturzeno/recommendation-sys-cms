<?php

namespace App\Repositories\Admin;

use App\Models\LegalDocument;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class LegalDocumentRepository
{
    protected LegalDocument $model;

    public function __construct(LegalDocument $model)
    {
        $this->model = $model;
    }

    public function getAll(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->model->with('translations');

        if (isset($filters['type']) && $filters['type'] !== '') {
            $query->where('type', $filters['type']);
        }

        if (isset($filters['is_active']) && $filters['is_active'] !== '') {
            $query->where('is_active', (bool) $filters['is_active']);
        }

        if (isset($filters['search']) && trim((string) $filters['search']) !== '') {
            $query->whereHas('translations', function ($q) use ($filters) {
                $q->where('description', 'like', '%'.$filters['search'].'%');
            });
        }

        return $query->latest()->paginate($perPage);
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
    public function getForDataTables(array $params): array
    {
        $query = $this->model->with('translations');
        $recordsTotal = $this->model->count();

        $search = trim((string) ($params['search'] ?? ''));
        if ($search !== '') {
            $query->where(function ($builder) use ($search): void {
                $builder->where('type', 'like', "%{$search}%")
                    ->orWhereHas('translations', function ($translationQuery) use ($search): void {
                        $translationQuery->where('description', 'like', "%{$search}%");
                    });
            });
        }

        $type = trim((string) ($params['type'] ?? ''));
        if ($type !== '') {
            $query->where('type', $type);
        }

        $isActive = $params['is_active'] ?? '';
        if ($isActive !== '' && $isActive !== null) {
            $query->where('is_active', (bool) $isActive);
        }

        $recordsFiltered = (clone $query)->count();

        $orderColumn = (int) ($params['order_column'] ?? 0);
        $orderDir = (($params['order_dir'] ?? 'desc') === 'asc') ? 'asc' : 'desc';
        $columns = [
            0 => 'type',
            1 => 'updated_date',
            2 => 'updated_at',
            3 => 'is_active',
        ];
        $orderBy = $columns[$orderColumn] ?? 'updated_at';
        $query->orderBy($orderBy, $orderDir);

        $documents = $query->skip((int) ($params['start'] ?? 0))
            ->take((int) ($params['length'] ?? 10))
            ->get();

        $data = $documents->map(function (LegalDocument $document): array {
            $tcDescription = (string) ($document->translations->firstWhere('locale', 'tc')?->description ?? '');
            $typeLabel = LegalDocument::labelForType($document->type);
            $isFixedType = in_array($document->type, LegalDocument::FIXED_TYPES, true);

            return [
                'type_html' => '<span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-[#f2f9ff] text-[#097fe8]">'.e($typeLabel).'</span>'
                    .($isFixedType ? ' <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-black/5 text-[#615d59]">Fixed</span>' : ''),
                'updated_date_display' => e($document->updated_date?->format('Y-m-d') ?? '—'),
                'tc_description' => e($tcDescription !== '' ? Str::limit(trim(strip_tags($tcDescription)), 110) : 'Not set'),
                'status_html' => $document->is_active
                    ? '<span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-800">Active</span>'
                    : '<span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold bg-gray-200 text-gray-700">Inactive</span>',
                'actions_html' => view('admin.legal-document.partials.row-actions', [
                    'document' => $document,
                    'isFixedType' => $isFixedType,
                ])->render(),
            ];
        })->values()->all();

        return [
            'data' => $data,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
        ];
    }

    public function findById(int $id): ?LegalDocument
    {
        return $this->model->with('translations')->find($id);
    }

    public function findByType(string $type): ?LegalDocument
    {
        return $this->model->with('translations')->where('type', $type)->first();
    }

    public function create(array $data): LegalDocument
    {
        $translations = $data['translations'] ?? [];
        unset($data['translations']);

        $document = $this->model->create($data);

        if (! empty($translations)) {
            foreach ($translations as $locale => $translationData) {
                $document->translations()->create([
                    'locale' => $locale,
                    'description' => $translationData['description'] ?? null,
                ]);
            }
        }

        return $document->load('translations');
    }

    public function update(int $id, array $data): bool
    {
        $document = $this->findById($id);
        if (! $document) {
            return false;
        }

        $translations = $data['translations'] ?? [];
        unset($data['translations']);

        $result = $document->update($data);

        if (! empty($translations)) {
            foreach ($translations as $locale => $translationData) {
                $document->translations()->updateOrCreate(
                    ['locale' => $locale],
                    ['description' => $translationData['description'] ?? null]
                );
            }
        }

        // Reload document with translations
        $document->load('translations');

        return $result;
    }

    public function delete(int $id): bool
    {
        return $this->model->destroy($id);
    }

    public function getStatistics(): array
    {
        return [
            'total_documents' => $this->model->count(),
            'active_documents' => $this->model->where('is_active', true)->count(),
            'inactive_documents' => $this->model->where('is_active', false)->count(),
            'privacy_policy' => $this->model->where('type', 'privacy')->count(),
            'terms_and_conditions' => $this->model->where('type', 'terms_and_conditions')->count(),
            'merchant_terms_of_service' => $this->model->where('type', 'merchant_terms_of_service')->count(),
            'copyright_policy' => $this->model->where('type', 'copyright_policy')->count(),
        ];
    }

    /**
     * @return array<int, string>
     */
    public function getDistinctTypes(): array
    {
        return $this->model
            ->newQuery()
            ->select('type')
            ->distinct()
            ->orderBy('type')
            ->pluck('type')
            ->all();
    }
}
