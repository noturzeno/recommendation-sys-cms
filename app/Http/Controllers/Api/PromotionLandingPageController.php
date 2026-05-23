<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Repositories\Promotion\PromotionLandingPublicRepository;
use Illuminate\Http\JsonResponse;

class PromotionLandingPageController extends Controller
{
    public function __construct(
        private PromotionLandingPublicRepository $promotionLandingPublicRepository
    ) {}

    public function show(string $slug): JsonResponse
    {
        $payload = $this->promotionLandingPublicRepository->findPublishedBySlug($slug);

        if ($payload === null) {
            return response()->json(['message' => 'Not found'], 404);
        }

        return response()->json($payload);
    }
}
