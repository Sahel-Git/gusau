<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Store;
use App\Models\Capability;
use App\Services\CapabilityService;
use Livewire\Livewire;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BusinessActivationSyncTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Capability::create([
            'name' => 'business',
            'version' => 'v1',
            'label' => 'Business Workspace',
            'description' => 'Business Workspace access',
            'is_active' => true,
        ]);
    }

    public function test_services_route_is_accessible_to_business_workspace_members()
    {
        $user = User::factory()->create();
        app(CapabilityService::class)->grant($user, 'business');
        $this->actingAs($user);

        // Check `/business/services` loads successfully
        $response = $this->get('/business/services');
        $response->assertStatus(200);
        $response->assertSee('Services Manager');
    }

    public function test_store_transitions_to_active_automatically_on_wizard_profile_completion()
    {
        $user = User::factory()->create();
        app(CapabilityService::class)->grant($user, 'business');
        $this->actingAs($user);

        // Complete the profile wizard steps by saving valid data
        Livewire::test('business.store')
            ->set('name', 'Gusau Solar Power')
            ->set('contact', '08031234567')
            ->set('preferred_contact_method', 'phone')
            ->set('email', 'info@gusausolar.com')
            ->set('state', 'Zamfara')
            ->set('lga', 'Gusau')
            ->set('street_address', '12 Gusau Road')
            ->set('trade_mode', 'both')
            ->set('service_radius', 'lga')
            ->set('operating_days', ['Mon', 'Tue', 'Wed'])
            ->set('about_business', 'We provide clean solar installations across Zamfara State.')
            ->set('mission', 'To power Northern Nigeria cleanly.')
            ->set('experience_years', 5)
            ->set('business_types', ['Retail Shop'])
            ->set('specializations', ['Solar Installation'])
            ->set('logo_path', 'store-logos/dummy.png')
            ->set('service_coverage', ['Gusau'])
            ->call('autoSave');

        $store = Store::where('user_id', $user->id)->first();
        $this->assertNotNull($store);
        $this->assertEquals(100, $store->profile_completion);
        $this->assertEquals('active', $store->status);
        $this->assertTrue($store->isActive());
    }
}
