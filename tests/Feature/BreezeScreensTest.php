<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BreezeScreensTest extends TestCase
{
    use RefreshDatabase;

    public function test_status_chips_count_every_status_while_the_list_is_filtered(): void
    {
        $agent = User::factory()->create(['role' => 'agent']);
        $this->actingAs($agent);
        Property::factory()->count(2)->create(['status' => 'available']);
        Property::factory()->create(['status' => 'sold']);

        $response = $this->get(route('admin.properties.index', ['status' => 'sold']));

        $response->assertOk()->assertSee('All 3')->assertSee('Available 2')->assertSee('Sold 1');
        $this->assertSame(1, $response->viewData('properties')->total());
    }

    public function test_properties_can_be_sorted_by_price(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'agent']));
        $expensive = Property::factory()->create(['price' => 900]);
        $cheap = Property::factory()->create(['price' => 100]);

        $response = $this->get(route('admin.properties.index', ['sort' => 'price_low']));

        $this->assertSame([$cheap->id, $expensive->id], $response->viewData('properties')->pluck('id')->all());
    }

    public function test_dashboard_shows_progress_against_the_annual_target(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'agent']));
        Property::factory()->create(['status' => 'sold', 'sold_at' => now(), 'price' => 25_000_000]);

        $this->get(route('admin.dashboard'))->assertOk()->assertDontSee('Annual target');

        Setting::set('annual_sales_target', '100000000');

        $this->get(route('admin.dashboard'))->assertOk()->assertSee('Annual target')->assertSee('25% achieved');
    }
}
