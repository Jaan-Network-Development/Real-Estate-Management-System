<x-guest-layout>
    <h1 class="text-lg font-semibold">Set up multi-factor authentication</h1>
    <p class="mt-2 text-sm text-gray-600">Add this key to an authenticator app (Google Authenticator, Microsoft Authenticator, 1Password…) using "enter a setup key", then type the 6-digit code it shows.</p>
    <p class="mt-4 font-mono text-sm break-all bg-gray-100 rounded p-3">{{ trim(chunk_split($secret, 4, ' ')) }}</p>
    <p class="mt-2 text-sm"><a class="underline" href="{{ $uri }}">Open in an authenticator app on this device</a></p>

    <form method="POST" action="{{ route('mfa.enable') }}" class="mt-4">
        @csrf
        <x-input-label for="code" value="6-digit code" />
        <x-text-input id="code" name="code" class="block mt-1 w-full" inputmode="numeric" autocomplete="one-time-code" required autofocus />
        <x-input-error :messages="$errors->get('code')" class="mt-2" />
        <x-primary-button class="mt-4">Enable</x-primary-button>
    </form>

    @include('auth.partials.logout')
</x-guest-layout>
