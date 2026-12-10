<?php

namespace Tests\Feature;

use App\Models\Agency;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\Location;
use App\Models\Property;
use App\Models\RolePermission;
use App\Models\User;
use App\Support\Totp;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class MobileApiTest extends TestCase
{
    use RefreshDatabase;

    private Agency $agency;

    private User $agent;

    protected function setUp(): void
    {
        parent::setUp();

        $this->agency = Agency::factory()->create();
        $this->agent = User::factory()->create([
            'agency_id' => $this->agency->id,
            'role' => 'agent',
            'email' => 'agent@example.com',
            'password' => 'correct-horse-battery',
        ]);
    }

    public function test_agent_can_sign_in_and_use_the_token(): void
    {
        $token = $this->postJson('/api/v1/auth/login', [
            'email' => 'agent@example.com',
            'password' => 'correct-horse-battery',
        ])->assertOk()->assertJsonPath('user.role', 'agent')->json('token');

        $this->withToken($token)->getJson('/api/v1/me')->assertOk()->assertJsonPath('data.email', 'agent@example.com');
    }

    public function test_wrong_password_is_rejected(): void
    {
        $this->postJson('/api/v1/auth/login', ['email' => 'agent@example.com', 'password' => 'nope'])
            ->assertUnprocessable();
    }

    public function test_requests_without_a_token_are_unauthorised(): void
    {
        $this->getJson('/api/v1/properties')->assertUnauthorized();
    }

    public function test_user_with_mfa_must_supply_a_valid_code(): void
    {
        $admin = User::factory()->admin()->withMfa()->create([
            'agency_id' => $this->agency->id,
            'email' => 'boss@example.com',
            'password' => 'correct-horse-battery',
        ]);

        $credentials = ['email' => 'boss@example.com', 'password' => 'correct-horse-battery'];

        $this->postJson('/api/v1/auth/login', $credentials)->assertStatus(428)->assertJsonPath('mfa_required', true);
        $this->postJson('/api/v1/auth/login', [...$credentials, 'code' => '000000'])->assertUnprocessable();

        $code = Totp::code($admin->mfa_secret, Totp::step());
        $this->postJson('/api/v1/auth/login', [...$credentials, 'code' => $code])->assertOk()->assertJsonStructure(['token']);
    }

    public function test_admin_without_mfa_set_up_cannot_sign_in(): void
    {
        User::factory()->admin()->create([
            'agency_id' => $this->agency->id,
            'email' => 'boss@example.com',
            'password' => 'correct-horse-battery',
        ]);

        $this->postJson('/api/v1/auth/login', ['email' => 'boss@example.com', 'password' => 'correct-horse-battery'])
            ->assertForbidden();
    }

    public function test_properties_are_listed_filtered_and_confined_to_the_agency(): void
    {
        $other = Agency::factory()->create();
        Property::factory()->create(['agency_id' => $other->id, 'title' => 'Foreign Villa', 'location_id' => Location::factory()->state(['agency_id' => $other->id])]);
        $own = Property::factory()->create(['agency_id' => $this->agency->id, 'title' => 'Own House', 'status' => 'available', 'location_id' => Location::factory()->state(['agency_id' => $this->agency->id])]);

        Sanctum::actingAs($this->agent);

        $this->getJson('/api/v1/properties?status=available')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.title', 'Own House');

        $this->getJson("/api/v1/properties/{$own->id}")->assertOk();
        $this->getJson('/api/v1/properties/'.Property::withoutGlobalScopes()->where('title', 'Foreign Villa')->value('id'))->assertNotFound();
    }

    public function test_owner_details_are_hidden_from_unassigned_agents(): void
    {
        $property = Property::factory()->create([
            'agency_id' => $this->agency->id,
            'owner_name' => 'Secret Owner',
            'location_id' => Location::factory()->state(['agency_id' => $this->agency->id]),
        ]);

        Sanctum::actingAs($this->agent);

        $this->getJson("/api/v1/properties/{$property->id}")->assertOk()->assertJsonMissingPath('data.owner')
            ->assertDontSee('Secret Owner');
    }

    public function test_booking_can_be_created_and_confirmed(): void
    {
        $property = Property::factory()->create(['agency_id' => $this->agency->id, 'location_id' => Location::factory()->state(['agency_id' => $this->agency->id])]);
        Sanctum::actingAs($this->agent);

        $id = $this->postJson('/api/v1/bookings', [
            'new_customer_name' => 'Nimal Perera',
            'new_customer_phone' => '0771234567',
            'property_id' => $property->id,
            'agent_id' => $this->agent->id,
            'scheduled_at' => now()->addDay()->toDateTimeString(),
            'channel' => 'app',
            'status' => 'pending',
        ])->assertCreated()->assertJsonPath('data.customer.name', 'Nimal Perera')->json('data.id');

        $this->postJson("/api/v1/bookings/{$id}/confirm")->assertOk()->assertJsonPath('data.status', 'confirmed');

        $this->getJson('/api/v1/calendar?from='.now()->toDateString().'&to='.now()->addDays(3)->toDateString())
            ->assertOk()->assertJsonCount(1, 'data.bookings');
    }

    public function test_another_agencys_ids_are_rejected_when_booking(): void
    {
        $other = Agency::factory()->create();
        $foreign = Property::factory()->create(['agency_id' => $other->id, 'location_id' => Location::factory()->state(['agency_id' => $other->id])]);
        $customer = Customer::factory()->create(['agency_id' => $this->agency->id]);

        Sanctum::actingAs($this->agent);

        $this->postJson('/api/v1/bookings', [
            'customer_id' => $customer->id,
            'property_id' => $foreign->id,
            'scheduled_at' => now()->addDay()->toDateTimeString(),
            'channel' => 'app',
            'status' => 'pending',
        ])->assertUnprocessable()->assertJsonValidationErrors('property_id');

        $this->assertSame(0, Booking::withoutGlobalScopes()->count());
    }

    public function test_permission_denied_returns_forbidden(): void
    {
        RolePermission::factory()->create([
            'agency_id' => $this->agency->id, 'role' => 'agent', 'permission_key' => 'customers.manage', 'allowed' => false,
        ]);

        Sanctum::actingAs($this->agent);

        $this->getJson('/api/v1/customers')->assertForbidden();
    }

    public function test_suspended_agency_cannot_use_the_api(): void
    {
        $this->agency->update(['status' => 'suspended']);
        Sanctum::actingAs($this->agent);

        $this->getJson('/api/v1/properties')->assertForbidden();
    }

    public function test_expired_subscription_is_read_only(): void
    {
        $this->agency->update(['subscription_ends_at' => now()->subDay()]);
        Sanctum::actingAs($this->agent);

        $this->getJson('/api/v1/customers')->assertOk();
        $this->postJson('/api/v1/customers', ['name' => 'A', 'phone' => '1'])->assertForbidden();
    }

    public function test_facebook_draft_contains_property_details(): void
    {
        $property = Property::factory()->create([
            'agency_id' => $this->agency->id,
            'title' => 'Lake View Villa',
            'agent_id' => $this->agent->id,
            'location_id' => Location::factory()->state(['agency_id' => $this->agency->id]),
        ]);

        Sanctum::actingAs($this->agent);

        $this->getJson("/api/v1/facebook/draft/{$property->id}")->assertOk()->assertJsonPath('data.caption', fn (string $caption) => str_contains($caption, 'Lake View Villa'));
    }

    public function test_logout_revokes_the_token(): void
    {
        $token = $this->postJson('/api/v1/auth/login', ['email' => 'agent@example.com', 'password' => 'correct-horse-battery'])->json('token');

        $this->withToken($token)->postJson('/api/v1/auth/logout')->assertOk();

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }
}
