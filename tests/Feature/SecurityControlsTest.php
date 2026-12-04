<?php

namespace Tests\Feature;

use App\Models\Agency;
use App\Models\AuditLog;
use App\Models\Customer;
use App\Models\Plan;
use App\Models\Property;
use App\Models\User;
use App\Support\Totp;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use LogicException;
use Tests\TestCase;

class SecurityControlsTest extends TestCase
{
    use RefreshDatabase;

    public function test_totp_matches_the_rfc_6238_test_vector(): void
    {
        $this->assertSame('287082', Totp::code('GEZDGNBVGY3TQOJQGEZDGNBVGY3TQOJQ', Totp::step(59)));
    }

    public function test_administrators_must_enrol_in_mfa(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->get('/admin/dashboard')->assertRedirect(route('mfa.setup'));
    }

    public function test_enrolled_users_must_pass_the_challenge_and_codes_cannot_be_replayed(): void
    {
        $this->freezeTime();
        $user = User::factory()->withMfa()->create();
        $code = Totp::code($user->mfa_secret, Totp::step());

        $this->actingAs($user)->get('/admin/dashboard')->assertRedirect(route('mfa.challenge'));
        $this->get('/profile')->assertRedirect(route('mfa.challenge'));
        $this->post('/mfa/challenge', ['code' => $code])->assertSessionHasNoErrors();
        $this->get('/admin/dashboard')->assertOk();

        $this->withSession(['auth.mfa_user_id' => null])
            ->post('/mfa/challenge', ['code' => $code])->assertSessionHasErrors('code');
    }

    public function test_mfa_enrolment_issues_recovery_codes(): void
    {
        $this->actingAs($user = User::factory()->admin()->create())->get('/mfa/setup')->assertOk();

        $this->post('/mfa/setup', ['code' => Totp::code(session('mfa.pending_secret'), Totp::step())])
            ->assertRedirect(route('mfa.recovery-codes'))->assertSessionHas('recovery_codes');

        $this->assertTrue($user->fresh()->hasMfaEnabled());
    }

    public function test_deactivated_users_and_suspended_agencies_are_signed_out(): void
    {
        $inactive = User::factory()->create(['is_active' => false]);
        $this->post('/login', ['email' => $inactive->email, 'password' => 'password']);
        $this->assertGuest();

        $suspended = User::factory()->create(['agency_id' => Agency::factory()->suspended()]);
        $this->actingAs($suspended)->get('/admin/dashboard')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_sessions_have_an_absolute_lifetime(): void
    {
        $this->actingAs(User::factory()->create())
            ->withSession(['auth.started_at' => now()->subHours(13)->timestamp])
            ->get('/admin/dashboard')->assertRedirect(route('login'));
    }

    public function test_expired_subscriptions_are_read_only(): void
    {
        $user = User::factory()->create(['agency_id' => Agency::factory()->expired()]);

        $this->actingAs($user)->get('/admin/customers')->assertOk();
        $this->post('/admin/customers', ['name' => 'X', 'phone' => '1'])->assertSessionHas('error');
        $this->assertDatabaseCount('customers', 0);
    }

    public function test_plan_user_limit_is_enforced(): void
    {
        $agency = Agency::factory()->create(['plan_id' => Plan::create(['name' => 'One', 'max_users' => 1])->id]);
        $admin = User::factory()->admin()->withMfa()->create(['agency_id' => $agency->id]);

        $this->actingAsVerified($admin)->post('/admin/users', [
            'name' => 'Two', 'email' => 'two@example.com', 'password' => 'correct horse battery', 'role' => 'agent',
        ])->assertSessionHas('error');

        $this->assertDatabaseCount('users', 1);
    }

    public function test_agents_are_limited_by_permissions_and_cannot_reach_admin_or_platform_screens(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get('/admin/locations')->assertForbidden();
        $this->get('/admin/users')->assertForbidden();
        $this->get('/admin/audit')->assertForbidden();
        $this->get('/platform/agencies')->assertForbidden();
        $this->assertDatabaseHas('audit_logs', ['event' => 'authorization.denied']);
    }

    public function test_an_agency_admin_cannot_create_a_super_admin(): void
    {
        $this->actingAsVerified(User::factory()->admin()->withMfa()->create())->post('/admin/users', [
            'name' => 'Evil', 'email' => 'evil@example.com', 'password' => 'correct horse battery', 'role' => 'super_admin',
        ])->assertSessionHasErrors('role');
    }

    public function test_super_admin_manages_agencies_but_cannot_read_their_data(): void
    {
        Notification::fake();
        Customer::factory()->create(['name' => 'Private Client']);
        $super = User::factory()->superAdmin()->withMfa()->create();

        $this->actingAsVerified($super)->get('/admin/customers')->assertRedirect(route('platform.agencies.index'));
        $this->assertSame(0, Customer::count());

        $this->post('/platform/agencies', [
            'name' => 'New Agency', 'plan_id' => Plan::query()->value('id'), 'status' => 'active',
            'admin_name' => 'Boss', 'admin_email' => 'boss@example.com',
        ])->assertRedirect(route('platform.agencies.index'));

        $boss = User::where('email', 'boss@example.com')->firstOrFail();
        $this->assertSame('New Agency', $boss->agency->name);
        Notification::assertSentTo($boss, ResetPassword::class);
        $this->get('/platform/agencies')->assertOk()->assertSee('New Agency');
        $this->get('/platform/agencies/'.$boss->agency_id.'/edit')->assertOk();
        $this->get('/platform/audit')->assertOk();
    }

    public function test_security_headers_are_sent(): void
    {
        $response = $this->get('/login');

        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $this->assertStringContainsString("frame-ancestors 'none'", $response->headers->get('Content-Security-Policy'));
        $this->assertStringNotContainsString("script-src 'self' 'unsafe-inline'", $response->headers->get('Content-Security-Policy'));
    }

    public function test_user_supplied_text_is_escaped_in_the_activity_feed(): void
    {
        $user = User::factory()->create(['name' => '<img src=x onerror=alert(1)>']);
        Property::factory()->create(['agent_id' => $user->id]);

        $this->actingAs($user)->get('/admin/dashboard')->assertOk()->assertDontSee('<img src=x', false);
    }

    public function test_audit_entries_are_append_only(): void
    {
        $entry = AuditLog::create(['event' => 'test']);

        $this->expectException(LogicException::class);
        $entry->delete();
    }

    public function test_every_agency_screen_renders_for_an_admin(): void
    {
        $admin = User::factory()->admin()->withMfa()->create();
        $this->actingAsVerified($admin);

        foreach (['dashboard', 'properties', 'properties/create', 'properties/import', 'bookings', 'bookings/create', 'calendar', 'customers', 'inquiries', 'facebook', 'categories-amenities', 'locations', 'users', 'roles', 'settings', 'audit'] as $path) {
            $this->get("/admin/{$path}")->assertOk();
        }

        $this->get('/profile')->assertOk();
    }
}
