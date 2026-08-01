<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Store;
use Livewire\Livewire;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BusinessProfileUXTest extends TestCase
{
    use RefreshDatabase;

    public function test_cascading_state_resets_lga_and_whatsapp_syncs_properly()
    {
        $user = User::factory()->create();
        $store = Store::create([
            'user_id' => $user->id,
            'name' => 'Energy Solar Shop',
            'contact' => '08031234567',
            'state' => 'Zamfara',
            'lga' => 'Gusau',
            'status' => 'pending',
        ]);

        $this->actingAs($user);

        // Test Livewire component state cascading and sync toggling
        Livewire::test('business.store')
            ->assertSet('state', 'Zamfara')
            ->assertSet('lga', 'Gusau')
            
            // Toggle WhatsApp sync on
            ->set('use_primary_for_whatsapp', true)
            ->assertSet('whatsapp_number', '08031234567')

            // Change State to Sokoto - should clear LGA and coverage
            ->set('state', 'Sokoto')
            ->assertSet('lga', '')
            ->assertSet('service_coverage', [])

            // Select Sokoto LGA Wamakko - should set LGA and preselect coverage
            ->set('lga', 'Wamakko')
            ->assertSet('lga', 'Wamakko')
            ->assertSet('service_coverage', ['Wamakko']);

        $store->refresh();
        $this->assertEquals('Sokoto', $store->state);
        $this->assertEquals('Wamakko', $store->lga);
        $this->assertEquals(['Wamakko'], $store->service_coverage);
    }
}
