<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Capability;
use App\Services\CapabilityService;
use App\Services\WorkspaceRegistry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WorkspaceSwitcherTest extends TestCase
{
    use RefreshDatabase;

    protected WorkspaceRegistry $registry;

    protected function setUp(): void
    {
        parent::setUp();
        $this->registry = app(WorkspaceRegistry::class);

        // Register business workspace capability
        Capability::create([
            'name' => 'business',
            'version' => 'v1',
            'label' => 'Business Workspace',
            'description' => 'Business Workspace access',
            'is_active' => true,
        ]);
    }

    /** @test */
    public function marketplace_workspace_is_always_visible_to_everyone()
    {
        $user = User::factory()->create(['role' => 'user']);
        
        $workspaces = $this->registry->getAvailableWorkspacesForUser($user);
        
        $ids = collect($workspaces)->pluck('id')->toArray();
        $this->assertContains('marketplace', $ids);
    }

    /** @test */
    public function business_workspace_is_visible_only_to_users_with_business_capability_or_vendor_role()
    {
        // 1. Standard user with no capability
        $user = User::factory()->create(['role' => 'user']);
        $workspaces = $this->registry->getAvailableWorkspacesForUser($user);
        $ids = collect($workspaces)->pluck('id')->toArray();
        $this->assertNotContains('business', $ids);

        // 2. User with business capability
        app(CapabilityService::class)->grant($user, 'business');
        $workspaces = $this->registry->getAvailableWorkspacesForUser($user);
        $ids = collect($workspaces)->pluck('id')->toArray();
        $this->assertContains('business', $ids);

        // 3. User with vendor role (implicit business workspace access)
        $vendor = User::factory()->create(['role' => 'vendor']);
        $workspaces = $this->registry->getAvailableWorkspacesForUser($vendor);
        $ids = collect($workspaces)->pluck('id')->toArray();
        $this->assertContains('business', $ids);
    }

    /** @test */
    public function admin_workspace_is_visible_only_to_administrators()
    {
        // 1. Regular user
        $user = User::factory()->create(['role' => 'user']);
        $workspaces = $this->registry->getAvailableWorkspacesForUser($user);
        $ids = collect($workspaces)->pluck('id')->toArray();
        $this->assertNotContains('admin', $ids);

        // 2. Business user
        app(CapabilityService::class)->grant($user, 'business');
        $workspaces = $this->registry->getAvailableWorkspacesForUser($user);
        $ids = collect($workspaces)->pluck('id')->toArray();
        $this->assertNotContains('admin', $ids);

        // 3. Admin user
        $admin = User::factory()->create(['role' => 'admin']);
        $workspaces = $this->registry->getAvailableWorkspacesForUser($admin);
        $ids = collect($workspaces)->pluck('id')->toArray();
        $this->assertContains('admin', $ids);
    }
}
