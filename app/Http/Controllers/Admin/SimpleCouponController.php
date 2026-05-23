<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SimpleCouponStoreRequest;
use App\Http\Requests\Admin\SimpleCouponUpdateRequest;
use App\Models\CouponListingFaqSection;
use App\Models\Category;
use App\Models\SitePageLayout;
use App\Models\SimpleCoupon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SimpleCouponController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax() && $request->has('draw')) {
            $search = trim((string) $request->input('search.value', ''));
            $status = (string) $request->input('status', '');
            $categoryId = $request->input('category_id');
            $categoryId = is_numeric($categoryId) ? (int) $categoryId : null;
            $start = max(0, (int) $request->input('start', 0));
            $length = (int) $request->input('length', 10);
            $length = $length > 0 ? $length : 10;
            $orderColumn = (int) $request->input('order.0.column', 0);
            $orderDir = strtolower((string) $request->input('order.0.dir', 'asc')) === 'desc' ? 'desc' : 'asc';

            $orderableColumns = [
                0 => 'sort_order',
                1 => 'title',
                2 => 'title',
                3 => 'hit_score',
                4 => 'status',
                5 => 'expires_at',
                6 => 'updated_at',
            ];
            $orderBy = $orderableColumns[$orderColumn] ?? 'sort_order';

            $query = SimpleCoupon::query()->with(['categories:id,label']);
            $recordsTotal = SimpleCoupon::query()->count();

            if ($search !== '') {
                $query->where(function ($builder) use ($search): void {
                    $builder->where('title', 'like', "%{$search}%")
                        ->orWhere('short_description', 'like', "%{$search}%")
                        ->orWhere('brand_name', 'like', "%{$search}%")
                        ->orWhere('content_html', 'like', "%{$search}%");
                });
            }

            if (in_array($status, [SimpleCoupon::STATUS_DRAFT, SimpleCoupon::STATUS_PUBLISHED], true)) {
                $query->where('status', $status);
            }

            if ($categoryId !== null) {
                $query->whereHas('categories', function ($builder) use ($categoryId): void {
                    $builder->where('categories.id', $categoryId);
                });
            }

            $recordsFiltered = (clone $query)->count();

            $coupons = $query
                ->orderBy($orderBy, $orderDir)
                ->orderBy('id')
                ->skip($start)
                ->take($length)
                ->get();

            $data = $coupons->map(function (SimpleCoupon $coupon): array {
                $previewPayload = json_encode([
                    'title' => $coupon->title ?: 'Coupon',
                    'short_description' => $coupon->short_description,
                    'brand_name' => $coupon->brand_name,
                    'thumbnail_image' => $coupon->thumbnail_image,
                    'content_html' => $coupon->content_html,
                    'expires_at' => $coupon->expires_at?->format('Y-m-d H:i'),
                    'status' => $coupon->status,
                    'cta_type' => $coupon->cta_type,
                    'cta_label' => $coupon->displayCtaLabel(),
                ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);

                $thumbHtml = '—';
                if ($coupon->thumbnail_image) {
                    $thumbSrc = e($coupon->thumbnail_image);
                    $thumbHtml = '<img src="'.$thumbSrc.'" alt="" class="h-12 w-12 rounded-full object-cover border border-[#8c52ff]/40 bg-[#f6f5f4]" onerror="this.style.display=\'none\'">';
                }

                $titleHtml = '<button type="button" class="text-left text-[#0075de] hover:underline font-medium" data-coupon-preview>'
                    .e($coupon->title ?: '—')
                    .'</button>';
                if ($coupon->brand_name) {
                    $titleHtml .= '<p class="mt-0.5 text-xs text-[#5c5c5c]">'.e($coupon->brand_name).'</p>';
                }
                if ($coupon->short_description) {
                    $titleHtml .= '<p class="mt-1 text-xs text-gray-500 line-clamp-2">'.e($coupon->short_description).'</p>';
                }
                $titleHtml .= '<script type="application/json" data-coupon-preview-payload>'.$previewPayload.'</script>';

                $categories = $coupon->categories->pluck('label')->join(', ');
                $listingMeta = '<span class="text-xs text-[#615d59]">HIT '.(int) $coupon->hit_score.'</span>';
                if ($coupon->is_featured) {
                    $listingMeta .= ' <span class="inline-flex px-1.5 py-0.5 rounded text-[10px] font-semibold bg-[#f2f9ff] text-[#0075de] border border-[#0075de]/20">Featured</span>';
                }
                $listingMeta .= '<br><span class="text-xs text-[#615d59]">CTA: '.e($coupon->displayCtaLabel()).'</span>';

                $statusHtml = $coupon->status === SimpleCoupon::STATUS_PUBLISHED
                    ? '<span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-800">Published</span>'
                    : '<span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-900">Draft</span>';

                $actionsHtml = '<a href="'.route('admin.simple_coupons.edit', $coupon).'" class="inline-flex items-center rounded-md px-2 py-1 text-[#0075de] font-medium hover:bg-[#e8f3ff] transition-colors">Edit</a>'
                    .'<form action="'.route('admin.simple_coupons.destroy', $coupon).'" method="post" class="inline js-delete-coupon-form">'
                    .'<input type="hidden" name="_token" value="'.e(csrf_token()).'">'
                    .'<input type="hidden" name="_method" value="DELETE">'
                    .'<button type="submit" class="inline-flex items-center rounded-md px-2 py-1 text-red-600 font-medium hover:bg-red-50 transition-colors">Delete</button>'
                    .'</form>';

                return [
                    'sort_order' => (int) $coupon->sort_order,
                    'thumbnail_html' => $thumbHtml,
                    'title_html' => $titleHtml,
                    'categories' => $categories !== '' ? e($categories) : '—',
                    'listing_meta_html' => $listingMeta,
                    'status_html' => $statusHtml,
                    'expires_display' => e($coupon->expires_at?->format('Y-m-d H:i') ?? '—'),
                    'actions_html' => $actionsHtml,
                ];
            })->values();

            return response()->json([
                'draw' => (int) $request->input('draw'),
                'recordsTotal' => $recordsTotal,
                'recordsFiltered' => $recordsFiltered,
                'data' => $data,
            ]);
        }

        $categories = Category::query()
            ->where('is_active', true)
            ->whereNull('parent_id')
            ->orderBy('label')
            ->get(['id', 'label']);
        $faqSections = CouponListingFaqSection::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get(['id', 'question', 'layout_mode', 'is_active', 'sort_order', 'updated_at']);

        $previewCoupons = SimpleCoupon::query()
            ->where('status', SimpleCoupon::STATUS_PUBLISHED)
            ->with(['categories:id,label'])
            ->orderBy('sort_order')
            ->orderByDesc('hit_score')
            ->orderBy('title')
            ->limit(12)
            ->get();

        return view('admin.simple_coupons.index', [
            'categories' => $categories,
            'faqSections' => $faqSections,
            'listingLayout' => SitePageLayout::forPageKey('coupons'),
            'previewCoupons' => $previewCoupons,
        ]);
    }

    public function create(): View
    {
        $coupon = new SimpleCoupon([
            'status' => SimpleCoupon::STATUS_DRAFT,
            'cta_type' => SimpleCoupon::CTA_CLAIM,
            'sort_order' => 0,
            'hit_score' => 0,
        ]);
        $categories = Category::query()
            ->where('is_active', true)
            ->whereNull('parent_id')
            ->orderBy('label')
            ->get(['id', 'label']);

        return view('admin.simple_coupons.create', [
            'coupon' => $coupon,
            'categories' => $categories,
            'ctaTypes' => SimpleCoupon::ctaTypes(),
        ]);
    }

    public function store(SimpleCouponStoreRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['thumbnail_image'] = $this->normalizeThumbnailPath($data['thumbnail_image'] ?? null);
        $categoryIds = array_values(array_unique(array_filter((array) ($data['category_ids'] ?? []))));
        unset($data['category_ids']);

        $coupon = SimpleCoupon::query()->create($data);
        $coupon->categories()->sync($categoryIds);

        return redirect()
            ->route('admin.simple_coupons.edit', $coupon)
            ->with('success', 'Coupon created.');
    }

    public function edit(SimpleCoupon $simple_coupon): View
    {
        $simple_coupon->load(['categories:id,label']);
        $categories = Category::query()
            ->where('is_active', true)
            ->whereNull('parent_id')
            ->orderBy('label')
            ->get(['id', 'label']);

        return view('admin.simple_coupons.edit', [
            'coupon' => $simple_coupon,
            'categories' => $categories,
            'ctaTypes' => SimpleCoupon::ctaTypes(),
        ]);
    }

    public function update(SimpleCouponUpdateRequest $request, SimpleCoupon $simple_coupon): RedirectResponse
    {
        $data = $request->validated();
        $data['thumbnail_image'] = $this->normalizeThumbnailPath($data['thumbnail_image'] ?? null);
        $categoryIds = array_values(array_unique(array_filter((array) ($data['category_ids'] ?? []))));
        unset($data['category_ids']);

        $simple_coupon->fill($data);
        $simple_coupon->save();
        $simple_coupon->categories()->sync($categoryIds);
        if ($simple_coupon->status !== SimpleCoupon::STATUS_PUBLISHED) {
            $simple_coupon->blogPosts()->detach();
        }

        return redirect()
            ->route('admin.simple_coupons.edit', $simple_coupon)
            ->with('success', 'Coupon saved.');
    }

    public function destroy(Request $request, SimpleCoupon $simple_coupon): RedirectResponse|JsonResponse
    {
        $simple_coupon->categories()->detach();
        $simple_coupon->delete();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Coupon deleted.',
            ]);
        }

        return redirect()
            ->route('admin.simple_coupons.index')
            ->with('success', 'Coupon deleted.');
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $search = trim((string) $request->input('search', ''));
        $status = (string) $request->input('status', '');
        $categoryId = $request->input('category_id');
        $categoryId = is_numeric($categoryId) ? (int) $categoryId : null;

        $query = SimpleCoupon::query()
            ->with(['categories:id,label'])
            ->orderByDesc('updated_at');

        if ($search !== '') {
            $query->where(function ($builder) use ($search): void {
                $builder->where('title', 'like', "%{$search}%")
                    ->orWhere('content_html', 'like', "%{$search}%");
            });
        }

        if (in_array($status, [SimpleCoupon::STATUS_DRAFT, SimpleCoupon::STATUS_PUBLISHED], true)) {
            $query->where('status', $status);
        }

        if ($categoryId !== null) {
            $query->whereHas('categories', function ($builder) use ($categoryId): void {
                $builder->where('categories.id', $categoryId);
            });
        }

        $filename = 'simple-coupons-export-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($query): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            fputcsv($handle, [
                'title', 'short_description', 'brand_name', 'cta_type', 'cta_label', 'slug', 'detail_url',
                'thumbnail_image', 'content_html', 'expires_at', 'status', 'sort_order', 'is_featured', 'hit_score', 'category_ids',
            ]);

            $query->chunkById(200, function ($coupons) use ($handle): void {
                foreach ($coupons as $coupon) {
                    fputcsv($handle, [
                        $coupon->title,
                        $coupon->short_description,
                        $coupon->brand_name,
                        $coupon->cta_type,
                        $coupon->cta_label,
                        $coupon->slug,
                        $coupon->detail_url,
                        $coupon->thumbnail_image,
                        $coupon->content_html,
                        $coupon->expires_at?->format('Y-m-d H:i:s'),
                        $coupon->status,
                        $coupon->sort_order,
                        $coupon->is_featured ? '1' : '0',
                        $coupon->hit_score,
                        $coupon->categories->pluck('id')->implode('|'),
                    ]);
                }
            });

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function downloadImportSample(): StreamedResponse
    {
        return response()->streamDownload(function (): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            fputcsv($handle, [
                'title', 'short_description', 'brand_name', 'cta_type', 'cta_label', 'slug', 'detail_url',
                'thumbnail_image', 'content_html', 'expires_at', 'status', 'sort_order', 'is_featured', 'hit_score', 'category_ids',
            ]);
            fputcsv($handle, [
                'Summer sale coupon',
                'Limited-time summer promotion for selected attractions.',
                '元氣彈珠',
                SimpleCoupon::CTA_CLAIM,
                '',
                'summer-sale-coupon',
                '',
                '/storage/photos/shares/sample-coupon.jpg',
                '<p>Use this coupon for summer deals.</p>',
                now()->addDays(30)->format('Y-m-d H:i:s'),
                SimpleCoupon::STATUS_DRAFT,
                '0',
                '0',
                '100',
                '1|2',
            ]);

            fclose($handle);
        }, 'simple-coupons-import-sample.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function importCsv(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'import_file' => ['required', 'file', 'mimes:csv,txt'],
        ]);

        $file = $validated['import_file'];
        $handle = fopen($file->getRealPath(), 'r');

        if ($handle === false) {
            return redirect()
                ->route('admin.simple_coupons.index')
                ->with('error', 'Unable to open import file.');
        }

        $header = fgetcsv($handle);
        if (! is_array($header)) {
            fclose($handle);

            return redirect()
                ->route('admin.simple_coupons.index')
                ->with('error', 'Import file is empty.');
        }

        $headerMap = array_flip(array_map(static fn ($value): string => strtolower(trim((string) $value)), $header));
        $requiredColumns = ['content_html'];
        foreach ($requiredColumns as $column) {
            if (! array_key_exists($column, $headerMap)) {
                fclose($handle);

                return redirect()
                    ->route('admin.simple_coupons.index')
                    ->with('error', "Missing required column: {$column}");
            }
        }

        $imported = 0;
        while (($row = fgetcsv($handle)) !== false) {
            $rowData = $this->rowToAssoc($row, $headerMap);
            $contentHtml = trim((string) ($rowData['content_html'] ?? ''));
            if ($contentHtml === '') {
                continue;
            }

            $slug = trim((string) ($rowData['slug'] ?? ''));
            if ($slug === '') {
                $titleForSlug = trim((string) ($rowData['title'] ?? ''));
                $slug = Str::slug($titleForSlug !== '' ? $titleForSlug : 'coupon-'.Str::random(8));
            }
            $slug = $this->makeUniqueSlug($slug);

            $status = (string) ($rowData['status'] ?? SimpleCoupon::STATUS_DRAFT);
            if (! in_array($status, [SimpleCoupon::STATUS_DRAFT, SimpleCoupon::STATUS_PUBLISHED], true)) {
                $status = SimpleCoupon::STATUS_DRAFT;
            }

            $ctaType = (string) ($rowData['cta_type'] ?? SimpleCoupon::CTA_CLAIM);
            if (! in_array($ctaType, SimpleCoupon::ctaTypes(), true)) {
                $ctaType = SimpleCoupon::CTA_CLAIM;
            }

            $coupon = SimpleCoupon::query()->create([
                'title' => $this->normalizeNullableString($rowData['title'] ?? null),
                'short_description' => $this->normalizeNullableString($rowData['short_description'] ?? null),
                'brand_name' => $this->normalizeNullableString($rowData['brand_name'] ?? null),
                'cta_type' => $ctaType,
                'cta_label' => $this->normalizeNullableString($rowData['cta_label'] ?? null),
                'slug' => $slug,
                'detail_url' => $this->normalizeNullableString($rowData['detail_url'] ?? null),
                'thumbnail_image' => $this->normalizeThumbnailPath($rowData['thumbnail_image'] ?? null),
                'content_html' => $contentHtml,
                'expires_at' => $this->normalizeNullableString($rowData['expires_at'] ?? null),
                'status' => $status,
                'sort_order' => max(0, (int) ($rowData['sort_order'] ?? 0)),
                'is_featured' => in_array(strtolower((string) ($rowData['is_featured'] ?? '0')), ['1', 'true', 'yes'], true),
                'hit_score' => max(0, (int) ($rowData['hit_score'] ?? 0)),
            ]);

            $categoryIds = $this->extractCategoryIds((string) ($rowData['category_ids'] ?? ''));
            if ($categoryIds !== []) {
                $coupon->categories()->sync($categoryIds);
            }

            $imported++;
        }

        fclose($handle);

        return redirect()
            ->route('admin.simple_coupons.index')
            ->with('success', "Import completed. {$imported} coupon(s) created.");
    }

    private function normalizeThumbnailPath(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $value = trim($value);
        if ($value === '') {
            return null;
        }

        if (str_starts_with($value, '/storage/')) {
            return $value;
        }

        if (preg_match('#^https?://(?:127\.0\.0\.1|localhost)(?::\d+)?(/storage/.+)$#i', $value, $matches)) {
            return $matches[1];
        }

        return $value;
    }

    /**
     * @param array<int, mixed> $row
     * @param array<string, int> $headerMap
     * @return array<string, string>
     */
    private function rowToAssoc(array $row, array $headerMap): array
    {
        $result = [];
        foreach ($headerMap as $column => $index) {
            $result[$column] = isset($row[$index]) ? (string) $row[$index] : '';
        }

        return $result;
    }

    private function makeUniqueSlug(string $slug): string
    {
        $base = Str::slug($slug);
        $base = $base !== '' ? $base : 'coupon-'.Str::random(8);
        $candidate = $base;
        $counter = 2;

        while (SimpleCoupon::query()->where('slug', $candidate)->exists()) {
            $candidate = "{$base}-{$counter}";
            $counter++;
        }

        return $candidate;
    }

    /**
     * @return array<int, int>
     */
    private function extractCategoryIds(string $categoryIds): array
    {
        $parts = preg_split('/[|,]/', $categoryIds) ?: [];
        $ids = array_values(array_unique(array_filter(array_map(static function ($value): int {
            return (int) trim((string) $value);
        }, $parts), static function (int $value): bool {
            return $value > 0;
        })));

        if ($ids === []) {
            return [];
        }

        return Category::query()
            ->whereIn('id', $ids)
            ->pluck('id')
            ->all();
    }

    private function normalizeNullableString(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $value = trim($value);

        return $value === '' ? null : $value;
    }
}
