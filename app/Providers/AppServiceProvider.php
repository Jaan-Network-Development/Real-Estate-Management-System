<?php

namespace App\Providers;

use App\Models\Inquiry;
use App\Models\Property;
use App\Models\Setting;
use App\Models\User;
use App\Support\Audit;
use Closure;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Contracts\View\View as ViewContract;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configurePasswords();
        $this->configureRateLimits();
        $this->recordAuthenticationEvents();
        $this->shareShellData();

        // Users have no global scope, so route binding must confine them to the agency.
        Route::bind('user', fn (string $id) => User::query()->inCurrentAgency()->findOrFail($id));
    }

    /**
     * Figures shown by the admin sidebar and top bar on every screen.
     */
    private function shareShellData(): void
    {
        View::composer('partials.sidebar', function (ViewContract $view): void {
            $user = auth()->user();

            $view->with([
                'brandName' => Setting::get('site_name') ?: config('app.name'),
                'portfolioValue' => $user->hasPermission('properties.view')
                    ? (float) Property::query()->whereIn('status', ['available', 'reserved', 'negotiation'])->sum('price')
                    : null,
            ]);
        });

        View::composer('partials.topbar', function (ViewContract $view): void {
            $view->with('unattendedCount', auth()->user()->hasPermission('inquiries.manage')
                ? Inquiry::query()->where('status', 'unattended')->count()
                : 0);
        });
    }

    private function configurePasswords(): void
    {
        Password::defaults(function (): Password {
            $rule = Password::min(12)->rules([
                function (string $attribute, mixed $value, Closure $fail): void {
                    // bcrypt silently ignores everything after 72 bytes.
                    if (strlen((string) $value) > 72) {
                        $fail('The :attribute may not be longer than 72 bytes.');
                    }

                    foreach (config('security.banned_password_words') as $word) {
                        if (str_contains(mb_strtolower((string) $value), $word)) {
                            $fail('The :attribute contains a word that is too easy to guess.');

                            return;
                        }
                    }
                },
            ]);

            return $this->app->isProduction() ? $rule->uncompromised() : $rule;
        });
    }

    private function configureRateLimits(): void
    {
        RateLimiter::for('auth', fn (Request $request) => Limit::perMinute(20)->by($request->ip()));
        RateLimiter::for('mfa', fn (Request $request) => Limit::perMinute(5)->by('mfa|'.$request->user()?->id));
        RateLimiter::for('app', fn (Request $request) => Limit::perMinute(240)->by($request->user()?->id ?? $request->ip()));
    }

    private function recordAuthenticationEvents(): void
    {
        Event::listen(fn (Login $event) => Audit::log('auth.login', actor: $event->user));
        Event::listen(fn (Logout $event) => $event->user ? Audit::log('auth.logout', actor: $event->user) : null);
        Event::listen(fn (Failed $event) => Audit::log('auth.failed', context: ['email' => mb_substr((string) ($event->credentials['email'] ?? ''), 0, 255)], actor: $event->user));
        Event::listen(fn (Lockout $event) => Audit::log('auth.lockout', context: ['email' => mb_substr((string) $event->request->input('email'), 0, 255)]));
        Event::listen(fn (PasswordReset $event) => Audit::log('auth.password_reset', actor: $event->user));
    }
}
