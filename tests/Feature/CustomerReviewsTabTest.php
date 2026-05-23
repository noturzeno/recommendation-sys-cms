<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Shop;
use App\Models\ShopReview;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerReviewsTabTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesAndPermissionsSeeder::class);
    }

    protected function bearerForCustomer(Customer $customer): array
    {
        return ['Authorization' => 'Bearer '.$customer->createToken('test')->plainTextToken];
    }

    protected function bearerForUser(User $user): array
    {
        return ['Authorization' => 'Bearer '.$user->createToken('test')->plainTextToken];
    }

    public function test_approved_tab_returns_only_approved_reviews(): void
    {
        $customer = Customer::factory()->create(['name' => 'Anne Lee']);
        $shop = Shop::factory()->create(['label' => '兒童國度', 'label_en' => 'Kiztopia', 'slug' => 'kiz']);

        ShopReview::factory()->create([
            'customer_id' => $customer->id,
            'shop_id' => $shop->id,
            'title' => 'Great fun',
            'status' => ShopReview::STATUS_APPROVED,
        ]);
        ShopReview::factory()->create([
            'customer_id' => $customer->id,
            'shop_id' => $shop->id,
            'title' => 'Waiting',
            'status' => ShopReview::STATUS_PENDING,
        ]);

        $response = $this->withHeaders($this->bearerForCustomer($customer))
            ->getJson('/api/customer/reviews?tab=approved');

        $response->assertSuccessful()
            ->assertJsonPath('tab', 'approved')
            ->assertJsonPath('meta.total', 1)
            ->assertJsonPath('data.0.title', 'Great fun')
            ->assertJsonPath('data.0.status', ShopReview::STATUS_APPROVED)
            ->assertJsonPath('data.0.status_display', '已批核');
    }

    public function test_pending_tab_returns_pending_and_hidden_reviews(): void
    {
        $customer = Customer::factory()->create();
        $shop = Shop::factory()->create();

        ShopReview::factory()->create([
            'customer_id' => $customer->id,
            'shop_id' => $shop->id,
            'title' => 'Waiting approval',
            'status' => ShopReview::STATUS_PENDING,
        ]);
        ShopReview::factory()->create([
            'customer_id' => $customer->id,
            'shop_id' => $shop->id,
            'title' => 'Was rejected',
            'status' => ShopReview::STATUS_HIDDEN,
        ]);
        ShopReview::factory()->create([
            'customer_id' => $customer->id,
            'shop_id' => $shop->id,
            'title' => 'Already approved',
            'status' => ShopReview::STATUS_APPROVED,
        ]);

        $response = $this->withHeaders($this->bearerForCustomer($customer))
            ->getJson('/api/customer/reviews?tab=pending');

        $response->assertSuccessful()
            ->assertJsonPath('tab', 'pending')
            ->assertJsonPath('meta.total', 2);

        $statuses = collect($response->json('data'))->pluck('status')->sort()->values()->all();
        $this->assertEqualsCanonicalizing(
            [ShopReview::STATUS_PENDING, ShopReview::STATUS_HIDDEN],
            $statuses
        );
    }

    public function test_pending_tab_shows_correct_status_display_labels(): void
    {
        $customer = Customer::factory()->create();
        $shop = Shop::factory()->create();

        ShopReview::factory()->create([
            'customer_id' => $customer->id,
            'shop_id' => $shop->id,
            'status' => ShopReview::STATUS_PENDING,
        ]);
        ShopReview::factory()->create([
            'customer_id' => $customer->id,
            'shop_id' => $shop->id,
            'status' => ShopReview::STATUS_HIDDEN,
        ]);

        $response = $this->withHeaders($this->bearerForCustomer($customer))
            ->getJson('/api/customer/reviews?tab=pending');

        $labels = collect($response->json('data'))->pluck('status_display')->sort()->values()->all();
        $this->assertEqualsCanonicalizing(['待批核', '已否決'], $labels);
    }

    public function test_default_tab_is_approved(): void
    {
        $customer = Customer::factory()->create();
        $shop = Shop::factory()->create();

        ShopReview::factory()->create([
            'customer_id' => $customer->id,
            'shop_id' => $shop->id,
            'status' => ShopReview::STATUS_APPROVED,
        ]);
        ShopReview::factory()->create([
            'customer_id' => $customer->id,
            'shop_id' => $shop->id,
            'status' => ShopReview::STATUS_PENDING,
        ]);

        $response = $this->withHeaders($this->bearerForCustomer($customer))
            ->getJson('/api/customer/reviews');

        $response->assertSuccessful()
            ->assertJsonPath('tab', 'approved')
            ->assertJsonPath('meta.total', 1);
    }

    public function test_response_includes_new_fields(): void
    {
        $customer = Customer::factory()->create(['name' => 'Sarah Lee']);
        $shop = Shop::factory()->create(['label' => '兒童國度', 'label_en' => 'Kiztopia']);

        ShopReview::factory()->create([
            'customer_id' => $customer->id,
            'shop_id' => $shop->id,
            'status' => ShopReview::STATUS_APPROVED,
            'images' => ['https://example.com/img1.jpg', 'https://example.com/img2.jpg'],
            'tags' => ['交通方便', '員工友善'],
        ]);

        $response = $this->withHeaders($this->bearerForCustomer($customer))
            ->getJson('/api/customer/reviews?tab=approved');

        $response->assertSuccessful()
            ->assertJsonPath('data.0.shop.label_en', 'Kiztopia')
            ->assertJsonPath('data.0.status_display', '已批核')
            ->assertJsonPath('data.0.author_name_masked', 'Sarah L*****');

        $this->assertCount(2, $response->json('data.0.images'));
        $this->assertCount(2, $response->json('data.0.tags'));
    }

    public function test_reviews_scoped_to_authenticated_customer_only(): void
    {
        $customer = Customer::factory()->create();
        $other = Customer::factory()->create();
        $shop = Shop::factory()->create();

        ShopReview::factory()->create([
            'customer_id' => $customer->id,
            'shop_id' => $shop->id,
            'status' => ShopReview::STATUS_APPROVED,
        ]);
        ShopReview::factory()->create([
            'customer_id' => $other->id,
            'shop_id' => $shop->id,
            'status' => ShopReview::STATUS_APPROVED,
        ]);

        $response = $this->withHeaders($this->bearerForCustomer($customer))
            ->getJson('/api/customer/reviews?tab=approved');

        $response->assertSuccessful()->assertJsonPath('meta.total', 1);
    }

    public function test_mask_name_single_word(): void
    {
        $customer = Customer::factory()->create(['name' => 'Madonna']);
        $shop = Shop::factory()->create();

        ShopReview::factory()->create([
            'customer_id' => $customer->id,
            'shop_id' => $shop->id,
            'status' => ShopReview::STATUS_APPROVED,
        ]);

        $response = $this->withHeaders($this->bearerForCustomer($customer))
            ->getJson('/api/customer/reviews?tab=approved');

        $response->assertSuccessful()
            ->assertJsonPath('data.0.author_name_masked', 'Madonna');
    }

    public function test_staff_token_cannot_access_reviews(): void
    {
        $user = User::factory()->create(['account_status' => 'active', 'is_blacklisted' => false]);

        $this->withHeaders($this->bearerForUser($user))
            ->getJson('/api/customer/reviews')
            ->assertForbidden()
            ->assertJsonPath('message', 'Customer authentication required.');
    }
}
