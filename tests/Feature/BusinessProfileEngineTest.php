<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Store;
use App\Services\BusinessProfileService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BusinessProfileEngineTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_completion_calculates_correct_score_and_saves_on_model()
    {
        $user = User::factory()->create();
        
        $store = Store::create([
            'user_id' => $user->id,
            'name' => 'Solar Installation Masters',
            'contact' => '08031234567',
            'state' => 'Zamfara',
            'lga' => 'Gusau',
            'status' => 'pending',
        ]);

        // Verify that the model event hook automatically calculated and saved profile_completion
        $store->refresh();
        $this->assertGreaterThan(0, $store->profile_completion);

        // Core Identity: name present (5%) -> 5%
        // Contact: contact present (10%) -> 10%
        // Location: state present (10%), lga present (5%) -> 15%
        // Total expected: 30%
        $this->assertEquals(30, $store->profile_completion);

        // Now update fields to reach a higher completion score
        $store->update([
            'logo_path' => 'store-logos/logo.png', // +10%
            'preferred_contact_method' => 'whatsapp', // +5%
            'whatsapp_number' => '08031234567', // +5% (at least one whatsapp/email/secondary option)
            'about_business' => 'Providing solar solutions for a cleaner future.', // +5%
            'experience_years' => 5, // +5%
            'service_radius' => 'Within Gusau', // +5%
            'operating_hours' => ['Mon', 'Tue', 'Wed', 'Thu', 'Fri'], // +5%
            'operating_flags' => ['home_service' => true], // +5%
            'service_coverage' => ['Gusau', 'Talata Mafara'], // +10%
        ]);

        $store->refresh();
        // Previous 30% + 55% = 85%
        $this->assertEquals(85, $store->profile_completion);
    }
}
