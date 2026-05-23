<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\CustomerClaimedSimpleCoupon;
use App\Models\SimpleCoupon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

class CustomerCouponTabQuery
{
    /**
     * @param  'usable'|'not_applicable'  $tab
     */
    public function paginateWallet(Customer $customer, string $tab, int $perPage = 10): LengthAwarePaginator
    {
        $query = match ($tab) {
            'usable' => $this->usableQuery($customer),
            'not_applicable' => $this->notApplicableQuery($customer),
            default => $this->usableQuery($customer)->whereRaw('0 = 1'),
        };

        return $query
            ->orderByDesc('customer_claimed_simple_coupons.claimed_at')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function usableQuery(Customer $customer): Builder
    {
        return $this->baseWalletQuery($customer)
            ->whereNull('customer_claimed_simple_coupons.voided_at')
            ->whereHas('simpleCoupon', fn (Builder $q) => $this->couponIsUsableScope($q));
    }

    public function notApplicableQuery(Customer $customer): Builder
    {
        return $this->baseWalletQuery($customer)
            ->where(function (Builder $w) {
                $w->whereNotNull('customer_claimed_simple_coupons.voided_at')
                    ->orWhereHas('simpleCoupon', fn (Builder $q) => $this->couponIsNotApplicableScope($q));
            });
    }

    protected function baseWalletQuery(Customer $customer): Builder
    {
        return CustomerClaimedSimpleCoupon::query()
            ->where('customer_claimed_simple_coupons.customer_id', $customer->id)
            ->with(['simpleCoupon']);
    }

    /**
     * Rules for **可使用**: published, not expired, CTA usable, wallet row not voided.
     */
    protected function couponIsUsableScope(Builder $q): void
    {
        $q->where('status', SimpleCoupon::STATUS_PUBLISHED)
            ->where('cta_type', '!=', SimpleCoupon::CTA_DISABLED)
            ->where(function (Builder $q2) {
                $q2->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            });
    }

    /**
     * Rules that push a coupon to **不適用** (when combined with OR voided wallet row elsewhere).
     */
    protected function couponIsNotApplicableScope(Builder $q): void
    {
        $q->where(function (Builder $inner) {
            $inner->where('status', '!=', SimpleCoupon::STATUS_PUBLISHED)
                ->orWhere('cta_type', SimpleCoupon::CTA_DISABLED)
                ->orWhere(function (Builder $t) {
                    $t->whereNotNull('expires_at')
                        ->where('expires_at', '<=', now());
                });
        });
    }

    /**
     * True when this claim would appear under the usable tab.
     */
    public function claimRowIsUsable(CustomerClaimedSimpleCoupon $claim): bool
    {
        $coupon = $claim->simpleCoupon;
        if (! $coupon || $claim->voided_at) {
            return false;
        }
        if ($coupon->status !== SimpleCoupon::STATUS_PUBLISHED || $coupon->cta_type === SimpleCoupon::CTA_DISABLED) {
            return false;
        }
        if ($coupon->expires_at && $coupon->expires_at->lte(now())) {
            return false;
        }

        return true;
    }
}
