<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\UserLoginSession;
use App\Services\LoginSessionService;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class LoginSessionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndPermissionsSeeder::class);

        Http::fake([
            'https://www.google.com/recaptcha/api/siteverify' => Http::response(['success' => true], 200),
        ]);
    }

    /**
     * Login sessions record storefront customers against `customer_id`.
     */
    public function test_login_session_is_created_on_login(): void
    {
        $customer = Customer::factory()->create([
            'account_status' => 'active',
            'is_blacklisted' => false,
        ]);

        $response = $this->postJson('/login', [
            'email' => $customer->email,
            'password' => 'password',
            'role' => 'customer',
            'g-recaptcha-response' => 'test-token',
        ]);

        $response->assertSuccessful();

        $this->assertDatabaseHas('user_login_sessions', [
            'customer_id' => $customer->id,
            'user_id' => null,
            'is_active' => true,
        ]);

        $session = UserLoginSession::where('customer_id', $customer->id)->first();
        $this->assertNotNull($session);
        $this->assertTrue($session->is_active);
        $this->assertNotNull($session->login_at);
        $this->assertNotNull($session->ip_address);
    }

    public function test_login_session_is_marked_inactive_on_logout(): void
    {
        $customer = Customer::factory()->create([
            'account_status' => 'active',
            'is_blacklisted' => false,
        ]);

        $loginResponse = $this->postJson('/login', [
            'email' => $customer->email,
            'password' => 'password',
            'role' => 'customer',
            'g-recaptcha-response' => 'test-token',
        ]);

        $loginResponse->assertSuccessful();
        $token = $loginResponse->json('token');

        $session = UserLoginSession::where('customer_id', $customer->id)->first();
        $this->assertNotNull($session);
        $this->assertTrue($session->is_active);

        $this->withHeaders([
            'Authorization' => 'Bearer '.$token,
        ])->post('/logout')->assertRedirect();

        $this->assertFalse($session->fresh()->is_active);
        $this->assertNotNull($session->fresh()->logout_at);
    }

    /**
     * Test that login session service works correctly
     */
    public function test_login_session_service_creates_session(): void
    {
        $customer = Customer::factory()->create([
            'account_status' => 'active',
            'is_blacklisted' => false,
        ]);

        $request = new Request;
        $request->headers->set('User-Agent', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36');
        $request->setUserResolver(function () use ($customer) {
            return $customer;
        });

        $loginSessionService = app(LoginSessionService::class);
        $session = $loginSessionService->createLoginSession($customer, $request);

        $this->assertNotNull($session);
        $this->assertEquals($customer->id, $session->customer_id);
        $this->assertNull($session->user_id);
        $this->assertTrue($session->is_active);
        $this->assertNotNull($session->login_at);
    }

    /**
     * Test that login session service can get active session
     */
    public function test_login_session_service_can_get_active_session(): void
    {
        $customer = Customer::factory()->create([
            'account_status' => 'active',
            'is_blacklisted' => false,
        ]);

        session()->start();

        $sessionId = session()->getId();
        $session = UserLoginSession::factory()->create([
            'user_id' => null,
            'customer_id' => $customer->id,
            'is_active' => true,
            'session_id' => $sessionId,
        ]);

        $loginSessionService = app(LoginSessionService::class);
        $activeSession = $loginSessionService->getActiveSession($customer);

        $this->assertNotNull($activeSession);
        $this->assertEquals($session->id, $activeSession->id);
    }

    /**
     * Test that login session service can mark session as inactive
     */
    public function test_login_session_service_can_mark_session_inactive(): void
    {
        $customer = Customer::factory()->create([
            'account_status' => 'active',
            'is_blacklisted' => false,
        ]);

        $session = UserLoginSession::factory()->create([
            'user_id' => null,
            'customer_id' => $customer->id,
            'is_active' => true,
        ]);

        $loginSessionService = app(LoginSessionService::class);
        $loginSessionService->markSessionInactive($session);

        $session->refresh();
        $this->assertFalse($session->is_active);
        $this->assertNotNull($session->logout_at);
    }
}
