<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Repositories\Faq\FaqPagePublicRepository;
use Illuminate\Http\JsonResponse;

class FaqPageController extends Controller
{
    public function __construct(
        protected FaqPagePublicRepository $faqPagePublicRepository
    ) {}

    /**
     * Full FAQ page payload for the storefront (/faq).
     */
    public function show(): JsonResponse
    {
        return response()->json($this->faqPagePublicRepository->pagePayload());
    }
}
