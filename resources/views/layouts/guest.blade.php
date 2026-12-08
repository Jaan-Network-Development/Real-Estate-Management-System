<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="breeze-bg font-sans text-[#111827] antialiased">
        <div class="flex min-h-screen flex-col lg:flex-row">
            <aside class="breeze-hero auth-panel relative flex shrink-0 flex-col justify-between overflow-hidden px-6 pb-14 pt-6 text-white lg:m-4 lg:w-[46%] lg:rounded-[32px] lg:p-12">
                <div class="relative z-10 flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-white/20 text-white backdrop-blur"><x-icon name="home" /></span>
                    <span class="font-heading text-lg font-bold">{{ config('app.name') }}</span>
                </div>

                <div class="relative z-10 mt-8 lg:mt-0">
                    <p class="font-heading text-2xl font-bold leading-tight lg:text-[44px]">Every property.<br class="hidden lg:block"> One clear <span class="text-[#D9F99D]">view.</span></p>
                    <p class="mt-3 hidden max-w-sm text-sm text-white/90 lg:block">Listings, viewings, customers and sales for your agency, in one secure workspace.</p>
                    <ul class="mt-6 hidden flex-wrap gap-2 text-xs lg:flex">
                        @foreach(['Properties', 'Bookings', 'Inquiries', 'Reports'] as $feature)
                            <li class="rounded-full border border-white/30 bg-white/20 px-4 py-2 font-semibold backdrop-blur">{{ $feature }}</li>
                        @endforeach
                    </ul>
                </div>

                <svg class="pointer-events-none absolute inset-x-0 bottom-0 h-20 w-full lg:h-56" viewBox="0 0 600 200" preserveAspectRatio="none" aria-hidden="true">
                    <path fill="#65A30D" d="M0 110C110 50 230 60 330 105S520 140 600 90V200H0z"/>
                    <path fill="#4D7C0F" d="M0 150C100 120 190 175 320 165S500 110 600 140V200H0z"/>
                    <path fill="#84CC16" fill-opacity=".55" d="M0 185C150 150 300 205 600 170V200H0z"/>
                </svg>
            </aside>

            <main class="relative z-10 -mt-8 flex flex-1 items-start justify-center px-4 pb-8 lg:mt-0 lg:items-center lg:py-8">
                <div class="auth-form glass w-full max-w-md p-6 sm:p-8">
                    {{ $slot }}
                </div>
            </main>
        </div>
    </body>
</html>
