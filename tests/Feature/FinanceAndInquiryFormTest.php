<?php

namespace Tests\Feature;

use App\Models\Agency;
use App\Models\FinanceEntry;
use App\Models\Inquiry;
use App\Models\Property;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class FinanceAndInquiryFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_admins_record_finance_entries_and_corrections_are_reversals(): void
    {
        $entry = ['type' => 'commission', 'description' => 'Sale fee', 'amount' => '1500.50', 'entry_date' => today()->toDateString()];

        $this->actingAs(User::factory()->create())->post('/admin/finance', $entry)->assertForbidden();

        $this->actingAsVerified(User::factory()->admin()->withMfa()->create());
        $this->post('/admin/finance', $entry)->assertSessionHasNoErrors();
        $original = FinanceEntry::sole();

        $this->post("/admin/finance/{$original->id}/reverse")->assertSessionHas('success');
        $this->post("/admin/finance/{$original->id}/reverse")->assertSessionHas('error');

        $this->assertSame(['1500.50', '-1500.50'], FinanceEntry::orderBy('id')->pluck('amount')->all());
        $this->get('/admin/finance')->assertOk()->assertViewHas('net', 0.0);
        $this->get('/admin/settings')->assertOk()->assertSee('/enquire/');
    }

    public function test_public_inquiry_form_needs_a_signed_link_and_files_under_that_agency(): void
    {
        $property = Property::factory()->create();
        $url = URL::signedRoute('enquiry.create', ['agency' => $property->agency_id]);
        $data = ['name' => 'Visitor', 'contact' => 'v@example.com', 'reference' => $property->reference_code, 'message' => 'Hello'];

        $this->post("/enquire/{$property->agency_id}", $data)->assertForbidden();
        $this->get($url)->assertOk();
        $this->post($url, [...$data, 'website' => 'spam'])->assertSessionHasNoErrors();
        $this->assertSame(0, Inquiry::count());

        $this->post($url, $data)->assertSessionHasNoErrors();
        $this->assertSame([$property->agency_id, $property->id], [Inquiry::sole()->agency_id, Inquiry::sole()->property_id]);

        Agency::find($property->agency_id)->update(['status' => 'suspended']);
        $this->get($url)->assertNotFound();
    }

    public function test_inquiries_are_pruned_only_where_the_agency_chose_a_period(): void
    {
        $keeps = Inquiry::factory()->create(['agency_id' => Agency::factory(), 'updated_at' => now()->subYears(5)]);
        $prunes = User::factory()->create(['agency_id' => Agency::factory()]);
        $old = Inquiry::factory()->create(['agency_id' => $prunes->agency_id, 'updated_at' => now()->subMonths(25)]);
        $recent = Inquiry::factory()->create(['agency_id' => $prunes->agency_id]);
        $this->actingAs($prunes);
        Setting::set('inquiry_retention_months', '24');
        auth()->logout();

        $this->artisan('app:prune-inquiries')->assertSuccessful();

        $this->assertModelMissing($old);
        $this->assertModelExists($recent);
        $this->assertModelExists($keeps);
    }
}
