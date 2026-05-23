<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PromotionLandingPageStoreRequest;
use App\Http\Requests\Admin\PromotionLandingPageUpdateRequest;
use App\Models\PromotionLandingPage;
use App\Services\Admin\PromotionLandingPageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PromotionLandingPageController extends Controller
{
    public function __construct(
        private PromotionLandingPageService $promotionLandingPageService
    ) {}

    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax() && $request->has('draw')) {
            $search = trim((string) $request->input('search.value', ''));
            $status = (string) $request->input('status', '');
            $start = max(0, (int) $request->input('start', 0));
            $length = (int) $request->input('length', 10);
            $length = $length > 0 ? $length : 10;
            $orderColumn = (int) $request->input('order.0.column', 4);
            $orderDir = strtolower((string) $request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';

            $orderableColumns = [
                0 => 'title',
                1 => 'slug',
                2 => 'status',
                3 => 'updated_at',
            ];
            $orderBy = $orderableColumns[$orderColumn] ?? 'updated_at';

            $query = PromotionLandingPage::query();
            $recordsTotal = PromotionLandingPage::query()->count();

            if ($search !== '') {
                $query->where(function ($builder) use ($search): void {
                    $builder->where('title', 'like', "%{$search}%")
                        ->orWhere('slug', 'like', "%{$search}%")
                        ->orWhere('meta_title', 'like', "%{$search}%");
                });
            }

            if (in_array($status, [PromotionLandingPage::STATUS_DRAFT, PromotionLandingPage::STATUS_PUBLISHED], true)) {
                $query->where('status', $status);
            }

            $recordsFiltered = (clone $query)->count();

            $pages = $query
                ->orderBy($orderBy, $orderDir)
                ->skip($start)
                ->take($length)
                ->get();

            $data = $pages->map(function (PromotionLandingPage $page): array {
                $statusHtml = $page->status === PromotionLandingPage::STATUS_PUBLISHED
                    ? '<span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-800">Published</span>'
                    : '<span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-900">Draft</span>';

                $actionsHtml = '<div class="table-actions">'
                    .'<a href="'.route('admin.promotion_landings.edit', $page).'" class="text-[#0075de] font-medium hover:underline">Edit</a>'
                    .'<form action="'.route('admin.promotion_landings.destroy', $page).'" method="post" class="inline js-delete-promotion-landing-form">'
                    .'<input type="hidden" name="_token" value="'.e(csrf_token()).'">'
                    .'<input type="hidden" name="_method" value="DELETE">'
                    .'<button type="submit" class="text-red-600 font-medium hover:underline">Delete</button>'
                    .'</form>'
                    .'</div>';

                return [
                    'title' => e($page->title),
                    'slug' => '<span class="font-mono text-xs text-[#31302e]">'.e($page->slug).'</span>',
                    'status_html' => $statusHtml,
                    'updated_at' => e($page->updated_at?->format('Y-m-d H:i') ?? '—'),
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

        return view('admin.promotion_landings.index');
    }

    public function create(): View
    {
        $page = new PromotionLandingPage([
            'status' => PromotionLandingPage::STATUS_DRAFT,
            'blocks' => [],
        ]);

        return view('admin.promotion_landings.create', compact('page'));
    }

    public function store(PromotionLandingPageStoreRequest $request): RedirectResponse
    {
        $page = new PromotionLandingPage;
        $data = $request->validated();
        $data['blocks'] = $request->input('blocks', []);
        $this->promotionLandingPageService->syncFromValidated($page, $data);

        return redirect()
            ->route('admin.promotion_landings.edit', $page)
            ->with('success', 'Promotion landing page created.');
    }

    public function edit(PromotionLandingPage $promotion_landing_page): View
    {
        return view('admin.promotion_landings.edit', ['page' => $promotion_landing_page]);
    }

    public function update(
        PromotionLandingPageUpdateRequest $request,
        PromotionLandingPage $promotion_landing_page
    ): RedirectResponse {
        $data = $request->validated();
        $data['blocks'] = $request->input('blocks', []);
        $this->promotionLandingPageService->syncFromValidated(
            $promotion_landing_page,
            $data
        );

        return redirect()
            ->route('admin.promotion_landings.edit', $promotion_landing_page)
            ->with('success', 'Promotion landing page saved.');
    }

    public function destroy(
        Request $request,
        PromotionLandingPage $promotion_landing_page
    ): RedirectResponse|JsonResponse {
        $this->promotionLandingPageService->purgeImagesForBlocks(
            is_array($promotion_landing_page->blocks) ? $promotion_landing_page->blocks : []
        );
        $promotion_landing_page->delete();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Promotion landing page deleted.',
            ]);
        }

        return redirect()
            ->route('admin.promotion_landings.index')
            ->with('success', 'Promotion landing page deleted.');
    }
}
