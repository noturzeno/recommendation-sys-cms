<?php

namespace Tests\Feature;

use App\Models\MerchantProfile;
use App\Models\Region;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Tests for the merchant data flow:
 *   - Public: anyone can submit via GET/POST /merchant-info
 *   - Admin: authenticated users can list and view submissions
 */
class MerchantProfileAdminTest extends TestCase
{
    use RefreshDatabase;

    private int $regionIncrement = 1;

    protected function actingAsSuperAdmin(): User
    {
        $this->seed(RolesAndPermissionsSeeder::class);
        $user = User::factory()->admin()->create();
        $user->assignRole('super-admin');
        $this->actingAs($user);

        return $user;
    }

    private function createRegion(array $overrides = []): Region
    {
        $i = $this->regionIncrement++;

        return Region::query()->create(array_merge([
            'name' => 'Region '.$i,
            'slug' => 'region-'.$i,
            'is_active' => true,
            'sort_order' => $i,
        ], $overrides));
    }

    /**
     * @return array<string, mixed>
     */
    protected function validPublicPayload(int $regionId): array
    {
        return [
            'request_type' => MerchantProfile::REQUEST_TYPE_NEW_SHOP,
            'name_tc' => '商戶中文名',
            'name_en' => 'Merchant Name',
            'region_id' => $regionId,
            'address_tc' => '香港某地',
            'address_en' => 'Somewhere HK',
            'phone_primary' => '12345678',
            'phone_secondary' => '87654321',
            'phone_secondary_is_whatsapp' => '1',
            'merchant_categories' => [
                [
                    'key' => 'arcade',
                    'label' => '室內玩樂場',
                    'enabled' => '1',
                    'types' => '競技遊戲, 電競網吧, 其他',
                    'other_type' => '自訂類型',
                    'quantity' => '5-10',
                    'services' => '派對包場, 兒童設施',
                    'other_service' => '其他服務',
                ],
            ],
            'opening_hours' => [
                [
                    'day_key' => 'mon',
                    'label' => '星期一',
                    'enabled' => '1',
                    'is_24_hours' => '0',
                    'open_time' => '09:00',
                    'close_time' => '20:00',
                ],
            ],
            'other_info' => [
                'products_facilities' => ['tags' => '周邊商品, 其他', 'other' => '說明'],
                'services' => ['tags' => '生日派對', 'other' => ''],
                'offers_rewards' => ['tags' => '預訂優惠, 其他', 'other' => '額外優惠'],
                'payment_methods' => ['tags' => 'AlipayHK, Google Pay', 'other' => ''],
            ],
            'contact_name' => '王小明',
            'contact_email' => 'merchant@example.com',
            'is_owner_contact' => '1',
            'contact_phone' => '91234567',
            'merchant_overview' => '商戶概述內容',
            'online_booking_status' => MerchantProfile::TRI_STATE_YES,
            'online_booking_note' => '可網上訂位',
            'accessibility_status' => MerchantProfile::TRI_STATE_NO_INFO,
            'accessibility_note' => null,
            'pet_friendly_status' => MerchantProfile::TRI_STATE_NO,
            'pet_friendly_note' => '不適用',
            'sea_view_status' => MerchantProfile::TRI_STATE_YES,
            'sea_view_note' => '高層景觀',
            'parking_status' => MerchantProfile::TRI_STATE_NO_INFO,
            'parking_note' => null,
            'interest_tags' => '尋找合作夥伴, 廣告宣傳',
            'interest_other' => '其他意向',
            'customer_tip' => '最多500字的溫馨提示',
            'internal_note' => '我們會盡快回覆。',
        ];
    }

    // ──────────────────────────────────────────────────────
    // Public form tests
    // ──────────────────────────────────────────────────────

    public function test_public_can_view_merchant_submission_form(): void
    {
        $this->createRegion();

        $response = $this->get(route('merchant-submission.create'));

        $response->assertOk();
        $response->assertSee('提供商戶');
        $response->assertSee('基本資料');
    }

    public function test_public_can_submit_merchant_form_and_is_redirected_to_thanks(): void
    {
        Storage::fake('public');
        $region = $this->createRegion();

        $payload = $this->validPublicPayload($region->id);
        $payload['shop_front_image'] = UploadedFile::fake()->image('shop-front.jpg');

        $response = $this->post(route('merchant-submission.store'), $payload);

        $profile = MerchantProfile::query()->latest('id')->first();
        $this->assertNotNull($profile);
        $response->assertRedirect(route('merchant-submission.thanks'));

        $this->assertSame('商戶中文名', $profile->name_tc);
        $this->assertSame('pending', $profile->admin_status);
        $this->assertNotNull($profile->submitted_at);
        $this->assertSame(MerchantProfile::TRI_STATE_YES, $profile->online_booking_status);
        $this->assertSame(['競技遊戲', '電競網吧', '其他'], $profile->merchant_categories[0]['types'] ?? []);
        $this->assertSame(['尋找合作夥伴', '廣告宣傳'], $profile->interest_tags);
        $this->assertNotNull($profile->shop_front_image_path);
        $this->assertTrue(Storage::disk('public')->exists((string) $profile->shop_front_image_path));
    }

    public function test_public_submission_requires_mandatory_fields(): void
    {
        $response = $this->from(route('merchant-submission.create'))
            ->post(route('merchant-submission.store'), []);

        $response->assertRedirect(route('merchant-submission.create'));
        $response->assertSessionHasErrors(['request_type', 'name_tc', 'region_id', 'address_tc']);
    }

    public function test_thanks_page_is_accessible(): void
    {
        $response = $this->get(route('merchant-submission.thanks'));

        $response->assertOk();
        $response->assertSee('感謝');
    }

    // ──────────────────────────────────────────────────────
    // Admin listing / show tests
    // ──────────────────────────────────────────────────────

    public function test_guest_cannot_access_admin_merchant_profile_listing(): void
    {
        $response = $this->get(route('admin.merchant-profiles.index'));

        $response->assertRedirect(route('admin.login'));
    }

    public function test_super_admin_can_view_merchant_profiles_listing(): void
    {
        $this->actingAsSuperAdmin();

        $response = $this->get(route('admin.merchant-profiles.index'));

        $response->assertOk();
        $response->assertSee('Merchant Submissions');
    }

    public function test_admin_listing_returns_datatable_json(): void
    {
        $this->actingAsSuperAdmin();
        $region = $this->createRegion();
        MerchantProfile::query()->create([
            'request_type' => MerchantProfile::REQUEST_TYPE_NEW_SHOP,
            'region_id' => $region->id,
            'name_tc' => '測試商店',
            'address_tc' => '地址',
            'online_booking_status' => MerchantProfile::TRI_STATE_NO_INFO,
            'accessibility_status' => MerchantProfile::TRI_STATE_NO_INFO,
            'pet_friendly_status' => MerchantProfile::TRI_STATE_NO_INFO,
            'sea_view_status' => MerchantProfile::TRI_STATE_NO_INFO,
            'parking_status' => MerchantProfile::TRI_STATE_NO_INFO,
            'admin_status' => 'pending',
        ]);

        $response = $this->getJson(route('admin.merchant-profiles.index', [
            'draw' => 1,
            'start' => 0,
            'length' => 10,
        ]));

        $response->assertOk();
        $response->assertJsonStructure(['draw', 'recordsTotal', 'recordsFiltered', 'data']);
        $this->assertSame(1, $response->json('recordsTotal'));
    }

    public function test_admin_can_view_single_merchant_profile(): void
    {
        $this->actingAsSuperAdmin();
        $region = $this->createRegion();
        $profile = MerchantProfile::query()->create([
            'request_type' => MerchantProfile::REQUEST_TYPE_NEW_SHOP,
            'region_id' => $region->id,
            'name_tc' => '詳情測試',
            'address_tc' => '地址',
            'contact_email' => 'test@example.com',
            'online_booking_status' => MerchantProfile::TRI_STATE_NO_INFO,
            'accessibility_status' => MerchantProfile::TRI_STATE_NO_INFO,
            'pet_friendly_status' => MerchantProfile::TRI_STATE_NO_INFO,
            'sea_view_status' => MerchantProfile::TRI_STATE_NO_INFO,
            'parking_status' => MerchantProfile::TRI_STATE_NO_INFO,
            'admin_status' => 'pending',
        ]);

        $response = $this->get(route('admin.merchant-profiles.show', $profile));

        $response->assertOk();
        $response->assertSee('詳情測試');
        $response->assertSee('test@example.com');
    }
}
