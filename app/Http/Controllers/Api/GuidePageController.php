<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Repositories\Guide\GuidePagePublicRepository;
use Illuminate\Http\JsonResponse;

class GuidePageController extends Controller
{
    public function __construct(
        protected GuidePagePublicRepository $guidePagePublicRepository
    ) {}

    /**
     * Full guide page payload for the storefront (/guides).
     */
    public function show(): JsonResponse
    {
        return response()->json($this->guidePagePublicRepository->pagePayload());
    }
}
