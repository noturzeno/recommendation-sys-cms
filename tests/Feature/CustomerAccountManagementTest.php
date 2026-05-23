<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CustomerAccountManagementTest extends TestCase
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

    public function test_get_account_returns_structured_payload(): void
    {
        $customer = Customer::factory()->create([
            'name' => 'Anne Lee',
            'gender' => Customer::GENDER_FEMALE,
            'phone' => '91234567',
        ]);

        $response = $this->withHeaders($this->bearerForCustomer($customer))
            ->getJson('/api/customer/account');

        $response->assertSuccessful()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.display_name', 'Anne Lee')
            ->assertJsonPath('data.membership_number', $customer->public_membership_number)
            ->assertJsonPath('data.personal.username', $customer->username)
            ->assertJsonPath('data.personal.gender', Customer::GENDER_FEMALE)
            ->assertJsonPath('data.login.email', $customer->email)
            ->assertJsonPath('data.login.phone', '91234567')
            ->assertJsonPath('data.login.email_read_only', true)
            ->assertJsonPath('data.password_policy.min_length', 8)
            ->assertJsonPath('data.password_policy.max_length', 20)
            ->assertJsonPath('data.password_policy.requires_symbol', true);

        $messageZh = $response->json('data.password_policy.message_zh');
        $this->assertIsString($messageZh);
        $this->assertStringContainsString('密碼', $messageZh);
    }

    public function test_get_account_forbidden_for_staff_user(): void
    {
        $user = User::factory()->create(['account_status' => 'active', 'is_blacklisted' => false]);

        $this->withHeaders($this->bearerForUser($user))
            ->getJson('/api/customer/account')
            ->assertForbidden()
            ->assertJsonPath('message', 'Customer authentication required.');
    }

    public function test_put_profile_updates_customer_username_and_gender(): void
    {
        $customer = Customer::factory()->create([
            'name' => 'Test User',
            'username' => 'original-user',
        ]);

        $payload = [
            'name' => 'Test User',
            'email' => $customer->email,
            'phone' => '99887766',
            'dob' => '1995-06-01',
            'username' => 'updated-username',
            'gender' => Customer::GENDER_MALE,
        ];

        $response = $this->withHeaders($this->bearerForCustomer($customer))
            ->putJson('/api/profile', $payload);

        $response->assertSuccessful();

        $customer->refresh();
        $this->assertSame('updated-username', $customer->username);
        $this->assertSame(Customer::GENDER_MALE, $customer->gender);
        $this->assertSame('99887766', $customer->phone);
    }

    public function test_put_profile_rejects_email_change_for_customer(): void
    {
        $customer = Customer::factory()->create();

        $response = $this->withHeaders($this->bearerForCustomer($customer))
            ->putJson('/api/profile', [
                'name' => $customer->name,
                'email' => 'hacker@example.com',
                'phone' => null,
                'dob' => null,
                'username' => $customer->username,
            ]);

        $response->assertStatus(422);
        $this->assertSame($customer->email, $customer->fresh()->email);
    }

    public function test_change_password_rejects_weak_password(): void
    {
        $customer = Customer::factory()->create();

        $response = $this->withHeaders($this->bearerForCustomer($customer))
            ->putJson('/api/change-password', [
                'current_password' => 'password',
                'password' => 'short',
                'password_confirmation' => 'short',
            ]);

        $response->assertStatus(422);
    }

    public function test_change_password_accepts_valid_password(): void
    {
        $customer = Customer::factory()->create();

        $response = $this->withHeaders($this->bearerForCustomer($customer))
            ->putJson('/api/change-password', [
                'current_password' => 'password',
                'password' => 'Abcd1234!',
                'password_confirmation' => 'Abcd1234!',
            ]);

        $response->assertSuccessful();
        $this->assertTrue(Hash::check('Abcd1234!', $customer->fresh()->password));
    }

    public function test_profile_navigation_account_href_uses_customer_account_endpoint(): void
    {
        $customer = Customer::factory()->create();

        $response = $this->withHeaders($this->bearerForCustomer($customer))
            ->getJson('/api/customer/profile');

        $navKeys = collect($response->json('data.portal_navigation'))->keyBy('key');
        $this->assertStringContainsString('/api/customer/account', $navKeys->get('account')['href']);
    }
}
