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
    <div x-data="{ sidebarExpanded: localStorage.getItem('sidebarExpanded') !== 'false' }" x-init="$watch('sidebarExpanded', value => localStorage.setItem('sidebarExpanded', value))" style="display:flex;min-height:100vh;background:#F6F7F6;color:#0E1512;">

        @include('partials.sidebar')

        <div style="flex:1;min-width:0;display:flex;flex-direction:column;">
            @include('partials.topbar')

            <div style="flex:1;overflow-y:auto;">
                <div style="max-width:1440px;margin:0 auto;padding:32px;">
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
    </div>
</body>
</html>
