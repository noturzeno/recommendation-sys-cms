<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\CustomerClaimedSimpleCoupon;
use App\Models\Shop;
use App\Models\ShopReview;
use App\Models\SimpleCoupon;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerPortalApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndPermissionsSeeder::class);
    }

    protected function bearerForCustomer(Customer $customer): array
    {
        return [
            'Authorization' => 'Bearer '.$customer->createToken('test')->plainTextToken,
        ];
    }

    protected function bearerForUser(User $user): array
    {
        return [
            'Authorization' => 'Bearer '.$user->createToken('test')->plainTextToken,
        ];
    }

    public function test_profile_includes_membership_and_portal_navigation(): void
    {
        $customer = Customer::factory()->create([
            'name' => 'Portal User',
            'public_membership_number' => 'XB-TEST1234',
        ]);

        $response = $this->withHeaders($this->bearerForCustomer($customer))
            ->getJson('/api/customer/profile');

        $response->assertSuccessful()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.name', 'Portal User')
            ->assertJsonPath('data.membership_number', 'XB-TEST1234')
            ->assertJsonPath('data.notifications.unread_count', 0);

        $response->assertJsonPath('data.portal_navigation.0.key', 'my_coupons');
        $response->assertJsonPath('data.portal_navigation.0.implemented', true);
        $response->assertJsonPath('data.portal_navigation.1.key', 'favorites');
        $response->assertJsonPath('data.portal_navigation.1.implemented', true);
        $this->assertNotNull($response->json('data.portal_navigation.1.href'));
        $response->assertJsonPath('data.portal_navigation.2.key', 'reviews');
        $response->assertJsonPath('data.portal_navigation.2.implemented', true);
        $response->assertJsonPath('data.portal_navigation.3.key', 'account');
        $response->assertJsonPath('data.portal_navigation.3.implemented', true);
    }

    public function test_coupon_wallet_splits_usable_and_not_applicable_tabs(): void
    {
        $customer = Customer::factory()->create();

        $usableCoupon = SimpleCoupon::factory()->published()->create();
        $expiredCoupon = SimpleCoupon::factory()->published()->expired()->create();

        CustomerClaimedSimpleCoupon::factory()->create([
            'customer_id' => $customer->id,
            'simple_coupon_id' => $usableCoupon->id,
            'voided_at' => null,
        ]);
        CustomerClaimedSimpleCoupon::factory()->create([
            'customer_id' => $customer->id,
            'simple_coupon_id' => $expiredCoupon->id,
            'voided_at' => null,
        ]);

        $headers = $this->bearerForCustomer($customer);

        $usable = $this->withHeaders($headers)->getJson('/api/customer/coupons?tab=usable');
        $usable->assertSuccessful()->assertJsonPath('tab', 'usable');
        $usable->assertJsonPath('meta.total', 1);
        $usable->assertJsonPath('data.0.coupon.slug', $usableCoupon->slug);
        $usable->assertJsonPath('data.0.cta.variant', 'primary');

        $notOk = $this->withHeaders($headers)->getJson('/api/customer/coupons?tab=not_applicable');
        $notOk->assertSuccessful()->assertJsonPath('tab', 'not_applicable');
        $notOk->assertJsonPath('meta.total', 1);
        $notOk->assertJsonPath('data.0.cta.label', '不適用');
        $notOk->assertJsonPath('data.0.cta.variant', 'disabled');
    }

    public function test_voided_claim_appears_only_under_not_applicable(): void
    {
        $customer = Customer::factory()->create();
        $coupon = SimpleCoupon::factory()->published()->create();

        CustomerClaimedSimpleCoupon::factory()->voided()->create([
            'customer_id' => $customer->id,
            'simple_coupon_id' => $coupon->id,
        ]);

        $headers = $this->bearerForCustomer($customer);

        $this->withHeaders($headers)->getJson('/api/customer/coupons?tab=usable')
            ->assertJsonPath('meta.total', 0);

        $this->withHeaders($headers)->getJson('/api/customer/coupons?tab=not_applicable')
            ->assertJsonPath('meta.total', 1);
    }

    public function test_staff_token_cannot_access_customer_portal_endpoints(): void
    {
        $user = User::factory()->create(['account_status' => 'active', 'is_blacklisted' => false]);

        foreach (['/api/customer/profile', '/api/customer/account', '/api/customer/coupons', '/api/customer/reviews'] as $uri) {
            $this->withHeaders($this->bearerForUser($user))
                ->getJson($uri)
                ->assertForbidden()
                ->assertJsonPath('message', 'Customer authentication required.');
        }
    }

    public function test_customer_reviews_list_is_scoped_and_paginated(): void
    {
        $customer = Customer::factory()->create();
        $otherCustomer = Customer::factory()->create();
        $shop = Shop::factory()->create(['label' => 'Test Bistro', 'slug' => 'test-bistro']);

        ShopReview::factory()->create([
            'customer_id' => $customer->id,
            'shop_id' => $shop->id,
            'title' => 'Great visit',
            'rating' => 5,
            'status' => ShopReview::STATUS_APPROVED,
        ]);
        ShopReview::factory()->create([
            'customer_id' => $otherCustomer->id,
            'shop_id' => $shop->id,
        ]);

        $response = $this->withHeaders($this->bearerForCustomer($customer))
            ->getJson('/api/customer/reviews?per_page=10');

        $response->assertSuccessful()
            ->assertJsonPath('meta.total', 1)
            ->assertJsonPath('data.0.shop.label', 'Test Bistro')
            ->assertJsonPath('data.0.title', 'Great visit')
            ->assertJsonPath('data.0.rating', 5);
    }
}
