<?php

namespace Tests\Feature;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_user_can_login_with_valid_credentials()
    {
        $response = $this->postJson('/api/login?tenant=acme', [
            'email' => 'admin@acme.com',
            'password' => 'password',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'message',
                'data' => [
                    'user' => ['id', 'name', 'email', 'roles'],
                    'token',
                ],
            ]);
    }

    public function test_user_cannot_login_with_invalid_credentials()
    {
        $response = $this->postJson('/api/login?tenant=acme', [
            'email' => 'admin@acme.com',
            'password' => 'wrongpassword',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    public function test_authenticated_user_can_get_profile()
    {
        $user = User::where('email', 'admin@acme.com')->first();
        $token = $user->createToken('test')->plainTextToken;

        $response = $this->getJson('/api/me?tenant=acme', [
            'Authorization' => "Bearer $token"
        ]);

        $response->assertStatus(200)
            ->assertJsonFragment(['email' => 'admin@acme.com']);
    }

    public function test_user_can_logout()
    {
        $user = User::where('email', 'admin@acme.com')->first();
        $token = $user->createToken('test')->plainTextToken;

        $response = $this->postJson('/api/logout?tenant=acme', [], [
            'Authorization' => "Bearer $token"
        ]);

        $response->assertStatus(200)
            ->assertJsonFragment(['message' => 'Logout successful.']);
    }
}
