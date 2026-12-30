<?php

namespace Tests\Feature;

use App\Models\Agency;
use App\Models\Customer;
use App\Models\Inquiry;
use App\Models\Property;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RecommendationsPhaseATest extends TestCase
{
    use RefreshDatabase;

    public function test_inquiries_record_their_lead_source_and_follow_up(): void
    {
        $agent = User::factory()->create();
        $this->actingAs($agent);

        $this->post('/admin/inquiries', [
            'name' => 'Nimal', 'contact' => '0771112222', 'source' => 'whatsapp',
            'assigned_to' => $agent->id, 'follow_up_on' => now()->subDay()->toDateString(),
        ])->assertSessionHasNoErrors();

        $inquiry = Inquiry::sole();
        $this->assertSame('whatsapp', $inquiry->source);
        $this->assertTrue($inquiry->followUpIsDue());
        $this->get('/admin/inquiries?source=whatsapp')->assertOk()->assertSee('Nimal');
        $this->get('/admin/inquiries?source=tiktok')->assertOk()->assertDontSee('Nimal');
        $this->post('/admin/inquiries', ['name' => 'X', 'contact' => '1', 'source' => 'bogus'])->assertSessionHasErrors('source');
    }

    public function test_properties_use_the_full_status_workflow_and_keep_history(): void
    {
        $agent = User::factory()->create();
        $property = Property::factory()->create(['status' => 'available', 'agent_id' => $agent->id]);
        $this->actingAs($agent);

        $payload = fn (string $status) => [
            'title' => $property->title, 'type' => 'house', 'size_value' => 10, 'size_unit' => 'perches',
            'price' => 5000000, 'status' => $status, 'listed_date' => now()->toDateString(),
            'rental_price' => 75000, 'negotiable' => 1, 'address' => '12 Galle Road, Colombo',
        ];

        $this->put("/admin/properties/{$property->id}", $payload('negotiation'))->assertSessionHasNoErrors();
        $this->put("/admin/properties/{$property->id}", $payload('rented'))->assertSessionHasNoErrors();
        $this->put("/admin/properties/{$property->id}", $payload('nonsense'))->assertSessionHasErrors('status');

        $property->refresh();
        $this->assertSame('rented', $property->status);
        $this->assertTrue($property->negotiable);
        $this->assertNotNull($property->sold_at);
        $this->assertSame(['available', 'negotiation', 'rented'], $property->statusHistory()->reorder('id')->pluck('to_status')->all());
        $this->assertSame($agent->id, $property->statusHistory()->first()->user_id);
        $this->get("/admin/properties/{$property->id}")->assertOk()->assertSee('Status history')->assertSee('12 Galle Road');
        $this->get('/admin/properties?status=rented')->assertOk();
    }

    public function test_customers_track_source_status_and_notes(): void
    {
        $agent = User::factory()->create();
        $this->actingAs($agent);

        $this->post('/admin/customers', ['name' => 'Kamal', 'phone' => '0712223333', 'source' => 'facebook', 'preferred_contact' => 'whatsapp'])
            ->assertSessionHasNoErrors();
        $customer = Customer::sole();
        $this->assertSame('new', $customer->lead_status);
        $this->assertSame('facebook', $customer->source);

        $this->post("/admin/customers/{$customer->id}/notes", ['kind' => 'call', 'body' => 'Wants a 3BR in Colombo'])->assertSessionHasNoErrors();
        $this->get("/admin/customers/{$customer->id}/edit")->assertOk()->assertSee('Wants a 3BR in Colombo');
    }

    public function test_tasks_are_private_to_their_people_and_agency(): void
    {
        $agent = User::factory()->create();
        $colleague = User::factory()->create();
        $outsider = User::factory()->create(['agency_id' => Agency::factory()]);

        $this->actingAs($agent)->post('/admin/tasks', ['title' => 'Call the owner', 'due_on' => now()->subDay()->toDateString()])
            ->assertSessionHasNoErrors();
        $task = Task::sole();
        $this->assertSame($agent->id, $task->user_id);
        $this->assertTrue($task->isOverdue());
        $this->get('/admin/tasks')->assertOk()->assertSee('Call the owner');

        $this->actingAs($colleague)->get('/admin/tasks')->assertOk()->assertDontSee('Call the owner');
        $this->post("/admin/tasks/{$task->id}/complete")->assertNotFound();
        $this->actingAs($outsider)->post("/admin/tasks/{$task->id}/complete")->assertNotFound();

        $this->actingAs($agent)->post("/admin/tasks/{$task->id}/complete")->assertSessionHasNoErrors();
        $this->assertNotNull($task->fresh()->completed_at);
        $this->post('/admin/tasks', ['title' => 'x', 'due_on' => 'today', 'user_id' => $outsider->id])->assertSessionHasErrors('user_id');
    }

    public function test_dashboard_lists_what_needs_attention(): void
    {
        $agent = User::factory()->create();
        $this->actingAs($agent);
        Task::create(['title' => 'Send the deed', 'due_on' => today(), 'user_id' => $agent->id, 'created_by' => $agent->id]);

        $this->get('/admin/dashboard')->assertOk()->assertSee('Needs attention today')->assertSee('Send the deed');
    }
}
