<?php

namespace Tests\Feature;

use App\Models\Agency;
use App\Models\Booking;
use App\Models\CallLog;
use App\Models\Customer;
use App\Models\Leave;
use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ClientManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_agents_manage_only_their_own_leave_and_profile(): void
    {
        $agent = User::factory()->create();
        $colleague = User::factory()->create();
        $this->actingAs($agent);
        $dates = ['type' => 'sick', 'starts_on' => now()->addDay()->toDateString(), 'ends_on' => now()->addDays(2)->toDateString()];

        $this->get("/admin/staff/{$agent->id}")->assertOk();
        $this->get("/admin/staff/{$colleague->id}")->assertForbidden();
        $this->post("/admin/staff/{$colleague->id}/leaves", $dates)->assertForbidden();
        $this->post("/admin/staff/{$agent->id}/leaves", $dates)->assertSessionHasNoErrors();
        $this->post("/admin/staff/{$agent->id}/leaves", $dates)->assertSessionHasErrors('starts_on');
        $this->assertSame(1, Leave::count());
    }

    public function test_colleagues_see_who_is_away_but_not_that_it_is_sick_leave(): void
    {
        $agent = User::factory()->create();
        $away = User::factory()->create(['name' => 'Away Person']);
        Leave::forceCreate(['agency_id' => $away->agency_id, 'user_id' => $away->id, 'type' => 'sick', 'starts_on' => today(), 'ends_on' => today()]);

        $this->actingAs($agent)->get('/admin/calendar')->assertOk()
            ->assertSee('Away Person — on leave')->assertDontSee('sick leave');
    }

    public function test_photos_are_reencoded_stored_privately_and_hidden_from_other_agencies(): void
    {
        Storage::fake('local');
        $agent = User::factory()->create();
        $outsider = User::factory()->create(['agency_id' => Agency::factory()]);

        $this->actingAs($agent)->post("/admin/staff/{$agent->id}/photo", ['photo' => UploadedFile::fake()->image('me.png', 600, 300)])
            ->assertSessionHasNoErrors();

        $path = $agent->fresh()->photo_path;
        $this->assertStringEndsWith('.jpg', $path);
        $this->assertSame([400, 400], array_slice(getimagesizefromstring(Storage::disk('local')->get($path)), 0, 2));
        $this->get("/admin/staff/{$agent->id}/photo")->assertOk();

        $this->actingAs($outsider)->get("/admin/staff/{$agent->id}/photo")->assertNotFound();

        $this->actingAs($agent)->post("/admin/staff/{$agent->id}/photo", ['photo' => UploadedFile::fake()->create('x.php', 10)])
            ->assertSessionHasErrors('photo');
    }

    public function test_owner_details_are_hidden_from_unassigned_agents_who_also_cannot_take_them_over(): void
    {
        $assigned = User::factory()->create();
        $other = User::factory()->create();
        $property = Property::factory()->create(['agent_id' => $assigned->id, 'owner_name' => 'Secret Owner']);

        $this->actingAs($other)->get("/admin/properties/{$property->id}")->assertOk()->assertDontSee('Secret Owner');
        $this->put("/admin/properties/{$property->id}", [
            'title' => 'Edited', 'type' => $property->type, 'size_value' => 10, 'size_unit' => 'sqft', 'price' => 1,
            'status' => 'available', 'listed_date' => today()->toDateString(), 'agent_id' => $other->id, 'owner_name' => 'Hijack',
        ])->assertSessionHasNoErrors();

        $this->assertSame([$assigned->id, 'Secret Owner'], [$property->fresh()->agent_id, $property->fresh()->owner_name]);
        $this->actingAs($assigned)->get("/admin/properties/{$property->id}")->assertSee('Secret Owner');
    }

    public function test_requirements_calls_and_appointment_screens_work(): void
    {
        $agent = User::factory()->create();
        $customer = Customer::factory()->create();
        $property = Property::factory()->create(['map_url' => 'https://maps.google.com/?q=6.9,79.8']);
        $booking = Booking::factory()->create(['customer_id' => $customer->id, 'property_id' => $property->id, 'agent_id' => $agent->id]);
        $this->actingAs($agent);

        $this->put("/admin/customers/{$customer->id}/requirements", ['listing_type' => 'sale', 'budget' => 180000000, 'features' => ['pool']])
            ->assertSessionHasNoErrors();
        $this->post("/admin/customers/{$customer->id}/calls", ['outcome' => 'positive'])->assertSessionHasNoErrors();
        $this->get("/admin/customers/{$customer->id}/edit")->assertOk();
        $this->get("/admin/bookings/{$booking->id}/edit")->assertOk()->assertSee('Open shared location');
        $this->get("/admin/properties/{$property->id}/edit")->assertOk();

        $this->assertSame(['pool'], $customer->fresh()->requirements['features']);
        $this->assertSame(1, CallLog::count());
    }

    public function test_month_end_report_confines_agents_to_their_own_figures(): void
    {
        $agent = User::factory()->create();
        $colleague = User::factory()->create(['name' => 'Colleague Name']);

        $this->actingAs($agent)->get("/admin/reports/month-end?user={$colleague->id}")
            ->assertOk()->assertDontSee('Colleague Name');
        $this->post('/admin/reports/month-end', ['month' => now()->format('Y-m'), 'user' => $colleague->id, 'comment' => 'Mine'])
            ->assertSessionHasNoErrors();
        $this->assertDatabaseHas('report_comments', ['user_id' => $agent->id]);

        $this->actingAsVerified(User::factory()->admin()->withMfa()->create())->get('/admin/reports/month-end')->assertOk();
        $this->get('/admin/reports')->assertOk();
    }
}
