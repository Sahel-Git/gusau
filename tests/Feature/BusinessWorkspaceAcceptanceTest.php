<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Store;
use App\Models\Capability;
use App\Constants\CapabilityName;
use App\Services\CapabilityService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BusinessWorkspaceAcceptanceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Setup default Capability for tests
        Capability::create([
            'name' => 'business',
            'version' => 'v1',
            'label' => 'Business Workspace',
            'description' => 'Business Workspace access',
            'is_active' => true,
        ]);
    }

    /** @test */
    public function guests_are_redirected_to_login_on_business_routes()
    {
        $response = $this->get('/business');
        $response->assertRedirect('/login');
    }

    /** @test */
    public function regular_marketplace_members_cannot_access_business_routes()
    {
        $user = User::factory()->create(['role' => 'user']);
        $this->actingAs($user);

        $response = $this->get('/business');
        $response->assertStatus(403);
    }

    /** @test */
    public function activated_business_members_without_stores_can_access_business_routes_and_see_empty_states()
    {
        $user = User::factory()->create(['role' => 'user']);
        app(CapabilityService::class)->grant($user, 'business');
        $this->actingAs($user);

        // Access Dashboard
        $response = $this->get('/business');
        $response->assertStatus(200);
        $response->assertSee('Overview');

        // Access Products - expects educational empty state
        $response = $this->get('/business/products');
        $response->assertStatus(200);
        $response->assertSee('No Store Yet');

        // Access Wallet - expects educational empty state
        $response = $this->get('/business/wallet');
        $response->assertStatus(200);
        $response->assertSee('Wallet Locked');
    }

    /** @test */
    public function unverified_businesses_with_stores_see_pending_verification_status()
    {
        $user = User::factory()->create(['role' => 'user']);
        app(CapabilityService::class)->grant($user, 'business');
        
        Store::create([
            'user_id' => $user->id,
            'name' => 'Unverified Test Store',
            'slug' => 'unverified-test-store',
            'status' => 'pending',
        ]);

        $this->actingAs($user);

        // Verification Page
        $response = $this->get('/business/verification');
        $response->assertStatus(200);
        $response->assertSee('pending');
    }

    /** @test */
    public function verified_businesses_have_full_dashboard_access()
    {
        $user = User::factory()->create(['role' => 'user']);
        app(CapabilityService::class)->grant($user, 'business');
        
        Store::create([
            'user_id' => $user->id,
            'name' => 'Verified Test Store',
            'slug' => 'verified-test-store',
            'status' => 'active',
        ]);

        $this->actingAs($user);

        // Products Page - verified store should not show empty state
        $response = $this->get('/business/products');
        $response->assertStatus(200);
        $response->assertDontSee('No Store Yet');

        // Verification Page
        $response = $this->get('/business/verification');
        $response->assertStatus(200);
        $response->assertSee('Verification Complete');
    }
}
