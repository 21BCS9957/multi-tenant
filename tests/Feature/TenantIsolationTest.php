<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Role;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TenantIsolationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_tenant_identification_required()
    {
        $response = $this->postJson('/api/login', [
            'email' => 'admin@acme.com',
            'password' => 'password',
        ]);

        $response->assertStatus(400)
            ->assertJson([
                'error' => 'Tenant identifier is required. Please provide ?tenant=code or X-Tenant header.'
            ]);
    }

    public function test_invalid_tenant_returns_404()
    {
        $response = $this->postJson('/api/login?tenant=invalid', [
            'email' => 'admin@acme.com',
            'password' => 'password',
        ]);

        $response->assertStatus(404)
            ->assertJson([
                'error' => 'Tenant not found.'
            ]);
    }

    public function test_inactive_tenant_blocked()
    {
        $response = $this->postJson('/api/login?tenant=gamma', [
            'email' => 'admin@gamma.com',
            'password' => 'password',
        ]);

        $response->assertStatus(403)
            ->assertJsonFragment([
                'error' => 'This tenant account is inactive. Please contact support.'
            ]);
    }

    public function test_tenant_can_only_see_own_projects()
    {
        $acmeTenant = Tenant::where('tenant_code', 'acme')->first();
        $betaTenant = Tenant::where('tenant_code', 'beta')->first();

        $acmeUser = User::where('tenant_id', $acmeTenant->id)->first();
        $betaUser = User::where('tenant_id', $betaTenant->id)->first();

        $acmeToken = $acmeUser->createToken('test')->plainTextToken;
        $betaToken = $betaUser->createToken('test')->plainTextToken;

        $acmeProjects = $this->getJson('/api/projects?tenant=acme', [
            'Authorization' => "Bearer $acmeToken"
        ])->json('data');

        $betaProjects = $this->getJson('/api/projects?tenant=beta', [
            'Authorization' => "Bearer $betaToken"
        ])->json('data');

        foreach ($acmeProjects as $project) {
            $this->assertEquals($acmeTenant->id, $project['tenant_id']);
        }

        foreach ($betaProjects as $project) {
            $this->assertEquals($betaTenant->id, $project['tenant_id']);
        }

        $this->assertNotEquals(
            collect($acmeProjects)->pluck('id')->toArray(),
            collect($betaProjects)->pluck('id')->toArray()
        );
    }

    public function test_user_cannot_access_another_tenant_project()
    {
        $acmeTenant = Tenant::where('tenant_code', 'acme')->first();
        $betaTenant = Tenant::where('tenant_code', 'beta')->first();

        $acmeUser = User::where('tenant_id', $acmeTenant->id)->first();
        $betaProject = Project::where('tenant_id', $betaTenant->id)->first();

        $token = $acmeUser->createToken('test')->plainTextToken;

        $response = $this->getJson("/api/projects/{$betaProject->id}?tenant=acme", [
            'Authorization' => "Bearer $token"
        ]);

        $response->assertStatus(404);
    }

    public function test_login_with_header_tenant_identification()
    {
        $response = $this->postJson('/api/login', [
            'email' => 'admin@acme.com',
            'password' => 'password',
        ], [
            'X-Tenant' => 'acme'
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'message',
                'data' => [
                    'user',
                    'token',
                ],
            ]);
    }
}
