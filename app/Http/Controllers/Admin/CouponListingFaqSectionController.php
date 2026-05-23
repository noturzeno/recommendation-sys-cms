<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CouponListingFaqSectionStoreRequest;
use App\Http\Requests\Admin\CouponListingFaqSectionUpdateRequest;
use App\Models\CouponListingFaqSection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CouponListingFaqSectionController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax() && $request->has('draw')) {
            $search = trim((string) $request->input('search.value', ''));
            $isActive = (string) $request->input('is_active', '');
            $layoutMode = (string) $request->input('layout_mode', '');
            $start = max(0, (int) $request->input('start', 0));
            $length = (int) $request->input('length', 10);
            $length = $length > 0 ? $length : 10;
            $orderColumn = (int) $request->input('order.0.column', 0);
            $orderDir = strtolower((string) $request->input('order.0.dir', 'asc')) === 'desc' ? 'desc' : 'asc';

            $orderableColumns = [
                0 => 'sort_order',
                1 => 'question',
                2 => 'layout_mode',
                3 => 'is_active',
                4 => 'updated_at',
            ];
            $orderBy = $orderableColumns[$orderColumn] ?? 'sort_order';

            $query = CouponListingFaqSection::query();
            $recordsTotal = CouponListingFaqSection::query()->count();

            if ($search !== '') {
                $query->where(function ($builder) use ($search): void {
                    $builder->where('question', 'like', "%{$search}%")
                        ->orWhere('answer_html', 'like', "%{$search}%")
                        ->orWhere('cta_label', 'like', "%{$search}%");
                });
            }

            if ($isActive === '1') {
                $query->where('is_active', true);
            } elseif ($isActive === '0') {
                $query->where('is_active', false);
            }

            if (in_array($layoutMode, CouponListingFaqSection::layoutModes(), true)) {
                $query->where('layout_mode', $layoutMode);
            }

            $recordsFiltered = (clone $query)->count();

            $items = $query
                ->orderBy($orderBy, $orderDir)
                ->skip($start)
                ->take($length)
                ->get();

            $data = $items->map(function (CouponListingFaqSection $item): array {
                $layoutLabel = str_replace('_', ' ', $item->layout_mode);
                $layoutLabel = ucwords($layoutLabel);
                $statusHtml = $item->is_active
                    ? '<span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">Active</span>'
                    : '<span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-600">Inactive</span>';

                $actionsHtml = '<div class="table-actions">'
                    .'<a href="'.route('admin.coupon_listing_faq_sections.edit', $item).'" class="inline-flex items-center px-2.5 py-1 text-xs font-medium text-[#0075de] border border-[#0075de]/25 bg-[#f2f9ff] rounded-md hover:bg-[#e6f3ff]">Edit</a>'
                    .'<form action="'.route('admin.coupon_listing_faq_sections.destroy', $item).'" method="post" class="inline js-delete-faq-form">'
                    .'<input type="hidden" name="_token" value="'.e(csrf_token()).'">'
                    .'<input type="hidden" name="_method" value="DELETE">'
                    .'<button type="submit" class="inline-flex items-center px-2.5 py-1 text-xs font-medium text-[#dd5b00] border border-[#dd5b00]/25 bg-[#fff8f0] rounded-md hover:bg-[#ffefe4]">'
                    .'<i class="fas fa-trash mr-1"></i>Delete</button>'
                    .'</form>'
                    .'</div>';

                return [
                    'sort_order' => (int) $item->sort_order,
                    'question' => e($item->question),
                    'layout_mode' => e($layoutLabel),
                    'status_html' => $statusHtml,
                    'updated_at' => e($item->updated_at?->format('Y-m-d H:i') ?? '—'),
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

        return view('admin.coupon_listing_faq_sections.index', [
            'layoutModes' => CouponListingFaqSection::layoutModes(),
        ]);
    }

    public function create(): View
    {
        $faqSection = new CouponListingFaqSection([
            'layout_mode' => CouponListingFaqSection::LAYOUT_EXPANDED_SINGLE,
            'images' => [],
            'preview_images' => [],
            'expanded_images' => [],
            'is_active' => true,
            'sort_order' => 0,
        ]);

        return view('admin.coupon_listing_faq_sections.create', [
            'faqSection' => $faqSection,
            'layoutModes' => CouponListingFaqSection::layoutModes(),
        ]);
    }

    public function store(CouponListingFaqSectionStoreRequest $request): RedirectResponse
    {
        $faqSection = CouponListingFaqSection::query()->create($this->normalizePayload($request->validated()));

        return redirect()
            ->route('admin.coupon_listing_faq_sections.edit', $faqSection)
            ->with('success', 'FAQ section created.');
    }

    public function edit(CouponListingFaqSection $coupon_listing_faq_section): View
    {
        return view('admin.coupon_listing_faq_sections.edit', [
            'faqSection' => $coupon_listing_faq_section,
            'layoutModes' => CouponListingFaqSection::layoutModes(),
        ]);
    }

    public function update(
        CouponListingFaqSectionUpdateRequest $request,
        CouponListingFaqSection $coupon_listing_faq_section
    ): RedirectResponse {
        $coupon_listing_faq_section->fill($this->normalizePayload($request->validated()));
        $coupon_listing_faq_section->save();

        return redirect()
            ->route('admin.coupon_listing_faq_sections.edit', $coupon_listing_faq_section)
            ->with('success', 'FAQ section saved.');
    }

    public function destroy(
        Request $request,
        CouponListingFaqSection $coupon_listing_faq_section
    ): RedirectResponse|JsonResponse {
        $coupon_listing_faq_section->delete();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'FAQ section deleted.',
            ]);
        }

        return redirect()
            ->route('admin.coupon_listing_faq_sections.index')
            ->with('success', 'FAQ section deleted.');
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    private function normalizePayload(array $payload): array
    {
        $images = $this->normalizeImageArray(
            $payload['images']
                ?? $payload['expanded_images']
                ?? $payload['preview_images']
                ?? []
        );
        // Keep both columns synced from one canonical "images" input.
        $payload['preview_images'] = $images;
        $payload['expanded_images'] = $images;
        $payload['cta_label'] = $this->nullableTrim($payload['cta_label'] ?? null);
        $payload['cta_url'] = $this->nullableTrim($payload['cta_url'] ?? null);
        $payload['sort_order'] = isset($payload['sort_order']) ? max(0, (int) $payload['sort_order']) : 0;
        $payload['is_active'] = (bool) ($payload['is_active'] ?? false);
        unset($payload['images']);

        return $payload;
    }

    /**
     * @return array<int, string>
     */
    private function normalizeImageArray(mixed $value): array
    {
        if (! is_array($value)) {
            return [];
        }

        $images = array_values(array_filter(array_map(function ($item): string {
            return is_string($item) ? trim($item) : '';
        }, $value), static function (string $item): bool {
            return $item !== '';
        }));

        return array_slice(array_values(array_unique($images)), 0, 8);
    }

    private function nullableTrim(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }
        $trimmed = trim($value);

        return $trimmed === '' ? null : $trimmed;
    }
}
