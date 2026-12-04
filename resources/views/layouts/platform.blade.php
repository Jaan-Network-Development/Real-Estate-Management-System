<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') — Platform</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body style="margin:0;font-family:'Inter',sans-serif;background:#F6F7F6;color:#0E1512;" class="antialiased">
    <header style="background:#FFFFFF;border-bottom:1px solid #E3E7E4;padding:14px 32px;display:flex;gap:24px;align-items:center;font-size:14px;">
        <strong>{{ config('app.name') }} · Super Admin</strong>
        <a href="{{ route('platform.agencies.index') }}">Agencies</a>
        <a href="{{ route('platform.audit') }}">Audit log</a>
        <a href="{{ route('profile.edit') }}" style="margin-left:auto;">{{ auth()->user()->name }}</a>
        <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" style="background:none;border:none;color:#B42318;cursor:pointer;">Log out</button></form>
    </header>
    <main style="max-width:1100px;margin:0 auto;padding:32px;">
        @if (session('success'))
            <div style="background:#E7F3EC;color:#157347;border-radius:8px;padding:10px 14px;font-size:13px;margin-bottom:20px;">{{ session('success') }}</div>
        @endif
        @yield('content')
    </main>
</body>
</html>
