<x-guest-layout>
    <x-auth-heading title="Check your authenticator" icon="lock">Enter the 6-digit code from your authenticator app, or one of your recovery codes.</x-auth-heading>

    <form method="POST" action="{{ route('mfa.verify') }}">
        @csrf
        <x-input-label for="code" value="Code" />
        <x-text-input id="code" name="code" class="code-input mt-1 block w-full" placeholder="000000" autocomplete="one-time-code" autocapitalize="none" spellcheck="false" required autofocus />
        <x-input-error :messages="$errors->get('code')" class="mt-2" />
        <x-primary-button class="mt-5">Verify</x-primary-button>
    </form>

    @include('auth.partials.logout')
</x-guest-layout>
