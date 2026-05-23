<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Repositories\Search\SearchPagePublicRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function __construct(
        private SearchPagePublicRepository $searchPagePublicRepository
    ) {}

    public function meta(): JsonResponse
    {
        return response()->json($this->searchPagePublicRepository->metaPayload());
    }

    public function shops(Request $request): JsonResponse
    {
        $filters = $request->only([
            'root_category_id',
            'sub_category_id',
            'option_ids',
            'option_id',
            'search',
            'sort',
            'page',
            'per_page',
        ]);

        return response()->json($this->searchPagePublicRepository->shopsPayload($filters));
    }

    public function offers(Request $request): JsonResponse
    {
        $filters = $request->only([
            'root_category_id',
            'option_ids',
            'option_id',
            'search',
            'sort',
            'page',
            'per_page',
        ]);

        return response()->json($this->searchPagePublicRepository->offersPayload($filters));
    }

    public function info(Request $request): JsonResponse
    {
        $filters = $request->only([
            'root_category_id',
            'option_ids',
            'option_id',
            'search',
            'sort',
            'page',
            'per_page',
        ]);

        return response()->json($this->searchPagePublicRepository->infoPayload($filters));
    }
}
