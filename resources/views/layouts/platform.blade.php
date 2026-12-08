<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') — Platform</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body style="margin:0;font-family:'Inter',sans-serif;color:#111827;min-height:100vh;" class="antialiased breeze-bg">
    <header class="glass flex flex-wrap items-center gap-2 mx-3 mt-3 px-4 py-3 lg:mx-auto" style="max-width:1100px;font-size:14px;">
        <strong class="mr-2">{{ config('app.name') }} · Super Admin</strong>
        <a href="{{ route('platform.agencies.index') }}" @class(['chip', 'chip-active' => request()->routeIs('platform.agencies.*')])>Agencies</a>
        <a href="{{ route('platform.audit') }}" @class(['chip', 'chip-active' => request()->routeIs('platform.audit')])>Audit log</a>
        <a href="{{ route('profile.edit') }}" @class(['chip ml-auto', 'chip-active' => request()->routeIs('profile.*')])>{{ auth()->user()->name }}</a>
        <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="chip" style="color:#B42318;">Log out</button></form>
    </header>
    <main class="p-4 lg:p-8" style="max-width:1100px;margin:0 auto;">
        @if (session('success'))
            <div style="background:#E7F3EC;color:#157347;border-radius:8px;padding:10px 14px;font-size:13px;margin-bottom:20px;">{{ session('success') }}</div>
        @endif
        @yield('content')
    </main>
</body>
</html>
