<x-guest-layout>
    <h1 class="text-lg font-semibold">Verification code</h1>
    <p class="mt-2 text-sm text-gray-600">Enter the 6-digit code from your authenticator app, or one of your recovery codes.</p>

    <form method="POST" action="{{ route('mfa.verify') }}" class="mt-4">
        @csrf
        <x-input-label for="code" value="Code" />
        <x-text-input id="code" name="code" class="block mt-1 w-full" autocomplete="one-time-code" required autofocus />
        <x-input-error :messages="$errors->get('code')" class="mt-2" />
        <x-primary-button class="mt-4">Verify</x-primary-button>
    </form>

    @include('auth.partials.logout')
</x-guest-layout>
