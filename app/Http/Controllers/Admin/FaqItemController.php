<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FaqItemStoreRequest;
use App\Http\Requests\Admin\FaqItemUpdateRequest;
use App\Models\FaqCategory;
use App\Models\FaqItem;
use App\Services\Admin\FaqItemService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FaqItemController extends Controller
{
    public function __construct(
        protected FaqItemService $faqItemService
    ) {}

    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax() && $request->has('draw')) {
            $search = trim((string) $request->input('search.value', ''));
            $isActive = (string) $request->input('is_active', '');
            $categoryId = (string) $request->input('faq_category_id', '');
            $layoutMode = (string) $request->input('layout_mode', '');
            $start = max(0, (int) $request->input('start', 0));
            $length = (int) $request->input('length', 10);
            $length = $length > 0 ? $length : 10;
            $orderColumn = (int) $request->input('order.0.column', 0);
            $orderDir = strtolower((string) $request->input('order.0.dir', 'asc')) === 'desc' ? 'desc' : 'asc';

            $orderableColumns = [
                0 => 'sort_order',
                1 => 'question',
                2 => 'faq_category_id',
                3 => 'layout_mode',
                4 => 'is_active',
                5 => 'updated_at',
            ];
            $orderBy = $orderableColumns[$orderColumn] ?? 'sort_order';

            $query = FaqItem::query()->with('category:id,label');
            $recordsTotal = FaqItem::query()->count();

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

            if ($categoryId !== '' && ctype_digit($categoryId)) {
                $query->where('faq_category_id', (int) $categoryId);
            }

            if (in_array($layoutMode, FaqItem::layoutModes(), true)) {
                $query->where('layout_mode', $layoutMode);
            }

            $recordsFiltered = (clone $query)->count();

            $items = $query
                ->orderBy($orderBy, $orderDir)
                ->skip($start)
                ->take($length)
                ->get();

            $data = $items->map(function (FaqItem $item): array {
                $layoutLabel = ucwords(str_replace('_', ' ', $item->layout_mode));
                $statusHtml = $item->is_active
                    ? '<span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">Active</span>'
                    : '<span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-600">Inactive</span>';

                $actionsHtml = '<div class="table-actions">'
                    .'<a href="'.route('admin.faq.items.edit', $item).'" class="inline-flex items-center px-2.5 py-1 text-xs font-medium text-[#0075de] border border-[#0075de]/25 bg-[#f2f9ff] rounded-md hover:bg-[#e6f3ff]">Edit</a>'
                    .'<form action="'.route('admin.faq.items.destroy', $item).'" method="post" class="inline js-delete-faq-item-form">'
                    .'<input type="hidden" name="_token" value="'.e(csrf_token()).'">'
                    .'<input type="hidden" name="_method" value="DELETE">'
                    .'<button type="submit" class="inline-flex items-center px-2.5 py-1 text-xs font-medium text-[#dd5b00] border border-[#dd5b00]/25 bg-[#fff8f0] rounded-md hover:bg-[#ffefe4]">'
                    .'<i class="fas fa-trash mr-1"></i>Delete</button>'
                    .'</form>'
                    .'</div>';

                return [
                    'sort_order' => (int) $item->sort_order,
                    'question' => e($item->question),
                    'category_label' => e($item->category?->label ?? '—'),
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

        return view('admin.faq.items.index', [
            'categories' => FaqCategory::query()->orderBy('sort_order')->get(['id', 'label']),
            'layoutModes' => FaqItem::layoutModes(),
        ]);
    }

    public function create(): View
    {
        $faqItem = new FaqItem([
            'layout_mode' => FaqItem::LAYOUT_COLLAPSED,
            'preview_images' => [],
            'expanded_images' => [],
            'is_active' => true,
            'sort_order' => 0,
        ]);

        return view('admin.faq.items.create', [
            'faqItem' => $faqItem,
            'categories' => FaqCategory::query()->orderBy('sort_order')->get(['id', 'label']),
            'layoutModes' => FaqItem::layoutModes(),
        ]);
    }

    public function store(FaqItemStoreRequest $request): RedirectResponse
    {
        $faqItem = FaqItem::query()->create(
            $this->faqItemService->normalizePayload($request->validated())
        );

        return redirect()
            ->route('admin.faq.items.edit', $faqItem)
            ->with('success', 'FAQ item created.');
    }

    public function edit(FaqItem $faq_item): View
    {
        $faq_item->load('category:id,label');

        return view('admin.faq.items.edit', [
            'faqItem' => $faq_item,
            'categories' => FaqCategory::query()->orderBy('sort_order')->get(['id', 'label']),
            'layoutModes' => FaqItem::layoutModes(),
        ]);
    }

    public function update(FaqItemUpdateRequest $request, FaqItem $faq_item): RedirectResponse
    {
        $faq_item->fill($this->faqItemService->normalizePayload($request->validated()));
        $faq_item->save();

        return redirect()
            ->route('admin.faq.items.edit', $faq_item)
            ->with('success', 'FAQ item saved.');
    }

    public function destroy(Request $request, FaqItem $faq_item): RedirectResponse|JsonResponse
    {
        $faq_item->delete();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'FAQ item deleted.',
            ]);
        }

        return redirect()
            ->route('admin.faq.items.index')
            ->with('success', 'FAQ item deleted.');
    }
}
