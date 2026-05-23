<?php

namespace App\Services\Admin;

use App\Models\ShopReview;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class InteractionService
{
    public function getReviews(array $filters = [], int $perPage = 15, ?Request $request = null): LengthAwarePaginator
    {
        return new LengthAwarePaginator([], 0, $perPage);
    }

    public function getPendingReviewsCount(): int
    {
        return ShopReview::where('status', ShopReview::STATUS_PENDING)->count();
    }

    public function getBookingStatistics(): array
    {
        return [];
    }

    public function getInteractionStatistics(): array
    {
        return [
            'reviews' => [],
            'wishlists' => [],
        ];
    }
}
