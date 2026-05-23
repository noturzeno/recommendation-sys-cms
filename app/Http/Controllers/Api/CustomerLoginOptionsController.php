<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Support\CustomerLoginMethodSettings;
use Illuminate\Http\JsonResponse;

class CustomerLoginOptionsController extends Controller
{
    public function __invoke(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'methods' => CustomerLoginMethodSettings::all(),
        ]);
    }
}
