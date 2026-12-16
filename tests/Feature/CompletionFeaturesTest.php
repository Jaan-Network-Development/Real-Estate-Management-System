<?php

namespace Tests\Feature;

use App\Models\Agency;
use App\Models\Booking;
use App\Models\Inquiry;
use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CompletionFeaturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_can_add_an_inquiry_only_for_their_own_agency_property(): void
    {
        $agent = User::factory()->create();
        $foreign = Property::factory()->create(['agency_id' => Agency::factory()]);
        $this->actingAs($agent);

        $this->post('/admin/inquiries', ['name' => 'Caller', 'contact' => '0771234567', 'property_id' => $foreign->id])
            ->assertSessionHasErrors('property_id');
        $this->post('/admin/inquiries', ['name' => 'Caller', 'contact' => '0771234567'])->assertSessionHasNoErrors();

        $this->assertSame(['new'], Inquiry::pluck('status')->all());
        $this->get('/admin/inquiries')->assertOk()->assertSee('Caller');
    }

    public function test_property_photos_are_stored_privately_and_removed_with_the_property(): void
    {
        Storage::fake('local');
        $agent = User::factory()->create();
        $property = Property::factory()->create();
        $outsider = User::factory()->create(['agency_id' => Agency::factory()]);
        $this->actingAs($agent);

        $this->post("/admin/properties/{$property->id}/photos", ['photos' => [UploadedFile::fake()->image('front.png', 3000, 1500)]])
            ->assertSessionHasNoErrors();

        $image = $property->images()->sole();
        $url = "/admin/properties/{$property->id}/photos/{$image->id}";
        $this->assertSame([1600, 800], array_slice(getimagesizefromstring(Storage::disk('local')->get($image->path)), 0, 2));
        $this->get($url)->assertOk();
        $this->get("/admin/properties/{$property->id}")->assertOk()->assertSee($url);
        $this->get('/admin/properties')->assertOk()->assertViewHas('view', 'grid')->assertSee($url);
        $this->get('/admin/properties?view=table')->assertOk()->assertViewHas('view', 'table');

        $other = Property::factory()->create();
        $this->get("/admin/properties/{$other->id}/photos/{$image->id}")->assertNotFound();
        $this->actingAs($outsider)->get($url)->assertNotFound();

        $this->actingAs($agent)->delete("/admin/properties/{$property->id}");
        Storage::disk('local')->assertMissing($image->path);
    }

    public function test_users_can_end_their_other_sessions_with_their_password(): void
    {
        $user = User::factory()->create();
        $colleague = User::factory()->create();

        foreach (['mine' => $user, 'theirs' => $colleague] as $id => $owner) {
            DB::table('sessions')->insert(['id' => $id, 'user_id' => $owner->id, 'ip_address' => '10.0.0.1', 'user_agent' => 'Old phone', 'payload' => '', 'last_activity' => time()]);
        }

        $this->actingAs($user)->get('/profile')->assertOk()->assertSee('Old phone');
        $this->delete('/profile/sessions', ['password' => 'wrong'])->assertSessionHasErrorsIn('sessions', 'password');
        $this->assertDatabaseHas('sessions', ['id' => 'mine']);

        $this->delete('/profile/sessions', ['password' => 'password'])->assertSessionHasNoErrors();
        $this->assertDatabaseMissing('sessions', ['id' => 'mine']);
        $this->assertDatabaseHas('sessions', ['id' => 'theirs']);
    }

    public function test_dashboard_booking_count_ignores_cancelled_and_future_months(): void
    {
        $this->travelTo(now()->startOfMonth()->addDays(10));
        $agent = User::factory()->create();
        Booking::factory()->create(['status' => 'confirmed', 'scheduled_at' => now()]);
        Booking::factory()->create(['status' => 'cancelled', 'scheduled_at' => now()]);
        Booking::factory()->create(['status' => 'confirmed', 'scheduled_at' => now()->addMonthsNoOverflow(2)]);

        $this->actingAs($agent)->get('/admin/dashboard')->assertOk()->assertViewHas('bookingsThisMonth', 1);
    }
}
