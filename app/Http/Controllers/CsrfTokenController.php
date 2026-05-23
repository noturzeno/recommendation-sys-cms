<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CsrfTokenController extends Controller
{
    /**
     * Refresh CSRF token
     *
     * This endpoint allows clients to refresh their CSRF token
     * when it expires, preventing token mismatch errors.
     */
    public function refresh(Request $request): JsonResponse
    {
        return response()->json([
            'token' => csrf_token(),
            'success' => true,
        ]);
    }
}
