<?php

namespace App\Http\Controllers\Api\Customer;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CustomerAccountController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        $actor = $request->user();
        if (! $actor instanceof Customer) {
            return response()->json([
                'success' => false,
                'message' => 'Customer authentication required.',
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'avatar_url' => $actor->profile_image_url,
                'display_name' => $actor->name,
                'membership_number' => $actor->public_membership_number,
                'personal' => [
                    'username' => $actor->username,
                    'dob' => $actor->dob?->toDateString(),
                    'gender' => $actor->gender,
                ],
                'login' => [
                    'email' => $actor->email,
                    'phone' => $actor->phone,
                    'email_read_only' => true,
                ],
                'password_policy' => [
                    'min_length' => 8,
                    'max_length' => 20,
                    'requires_letter' => true,
                    'requires_number' => true,
                    'requires_symbol' => true,
                    'message_zh' => '密碼必須由8-20位字元組成，當中包括數字，字母及特殊符號。',
                ],
            ],
        ]);
    }
}
