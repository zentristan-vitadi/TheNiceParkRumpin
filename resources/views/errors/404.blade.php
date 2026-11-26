<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>404 - Halaman Tidak Ditemukan | The Nice Park Rumpin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/logo-niceparkrumpin.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-brand-dark bg-gray-50 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full bg-white rounded-3xl border border-brand-border p-8 text-center shadow-soft-sm">
        <div class="w-16 h-16 rounded-2xl bg-brand-tertiary text-brand-primary flex items-center justify-center text-2xl mx-auto mb-6">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>

        <h1 class="font-heading font-extrabold text-3xl text-brand-dark mb-2">404</h1>
        <h2 class="font-heading font-bold text-lg text-brand-dark mb-3">Halaman Tidak Ditemukan</h2>
        <p class="text-xs text-brand-muted leading-relaxed mb-6">
            {{ $exception->getMessage() ?: 'Halaman yang Anda cari mungkin telah dipindahkan, dinonaktifkan, atau alamat URL yang Anda masukkan keliru.' }}
        </p>

        <a href="{{ url('/') }}"
           class="inline-flex items-center justify-center px-6 py-3 rounded-xl font-semibold text-xs text-white bg-brand-primary hover:bg-brand-primary-dark transition-colors shadow-sm">
            Kembali ke Beranda
        </a>
    </div>
</body>
</html>
