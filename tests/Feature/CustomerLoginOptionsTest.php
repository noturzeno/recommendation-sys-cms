<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerLoginOptionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_endpoint_returns_method_flags(): void
    {
        $response = $this->getJson('/api/auth/customer-login-options');

        $response->assertSuccessful()
            ->assertJsonPath('success', true)
            ->assertJsonStructure([
                'success',
                'methods' => [
                    'email',
                    'google',
                    'facebook',
                    'phone',
                ],
            ]);
    }
}
