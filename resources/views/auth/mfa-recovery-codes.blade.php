<x-guest-layout>
    <h1 class="text-lg font-semibold">Save your recovery codes</h1>
    <p class="mt-2 text-sm text-gray-600">Each code works once if you lose your authenticator. They are not shown again.</p>
    <ul class="mt-4 grid grid-cols-2 gap-2 font-mono text-sm bg-gray-100 rounded p-3">
        @foreach($codes as $code)
            <li>{{ $code }}</li>
        @endforeach
    </ul>
    <a href="{{ route('dashboard') }}" class="inline-block mt-4 underline text-sm">Continue</a>
</x-guest-layout>
