<?php

namespace App\Http\Controllers\Api\Customer;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CustomerPortalProfileController extends Controller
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
                'name' => $actor->name,
                'email' => $actor->email,
                'username' => $actor->username,
                'membership_number' => $actor->public_membership_number,
                'avatar_url' => $actor->profile_image_url,
                'notifications' => [
                    'unread_count' => 0,
                ],
                'portal_navigation' => $this->portalNavigation(),
            ],
        ]);
    }

    /**
     * Sidebar contract for v1.6 customer portal (Figma); hrefs are API paths until a web shell exists.
     *
     * @return array<int, array<string, mixed>>
     */
    protected function portalNavigation(): array
    {
        return [
            [
                'key' => 'my_coupons',
                'label_zh' => '我的優惠',
                'href' => url('/api/customer/coupons'),
                'implemented' => true,
            ],
            [
                'key' => 'favorites',
                'label_zh' => '我的收藏',
                'href' => url('/api/customer/favorites'),
                'implemented' => true,
            ],
            [
                'key' => 'reviews',
                'label_zh' => '我的評價',
                'href' => url('/api/customer/reviews'),
                'implemented' => true,
            ],
            [
                'key' => 'account',
                'label_zh' => '賬戶管理',
                'href' => url('/api/customer/account'),
                'implemented' => true,
            ],
        ];
    }
}
