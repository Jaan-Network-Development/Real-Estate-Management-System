<?php

namespace Tests\Feature;

use App\Models\Agency;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\Location;
use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TenantIsolationTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private Agency $other;

    private Property $foreignProperty;

    private Customer $foreignCustomer;

    private User $foreignUser;

    protected function setUp(): void
    {
        parent::setUp();

        $own = Agency::factory()->create();
        $this->other = Agency::factory()->create();
        $this->admin = User::factory()->admin()->withMfa()->create(['agency_id' => $own->id]);
        $this->foreignUser = User::factory()->create(['agency_id' => $this->other->id]);
        $this->foreignProperty = Property::factory()->create([
            'agency_id' => $this->other->id,
            'title' => 'Foreign Villa',
            'location_id' => Location::factory()->state(['agency_id' => $this->other->id]),
            'agent_id' => $this->foreignUser->id,
        ]);
        $this->foreignCustomer = Customer::factory()->create(['agency_id' => $this->other->id, 'name' => 'Foreign Client']);
    }

    public function test_listings_never_include_another_agencys_records(): void
    {
        $this->actingAsVerified($this->admin);

        $this->get('/admin/properties')->assertOk()->assertDontSee('Foreign Villa');
        $this->get('/admin/customers')->assertOk()->assertDontSee('Foreign Client');
        $this->get('/admin/users')->assertOk()->assertDontSee($this->foreignUser->email);
    }

    public function test_another_agencys_records_cannot_be_opened_changed_or_deleted(): void
    {
        $this->actingAsVerified($this->admin);

        $this->get("/admin/properties/{$this->foreignProperty->id}")->assertNotFound();
        $this->delete("/admin/properties/{$this->foreignProperty->id}")->assertNotFound();
        $this->get("/admin/customers/{$this->foreignCustomer->id}/edit")->assertNotFound();
        $this->get("/admin/users/{$this->foreignUser->id}/edit")->assertNotFound();
        $this->delete("/admin/users/{$this->foreignUser->id}")->assertNotFound();

        $this->assertDatabaseHas('properties', ['id' => $this->foreignProperty->id]);
        $this->assertDatabaseHas('users', ['id' => $this->foreignUser->id]);
    }

    public function test_another_agencys_ids_are_rejected_as_form_input(): void
    {
        $this->actingAsVerified($this->admin)->post('/admin/bookings', [
            'customer_id' => $this->foreignCustomer->id,
            'property_id' => $this->foreignProperty->id,
            'agent_id' => $this->foreignUser->id,
            'scheduled_at' => now()->addDay()->toDateTimeString(),
            'channel' => 'phone',
            'status' => 'pending',
        ])->assertSessionHasErrors(['customer_id', 'property_id', 'agent_id']);

        $this->assertSame(0, Booking::query()->withoutGlobalScopes()->count());
    }

    public function test_new_records_are_always_stamped_with_the_users_agency(): void
    {
        $this->actingAsVerified($this->admin)->post('/admin/customers', [
            'name' => 'Mine', 'phone' => '0771234567', 'agency_id' => $this->other->id,
        ])->assertRedirect();

        $this->assertDatabaseHas('customers', ['name' => 'Mine', 'agency_id' => $this->admin->agency_id]);
    }
}
