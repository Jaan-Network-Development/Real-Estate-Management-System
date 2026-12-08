<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') — {{ config('app.name') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body style="margin:0;font-family:'Inter',sans-serif;" class="antialiased">
    <div x-data="{ sidebarExpanded: localStorage.getItem('sidebarExpanded') !== 'false', mobileNav: false }" @keydown.escape.window="mobileNav = false" @resize.window="if (window.innerWidth >= 1024) mobileNav = false" x-init="$watch('sidebarExpanded', value => localStorage.setItem('sidebarExpanded', value))" class="breeze-bg" style="display:flex;min-height:100vh;color:#111827;">

        <div x-show="mobileNav" x-cloak @click="mobileNav = false" class="fixed inset-0 z-30 bg-black/40 lg:hidden"></div>

        @include('partials.sidebar')

        <div style="flex:1;min-width:0;display:flex;flex-direction:column;">
            @include('partials.topbar')

            <div style="flex:1;overflow-y:auto;">
                <div class="px-3 pt-3 pb-28 lg:px-4 lg:pt-4 lg:pb-6" style="max-width:1440px;margin:0 auto;">
                    @if (session('success'))
                        <div style="background:#E7F3EC;color:#157347;border:1px solid #157347;border-radius:8px;padding:10px 14px;font-size:13px;font-weight:500;margin-bottom:20px;">{{ session('success') }}</div>
                    @endif
                    @if (session('error'))
                        <div style="background:#FDECEA;color:#B42318;border:1px solid #B42318;border-radius:8px;padding:10px 14px;font-size:13px;font-weight:500;margin-bottom:20px;">{{ session('error') }}</div>
                    @endif

                    @yield('content')
                </div>
            </div>
        </div>

        @include('partials.dock')
    </div>
</body>
</html>
