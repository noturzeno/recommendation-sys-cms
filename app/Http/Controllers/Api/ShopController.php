<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Shop\ShopCardResource;
use App\Http\Resources\Shop\ShopDetailResource;
use App\Http\Resources\Shop\ShopReviewResource;
use App\Repositories\Shop\ShopDetailPublicRepository;
use App\Repositories\Shop\ShopPublicRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function __construct(
        protected ShopPublicRepository $shopPublicRepository,
        protected ShopDetailPublicRepository $shopDetailPublicRepository
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->only([
            'tab_id',
            'sub_category_id',
            'option_ids',
            'option_id',
            'search',
            'is_recommended',
        ]);

        $perPage = min(max((int) $request->query('per_page', config('shop_listing.default_per_page', 12)), 1), 48);
        $page = max(1, (int) $request->query('page', 1));

        $result = $this->shopPublicRepository->paginateListingWithSponsorship($filters, $page, $perPage);

        $response = ShopCardResource::collection($result['paginator'])->toResponse($request);
        $payload = $response->getData(true);

        $payload['meta'] = array_merge($payload['meta'] ?? [], [
            'sponsors_per_page' => $result['sponsors_per_page'],
            'normal_per_page' => $result['normal_per_page'],
            'sponsor_total' => $result['sponsor_total'],
            'normal_total' => $result['normal_total'],
        ]);

        return response()->json($payload);
    }

    public function show(Request $request, string $slug): ShopDetailResource|JsonResponse
    {
        $shop = $this->shopDetailPublicRepository->findActiveBySlug($slug);

        if (! $shop) {
            return response()->json(['message' => 'Shop not found.'], 404);
        }

        $detailPayload = $this->shopDetailPublicRepository->detailPayload($shop);

        return new ShopDetailResource($detailPayload);
    }

    public function reviews(Request $request, string $slug): JsonResponse
    {
        $shop = $this->shopDetailPublicRepository->findActiveBySlug($slug);

        if (! $shop) {
            return response()->json(['message' => 'Shop not found.'], 404);
        }

        $perPage = min(max((int) $request->query('per_page', 10), 1), 48);
        $page = max(1, (int) $request->query('page', 1));

        $reviews = $this->shopDetailPublicRepository->paginateReviews($shop, $page, $perPage);

        return ShopReviewResource::collection($reviews)->response();
    }
}
