<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\CustomerBlogPostFavorite;
use App\Models\CustomerShopFavorite;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

class CustomerFavoritesTabQuery
{
    public function paginateShops(Customer $customer, int $perPage = 10): LengthAwarePaginator
    {
        return CustomerShopFavorite::query()
            ->where('customer_shop_favorites.customer_id', $customer->id)
            ->with([
                'shop',
                'shop.gallery',
                'shop.category',
                'shop.categories',
                'shop.filterOptions',
            ])
            ->orderByDesc('customer_shop_favorites.favorited_at')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function paginateBlogInfo(Customer $customer, int $perPage = 10): LengthAwarePaginator
    {
        return $this->baseBlogFavoritesQuery($customer)
            ->whereHas('blogPost.category', function (Builder $q) {
                $q->where('portal_section', 'info');
            })
            ->orderByDesc('customer_blog_post_favorites.favorited_at')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function paginateBlogGuide(Customer $customer, int $perPage = 10): LengthAwarePaginator
    {
        return $this->baseBlogFavoritesQuery($customer)
            ->whereHas('blogPost.category', function (Builder $q) {
                $q->where('portal_section', 'guide');
            })
            ->orderByDesc('customer_blog_post_favorites.favorited_at')
            ->paginate($perPage)
            ->withQueryString();
    }

    protected function baseBlogFavoritesQuery(Customer $customer): Builder
    {
        return CustomerBlogPostFavorite::query()
            ->where('customer_blog_post_favorites.customer_id', $customer->id)
            ->with([
                'blogPost',
                'blogPost.category',
                'blogPost.primaryCategory',
                'blogPost.categories',
            ]);
    }
}
