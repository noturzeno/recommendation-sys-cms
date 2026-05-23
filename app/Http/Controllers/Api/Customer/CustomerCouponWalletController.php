<?php

namespace App\Http\Controllers\Api\Customer;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\CustomerClaimedSimpleCoupon;
use App\Services\CustomerCouponTabQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class CustomerCouponWalletController extends Controller
{
    public function __construct(
        protected CustomerCouponTabQuery $customerCouponTabQuery,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $actor = $request->user();
        if (! $actor instanceof Customer) {
            return response()->json([
                'success' => false,
                'message' => 'Customer authentication required.',
            ], 403);
        }

        $validated = $request->validate([
            'tab' => ['sometimes', 'string', Rule::in(['usable', 'not_applicable'])],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:50'],
        ]);

        $tab = $validated['tab'] ?? 'usable';
        $perPage = (int) ($validated['per_page'] ?? 10);

        $paginator = $this->customerCouponTabQuery->paginateWallet($actor, $tab, $perPage);

        $data = $paginator->getCollection()->map(function (CustomerClaimedSimpleCoupon $claim) {
            return $this->mapWalletRow($claim);
        })->values()->all();

        return response()->json([
            'success' => true,
            'tab' => $tab,
            'data' => $data,
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'from' => $paginator->firstItem(),
                'to' => $paginator->lastItem(),
            ],
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    protected function mapWalletRow(CustomerClaimedSimpleCoupon $claim): array
    {
        $coupon = $claim->simpleCoupon;
        $usable = $this->customerCouponTabQuery->claimRowIsUsable($claim);

        if (! $coupon) {
            return [
                'claim_id' => $claim->id,
                'coupon' => null,
                'tab_state' => 'not_applicable',
                'cta' => [
                    'label' => '不適用',
                    'variant' => 'disabled',
                ],
            ];
        }

        return [
            'claim_id' => $claim->id,
            'claimed_at' => $claim->claimed_at?->toIso8601String(),
            'coupon' => [
                'id' => $coupon->id,
                'slug' => $coupon->slug,
                'title' => $coupon->title,
                'short_description' => $coupon->short_description,
                'brand_name' => $coupon->brand_name,
                'thumbnail_url' => $this->resolveThumbnailUrl($coupon->thumbnail_image),
                'detail_url' => $coupon->detail_url,
            ],
            'tab_state' => $usable ? 'usable' : 'not_applicable',
            'cta' => [
                'label' => $usable ? $coupon->displayCtaLabel() : '不適用',
                'variant' => $usable ? 'primary' : 'disabled',
            ],
            'voided_at' => $claim->voided_at?->toIso8601String(),
            'not_applicable_reason' => $claim->not_applicable_reason,
        ];
    }

    protected function resolveThumbnailUrl(?string $path): ?string
    {
        if (! $path || trim($path) === '') {
            return null;
        }
        if (preg_match('#^https?://#i', $path)) {
            return $path;
        }

        return Storage::disk('public')->url($path);
    }
}
