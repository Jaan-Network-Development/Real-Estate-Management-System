<section>
    <h2 class="text-lg font-medium text-gray-900">Multi-factor authentication</h2>
    @if($user->hasMfaEnabled())
        <p class="mt-1 text-sm text-gray-600">Enabled.@if($user->requiresMfa()) It is mandatory for your role.@endif</p>
        @unless($user->requiresMfa())
            <form method="POST" action="{{ route('mfa.disable') }}" class="mt-4 space-y-3">
                @csrf @method('DELETE')
                <x-input-label for="mfa_password" value="Current password" />
                <x-text-input id="mfa_password" name="password" type="password" class="block w-full" autocomplete="current-password" />
                <x-input-error :messages="$errors->get('password')" />
                <x-danger-button>Disable</x-danger-button>
            </form>
        @endunless
    @else
        <p class="mt-1 text-sm text-gray-600">Protect your account with an authenticator app.</p>
        <a href="{{ route('mfa.setup') }}" class="inline-block mt-3 underline text-sm">Set up</a>
    @endif
</section>
