<x-guest-layout>
    <x-auth-heading title="Save your recovery codes" icon="lock">Each code works once if you lose your authenticator. They are not shown again.</x-auth-heading>

    <ul class="grid grid-cols-2 gap-2 font-mono text-sm">
        @foreach($codes as $code)
            <li class="rounded-xl bg-slate-100 px-3 py-2 text-center">{{ $code }}</li>
        @endforeach
    </ul>
    <button type="button" class="pill-action mt-3" data-copy="{{ implode("\n", (array) $codes) }}">Copy all codes</button>

    <a href="{{ route('dashboard') }}" class="mt-6 flex h-12 w-full items-center justify-center rounded-full bg-[#111827] text-sm font-semibold text-white">Continue</a>
</x-guest-layout>
