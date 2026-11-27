<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Berhasil - The Nice Park Rumpin</title>
    @vite(['resources/css/app.css'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <script src="https://kit.fontawesome.com/ef1f748698.js" crossorigin="anonymous"></script>
</head>
<body class="bg-gray-50 font-sans text-brand-dark min-h-screen flex flex-col justify-between p-4 sm:p-6">
    <div class="max-w-md w-full mx-auto my-auto py-8 text-center">
        <!-- Success Icon -->
        <div class="w-20 h-20 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center mx-auto mb-5 shadow-soft border-4 border-white animate-bounce">
            <i class="fa-solid fa-check text-3xl"></i>
        </div>

        <!-- Success Message -->
        <h1 class="font-heading font-extrabold text-2xl text-brand-dark mb-1">
            Pembayaran Berhasil!
        </h1>
        <p class="text-xs text-brand-muted max-w-xs mx-auto">
            Terima kasih! Pembayaran QRIS Anda telah diterima oleh sistem The Nice Park Rumpin.
        </p>

        <!-- Receipt Card -->
        <div class="bg-white rounded-3xl border border-brand-border p-6 shadow-soft my-6 text-left space-y-4">
            <div class="border-b border-brand-border pb-3">
                <span class="text-[11px] text-brand-muted uppercase tracking-wider block">Kode Booking</span>
                <span class="font-mono font-bold text-base text-brand-primary block">{{ $order->booking_code }}</span>
            </div>
            <div class="border-b border-brand-border pb-3 flex justify-between items-center">
                <span class="text-xs text-brand-muted">Total Terbayar:</span>
                <span class="font-heading font-bold text-lg text-emerald-600">
                    Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                </span>
            </div>
            <div class="border-b border-brand-border pb-3 flex justify-between items-center text-xs">
                <span class="text-brand-muted">Metode:</span>
                <span class="font-semibold text-brand-dark flex items-center gap-1.5">
                    <i class="fa-solid fa-qrcode text-brand-primary"></i>
                    QRIS Sandbox (Scan Verified)
                </span>
            </div>
            <div class="flex justify-between items-center text-xs">
                <span class="text-brand-muted">Status:</span>
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-bold text-[11px]">
                    <i class="fa-solid fa-circle-check"></i>
                    Lunas
                </span>
            </div>
        </div>

        <!-- Desktop Sync Banner -->
        <div class="bg-blue-50 border border-blue-200 rounded-2xl p-4 text-xs text-blue-800 text-left flex items-start gap-3 mb-6">
            <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center shrink-0">
                <i class="fa-solid fa-display"></i>
            </div>
            <div>
                <span class="font-bold block">Sinkronisasi Layar Komputer</span>
                <span class="text-blue-700 text-[11px]">
                    Layar komputer/laptop yang menampilkan QR Code akan otomatis terdeteksi dan dialihkan ke E-Ticket resmi.
                </span>
            </div>
        </div>

        <!-- Action Button -->
        <div class="space-y-2">
            <a href="{{ route('orders.ticket', $order) }}"
               class="w-full inline-flex items-center justify-center gap-2 py-3 px-6 rounded-2xl bg-brand-primary hover:bg-brand-primaryDark text-white font-heading font-bold text-sm shadow-soft transition-all">
                <i class="fa-solid fa-ticket"></i>
                <span>Lihat E-Ticket di Perangkat Ini</span>
            </a>
            <a href="{{ route('home') }}"
               class="w-full inline-flex items-center justify-center gap-2 py-2 px-6 rounded-2xl text-brand-muted hover:text-brand-dark text-xs font-semibold">
                Kembali ke Beranda
            </a>
        </div>
    </div>

    <!-- Footer Note -->
    <div class="text-center text-[11px] text-brand-muted">
        &copy; {{ date('Y') }} The Nice Park Rumpin. Transaksi Resmi & Aman.
    </div>
</body>
</html>
