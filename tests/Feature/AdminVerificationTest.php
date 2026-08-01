<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Store;
use App\Models\Capability;
use App\Services\CapabilityService;
use Livewire\Livewire;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminVerificationTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected Store $store;

    protected function setUp(): void
    {
        parent::setUp();

        Capability::create([
            'name'        => 'business',
            'version'     => 'v1',
            'label'       => 'Business Workspace',
            'description' => 'Business Workspace access',
            'is_active'   => true,
        ]);

        $this->admin = User::factory()->create(['role' => 'admin']);

        $vendor = User::factory()->create(['role' => 'user']);
        app(CapabilityService::class)->grant($vendor, 'business');

        $this->store = Store::create([
            'user_id'                     => $vendor->id,
            'name'                        => 'Solar Solution Gusau',
            'slug'                        => 'solar-solution-gusau',
            'status'                      => 'pending',
            'contact'                     => '08031234567',
            'business_reg_status'         => 'pending',
            'location_status'             => 'pending',
            'location_verification_method' => 'utility_bill',
        ]);

        $this->store->profile_completion = 100;
        $this->store->saveQuietly();
    }

    /** @test */
    public function test_admin_can_access_verifications_index()
    {
        $this->actingAs($this->admin);

        $response = $this->get('/admin/verifications');
        $response->assertStatus(200);
        $response->assertSee('Solar Solution Gusau');
    }

    /** @test */
    public function test_admin_can_access_store_admin_workspace()
    {
        $this->actingAs($this->admin);

        $response = $this->get('/admin/stores/' . $this->store->id);
        $response->assertStatus(200);
    }

    /** @test */
    public function test_admin_can_approve_business_registration()
    {
        $this->actingAs($this->admin);

        // Confirm action first (confirmation guard)
        Livewire::test('admin.stores.show', ['store' => $this->store])
            ->call('confirmAction', 'approve_registration')
            ->call('approveRegistration');

        $this->store->refresh();
        $this->assertEquals('verified', $this->store->business_reg_status);

        // History should be recorded in admin_notes JSON
        $notes = json_decode($this->store->admin_notes, true);
        $this->assertNotEmpty($notes['history']);
        $this->assertStringContainsString('Approved', $notes['history'][0]['event']);
    }

    /** @test */
    public function test_admin_can_reject_business_registration_with_reason()
    {
        $this->actingAs($this->admin);

        Livewire::test('admin.stores.show', ['store' => $this->store])
            ->call('confirmAction', 'reject_registration')
            ->set('rejectionReason', 'CAC certificate is blurry and unreadable.')
            ->call('rejectRegistration');

        $this->store->refresh();
        $this->assertEquals('rejected', $this->store->business_reg_status);
        $this->assertEquals('CAC certificate is blurry and unreadable.', $this->store->business_reg_rejection_reason);
    }

    /** @test */
    public function test_admin_can_request_more_information_on_location()
    {
        $this->actingAs($this->admin);

        Livewire::test('admin.stores.show', ['store' => $this->store])
            ->call('confirmAction', 'info_location')
            ->set('moreInfoMessage', 'Please provide utility statement matching your shop address.')
            ->call('requestMoreInfoLocation');

        $this->store->refresh();
        $this->assertEquals('more_info', $this->store->location_status);
    }

    /** @test */
    public function test_vendor_redirect_goes_to_stores()
    {
        $this->actingAs($this->admin);

        // /admin/vendors should redirect to /admin/stores
        $response = $this->get('/admin/vendors');
        $response->assertRedirect('/admin/stores');
    }

    /** @test */
    public function test_verification_review_redirect_goes_to_store_show()
    {
        $this->actingAs($this->admin);

        // /admin/verifications/{store}/review should redirect to /admin/stores/{store}
        $response = $this->get("/admin/verifications/{$this->store->id}/review");
        $response->assertRedirect('/admin/stores/' . $this->store->id);
    }
}
