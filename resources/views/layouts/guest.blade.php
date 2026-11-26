<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? 'Masuk / Daftar' }} - The Nice Park Rumpin</title>

        <!-- Typography: Montserrat & Poppins -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

        <link rel="icon" type="image/x-icon" href="{{ asset('assets/logo-niceparkrumpin.png') }}">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-brand-ink bg-gray-50 min-h-screen flex flex-col justify-center items-center py-10 px-4 sm:px-6">
        <div class="w-full max-w-md">
            <div class="flex flex-col items-center mb-6 text-center">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-3 group">
                    <img src="{{ asset('assets/logo-niceparkrumpin.png') }}" alt="The Nice Park Rumpin" class="w-14 h-14 object-cover rounded-full shadow-sm">
                    <div class="text-left">
                        <span class="block font-heading font-bold text-xl text-brand-primary leading-tight">The Nice Park</span>
                        <span class="block text-xs font-medium text-brand-muted tracking-wider uppercase">Rumpin Bogor</span>
                    </div>
                </a>
            </div>

            <div class="bg-white px-8 py-8 shadow-sm border border-brand-border rounded-2xl">
                {{ $slot }}
            </div>

            <div class="text-center mt-6 text-xs text-brand-muted">
                &copy; {{ date('Y') }} The Nice Park Rumpin. Hak cipta dilindungi.
            </div>
        </div>
    </body>
</html>
