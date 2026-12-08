<x-guest-layout>
    <x-auth-heading title="Secure your account" icon="lock">Set up multi-factor authentication in two steps.</x-auth-heading>

    <div class="flex gap-3">
        <span class="step-dot">1</span>
        <div class="min-w-0 flex-1">
            <h2 class="text-sm font-semibold">Add this setup key to your app</h2>
            <p class="mt-1 text-xs text-slate-500">In Google Authenticator, Microsoft Authenticator or 1Password, choose "enter a setup key".</p>
            <div class="mt-3 rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-4">
                <p class="break-all font-mono text-sm font-semibold tracking-wide">{{ trim(chunk_split($secret, 4, ' ')) }}</p>
                <div class="mt-3 flex flex-wrap items-center gap-3">
                    <button type="button" class="pill-action" data-copy="{{ $secret }}">Copy key</button>
                    <a class="text-xs font-semibold text-[#0369A1] hover:underline" href="{{ $uri }}">Open in an authenticator app on this device</a>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-6 flex gap-3">
        <span class="step-dot">2</span>
        <form method="POST" action="{{ route('mfa.enable') }}" class="min-w-0 flex-1">
            @csrf
            <x-input-label for="code" value="Enter the 6-digit code it shows" />
            <x-text-input id="code" name="code" class="code-input mt-2 block w-full" placeholder="000000" maxlength="6" inputmode="numeric" autocomplete="one-time-code" required autofocus />
            <x-input-error :messages="$errors->get('code')" class="mt-2" />
            <x-primary-button class="mt-4">Enable</x-primary-button>
        </form>
    </div>

    @include('auth.partials.logout')
</x-guest-layout>
