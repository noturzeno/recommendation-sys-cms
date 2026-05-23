<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Repositories\Home\HomePagePublicRepository;
use Illuminate\Http\JsonResponse;

class HomePageController extends Controller
{
    public function __construct(
        private HomePagePublicRepository $homePagePublicRepository
    ) {}

    public function show(): JsonResponse
    {
        return response()->json($this->homePagePublicRepository->pagePayload());
    }
}
