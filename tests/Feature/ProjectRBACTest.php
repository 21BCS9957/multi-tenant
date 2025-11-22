<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Role;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectRBACTest extends TestCase
{
    use RefreshDatabase;

    protected Tenant $tenant;
    protected User $admin;
    protected User $manager;
    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();

        $this->tenant = Tenant::where('tenant_code', 'acme')->first();
        $this->admin = User::where('email', 'admin@acme.com')->first();
        $this->manager = User::where('email', 'manager@acme.com')->first();
        $this->user = User::where('email', 'user@acme.com')->first();
    }

    public function test_admin_can_view_projects()
    {
        $token = $this->admin->createToken('test')->plainTextToken;

        $response = $this->getJson('/api/projects?tenant=acme', [
            'Authorization' => "Bearer $token"
        ]);

        $response->assertStatus(200);
    }

    public function test_admin_can_create_project()
    {
        $token = $this->admin->createToken('test')->plainTextToken;

        $response = $this->postJson('/api/projects?tenant=acme', [
            'name' => 'New Admin Project',
            'description' => 'Created by admin',
            'status' => 'active',
        ], [
            'Authorization' => "Bearer $token"
        ]);

        $response->assertStatus(201)
            ->assertJsonFragment(['name' => 'New Admin Project']);
    }

    public function test_admin_can_update_project()
    {
        $token = $this->admin->createToken('test')->plainTextToken;
        $project = Project::where('tenant_id', $this->tenant->id)->first();

        $response = $this->putJson("/api/projects/{$project->id}?tenant=acme", [
            'name' => 'Updated by Admin',
        ], [
            'Authorization' => "Bearer $token"
        ]);

        $response->assertStatus(200)
            ->assertJsonFragment(['name' => 'Updated by Admin']);
    }

    public function test_admin_can_delete_project()
    {
        $token = $this->admin->createToken('test')->plainTextToken;
        $project = Project::where('tenant_id', $this->tenant->id)->first();

        $response = $this->deleteJson("/api/projects/{$project->id}?tenant=acme", [], [
            'Authorization' => "Bearer $token"
        ]);

        $response->assertStatus(200);
    }

    public function test_manager_can_create_project()
    {
        $token = $this->manager->createToken('test')->plainTextToken;

        $response = $this->postJson('/api/projects?tenant=acme', [
            'name' => 'New Manager Project',
            'description' => 'Created by manager',
        ], [
            'Authorization' => "Bearer $token"
        ]);

        $response->assertStatus(201);
    }

    public function test_manager_can_update_project()
    {
        $token = $this->manager->createToken('test')->plainTextToken;
        $project = Project::where('tenant_id', $this->tenant->id)->first();

        $response = $this->putJson("/api/projects/{$project->id}?tenant=acme", [
            'name' => 'Updated by Manager',
        ], [
            'Authorization' => "Bearer $token"
        ]);

        $response->assertStatus(200);
    }

    public function test_manager_cannot_delete_project()
    {
        $token = $this->manager->createToken('test')->plainTextToken;
        $project = Project::where('tenant_id', $this->tenant->id)->first();

        $response = $this->deleteJson("/api/projects/{$project->id}?tenant=acme", [], [
            'Authorization' => "Bearer $token"
        ]);

        $response->assertStatus(403);
    }

    public function test_user_can_view_projects()
    {
        $token = $this->user->createToken('test')->plainTextToken;

        $response = $this->getJson('/api/projects?tenant=acme', [
            'Authorization' => "Bearer $token"
        ]);

        $response->assertStatus(200);
    }

    public function test_user_cannot_create_project()
    {
        $token = $this->user->createToken('test')->plainTextToken;

        $response = $this->postJson('/api/projects?tenant=acme', [
            'name' => 'User Project',
            'description' => 'Should fail',
        ], [
            'Authorization' => "Bearer $token"
        ]);

        $response->assertStatus(403);
    }

    public function test_user_cannot_update_project()
    {
        $token = $this->user->createToken('test')->plainTextToken;
        $project = Project::where('tenant_id', $this->tenant->id)->first();

        $response = $this->putJson("/api/projects/{$project->id}?tenant=acme", [
            'name' => 'Updated by User',
        ], [
            'Authorization' => "Bearer $token"
        ]);

        $response->assertStatus(403);
    }

    public function test_user_cannot_delete_project()
    {
        $token = $this->user->createToken('test')->plainTextToken;
        $project = Project::where('tenant_id', $this->tenant->id)->first();

        $response = $this->deleteJson("/api/projects/{$project->id}?tenant=acme", [], [
            'Authorization' => "Bearer $token"
        ]);

        $response->assertStatus(403);
    }
}
