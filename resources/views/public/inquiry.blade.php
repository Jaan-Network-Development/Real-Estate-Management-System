<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="robots" content="noindex">
        <title>Contact {{ $agency->name }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="breeze-bg font-sans text-[#111827] antialiased">
        <main class="mx-auto flex min-h-screen max-w-md items-center px-4 py-8">
            <div class="glass w-full p-6">
                <h1 class="font-heading text-2xl font-bold">Contact {{ $agency->name }}</h1>

                @if(session('success'))
                    <p role="status" style="margin-top:16px;color:#157347;">{{ session('success') }}</p>
                @else
                    <form method="POST" action="{{ request()->fullUrl() }}" style="margin-top:16px;display:flex;flex-direction:column;gap:12px;">
                        @csrf
                        @foreach(['name' => 'Your name', 'contact' => 'Phone or email', 'reference' => 'Property reference (optional)'] as $field => $label)
                            <div>
                                <x-form.label :for="$field" :required="$field !== 'reference'">{{ $label }}</x-form.label>
                                <x-form.input :name="$field" />
                            </div>
                        @endforeach
                        <div>
                            <x-form.label for="message" required>Message</x-form.label>
                            <x-form.textarea name="message" :rows="4"></x-form.textarea>
                        </div>
                        <input type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute;left:-9999px;">
                        <p style="font-size:12px;color:#526071;">{{ $agency->name }} will use these details to respond to your inquiry.</p>
                        <x-button variant="primary" type="submit">Send Inquiry</x-button>
                    </form>
                @endif
            </div>
        </main>
    </body>
</html>
