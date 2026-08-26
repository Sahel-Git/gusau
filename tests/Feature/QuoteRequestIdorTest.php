<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\QuoteRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuoteRequestIdorTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function user_cannot_access_another_users_quote_request()
    {
        // Create User A
        $userA = User::factory()->create();
        
        // Create User B
        $userB = User::factory()->create();
        
        // Create a QuoteRequest owned by User A
        $quoteRequest = QuoteRequest::create([
            'user_id' => $userA->id,
            'title' => 'Solar Installation for User A',
            'description' => 'Need a 5kW system.',
            'budget' => '1000000',
            'location' => 'Lagos',
            'status' => 'pending',
        ]);
        
        // Authenticate as User B
        $this->actingAs($userB);
        
        // Request GET /user/quotes/{quoteRequestId}
        $response = $this->get('/user/quotes/' . $quoteRequest->id);
        
        // Assert HTTP 403 (Forbidden) - confirming User B cannot access User A's quote data
        $response->assertStatus(403);
    }
}
