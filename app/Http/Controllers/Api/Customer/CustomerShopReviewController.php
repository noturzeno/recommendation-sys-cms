<?php

namespace App\Http\Controllers\Api\Customer;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\ShopReview;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CustomerShopReviewController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $actor = $request->user();
        if (! $actor instanceof Customer) {
            return response()->json([
                'success' => false,
                'message' => 'Customer authentication required.',
            ], 403);
        }

        $validated = $request->validate([
            'tab' => ['sometimes', 'string', Rule::in(['approved', 'pending'])],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:50'],
        ]);

        $tab = $validated['tab'] ?? 'approved';
        $perPage = (int) ($validated['per_page'] ?? 10);

        $query = $actor->shopReviews()
            ->with(['shop:id,label,label_en,slug']);

        if ($tab === 'approved') {
            $query->where('status', ShopReview::STATUS_APPROVED);
        } else {
            $query->whereIn('status', [ShopReview::STATUS_PENDING, ShopReview::STATUS_HIDDEN]);
        }

        $paginator = $query
            ->orderByDesc('created_at')
            ->paginate($perPage)
            ->withQueryString();

        $maskedName = $this->maskName($actor->name);

        $data = $paginator->getCollection()->map(function (ShopReview $review) use ($maskedName) {
            return [
                'id' => $review->id,
                'shop' => [
                    'id' => $review->shop?->id,
                    'label' => $review->shop?->label,
                    'label_en' => $review->shop?->label_en,
                    'slug' => $review->shop?->slug,
                ],
                'rating' => (int) $review->rating,
                'title' => $review->title,
                'comment' => $review->comment,
                'tags' => is_array($review->tags) ? array_values($review->tags) : [],
                'images' => is_array($review->images) ? array_values($review->images) : [],
                'visit_date' => $review->visit_date?->toDateString(),
                'helpful_count' => (int) ($review->helpful_count ?? 0),
                'status' => $review->status,
                'status_display' => $review->statusDisplayLabel(),
                'admin_reply' => $review->admin_reply,
                'author_name_masked' => $maskedName,
                'created_at' => $review->created_at?->toIso8601String(),
            ];
        })->values()->all();

        return response()->json([
            'success' => true,
            'tab' => $tab,
            'data' => $data,
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'from' => $paginator->firstItem(),
                'to' => $paginator->lastItem(),
            ],
        ]);
    }

    private function maskName(string $name): string
    {
        $parts = preg_split('/\s+/', trim($name), 2);
        $first = $parts[0] ?? '';
        $last = isset($parts[1]) ? mb_substr($parts[1], 0, 1).'*****' : '';

        return trim($first.' '.$last);
    }
}
