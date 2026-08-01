<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Store;
use App\Models\Capability;
use App\Services\CapabilityService;
use App\Services\BusinessTrustService;
use Livewire\Livewire;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BusinessTrustEngineTest extends TestCase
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

    public function test_trust_service_calculates_correct_levels_and_percentages()
    {
        $user = User::factory()->create();
        $store = Store::create([
            'user_id' => $user->id,
            'name' => 'Solar Solutions Gusau',
            'slug' => 'solar-solutions-gusau',
            'status' => 'pending',
            'contact' => null,
        ]);

        $service = new BusinessTrustService();
        $state = $service->getTrustState($store);

        // Level 1 should be completed (store exists)
        $this->assertEquals('completed', $state['levels'][1]['status']);
        
        // Level 2 should not be completed (profile_completion < 100 and no contact)
        $this->assertEquals('ready', $state['levels'][2]['status']);
        $this->assertLessThan(50, $state['percentage']);

        // Now complete Level 2 by supplying all required fields
        $store->contact = '08031234567';
        $store->logo_path = 'store-logos/dummy.png';
        $store->specializations = ['Solar Installation'];
        $store->business_types = ['Retail Shop'];
        $store->preferred_contact_method = 'phone';
        $store->email = 'info@gusausolar.com';
        $store->state = 'Zamfara';
        $store->lga = 'Gusau';
        $store->street_address = '12 Gusau Road';
        $store->operating_hours = ['days' => ['Mon', 'Tue', 'Wed']];
        $store->service_radius = 'lga';
        $store->operating_flags = ['emergency_service' => true];
        $store->about_business = 'We provide solar solutions in Gusau.';
        $store->experience_years = 5;
        $store->service_coverage = ['Gusau'];
        $store->save();

        $state = $service->getTrustState($store);
        $this->assertEquals('completed', $state['levels'][2]['status']);
        $this->assertEquals(50, $state['percentage']);
        $this->assertEquals(2, $state['current_level']);
    }

    public function test_submitting_location_verification_updates_status_to_pending()
    {
        $user = User::factory()->create();
        app(CapabilityService::class)->grant($user, 'business');
        $this->actingAs($user);

        $store = Store::create([
            'user_id' => $user->id,
            'name' => 'Solar Solutions Gusau',
            'slug' => 'solar-solutions-gusau',
            'status' => 'pending',
            'profile_completion' => 100,
            'contact' => '08031234567',
        ]);

        Storage::fake('public');
        $file = UploadedFile::fake()->create('utility-bill.pdf', 1024);

        // Test utility bill location verification method
        Livewire::test('business.verification')
            ->set('locationMethod', 'utility_bill')
            ->set('utilityBillFile', $file)
            ->call('submitLocationVerification', 'utility_bill');

        $store->refresh();
        $this->assertEquals('pending', $store->location_status);
        $this->assertEquals('utility_bill', $store->location_verification_method);
        $this->assertNotNull($store->location_proof_path);
    }

    public function test_submitting_business_registration_updates_status_to_pending()
    {
        $user = User::factory()->create();
        app(CapabilityService::class)->grant($user, 'business');
        $this->actingAs($user);

        $store = Store::create([
            'user_id' => $user->id,
            'name' => 'Solar Solutions Gusau',
            'slug' => 'solar-solutions-gusau',
            'status' => 'pending',
            'profile_completion' => 100,
            'contact' => '08031234567',
        ]);

        Storage::fake('public');
        $file = UploadedFile::fake()->create('cac-cert.pdf', 1024);

        // Test CAC upload
        Livewire::test('business.verification')
            ->set('regType', 'cac')
            ->set('cacFile', $file)
            ->call('submitBusinessRegistration');

        $store->refresh();
        $this->assertEquals('pending', $store->business_reg_status);
        $this->assertNotNull($store->cac_document_path);
    }
}
