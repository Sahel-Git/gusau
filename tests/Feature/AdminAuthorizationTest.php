<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Store;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function unauthenticated_user_is_redirected_to_login_from_admin_verifications()
    {
        $response = $this->get('/admin/verifications');
        
        // Assert the request is blocked according to the application's existing authentication contract (login redirect)
        $response->assertRedirect('/login');
    }

    /** @test */
    public function authenticated_regular_user_is_forbidden_from_admin_verifications()
    {
        $user = User::factory()->create(['role' => 'user']);
        
        $response = $this->actingAs($user)->get('/admin/verifications');
        
        // Assert HTTP 403
        $response->assertStatus(403);
    }

    /** @test */
    public function authenticated_regular_user_is_forbidden_from_admin_store_details()
    {
        $user = User::factory()->create(['role' => 'user']);
        $storeOwner = User::factory()->create(['role' => 'user']);
        
        // Use a valid existing store fixture so a 404 does not falsely satisfy the authorization requirement
        $store = Store::create([
            'user_id' => $storeOwner->id,
            'name' => 'Valid Test Store',
            'slug' => 'valid-test-store',
            'status' => 'pending',
        ]);
        
        $response = $this->actingAs($user)->get('/admin/stores/' . $store->id);
        
        // Assert HTTP 403 (not 404)
        $response->assertStatus(403);
    }
}
