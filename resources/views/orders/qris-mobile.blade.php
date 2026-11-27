<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran QRIS - The Nice Park Rumpin</title>
    @vite(['resources/css/app.css'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <script src="https://kit.fontawesome.com/ef1f748698.js" crossorigin="anonymous"></script>
</head>
<body class="bg-gray-50 font-sans text-brand-dark min-h-screen flex flex-col justify-between p-4 sm:p-6">
    <div class="max-w-md w-full mx-auto my-auto py-6">
        <!-- Brand Header -->
        <div class="text-center mb-6">
            <div class="w-16 h-16 rounded-full bg-white shadow-soft flex items-center justify-center mx-auto mb-3 p-1 border border-brand-border">
                <img src="{{ asset('assets/logo-niceparkrumpin.png') }}" alt="Logo" class="w-full h-full object-cover rounded-full">
            </div>
            <h1 class="font-heading font-extrabold text-xl text-brand-dark">The Nice Park Rumpin</h1>
            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-brand-primary text-white text-[11px] font-bold mt-1">
                <i class="fa-solid fa-qrcode"></i>
                <span>Konfirmasi Pembayaran QRIS</span>
            </div>
        </div>

        <!-- Payment Card -->
        <div class="bg-white rounded-3xl border border-brand-border p-6 shadow-soft space-y-6">
            <!-- Amount Display -->
            <div class="text-center py-4 bg-emerald-50/60 rounded-2xl border border-emerald-100">
                <span class="text-xs text-emerald-800 uppercase font-semibold tracking-wider block">Total Tagihan</span>
                <span class="font-heading font-extrabold text-3xl text-brand-primary mt-1 block">
                    Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                </span>
                <span class="text-[11px] text-emerald-700 font-mono mt-0.5 block">
                    {{ $order->booking_code }}
                </span>
            </div>

            <!-- Transaction Details -->
            <div class="space-y-3 text-xs border-y border-brand-border py-4">
                <div class="flex justify-between text-brand-muted">
                    <span>Merchant:</span>
                    <span class="font-semibold text-brand-dark">The Nice Park Rumpin</span>
                </div>
                <div class="flex justify-between text-brand-muted">
                    <span>Nama Pemesan:</span>
                    <span class="font-semibold text-brand-dark">{{ $order->user->name }}</span>
                </div>
                <div class="flex justify-between text-brand-muted">
                    <span>Tanggal Kunjungan:</span>
                    <span class="font-semibold text-brand-dark">{{ $order->visit_date->translatedFormat('d F Y') }}</span>
                </div>
                <div class="flex justify-between text-brand-muted">
                    <span>Jumlah Pengunjung:</span>
                    <span class="font-semibold text-brand-dark">{{ $order->totalVisitors() }} Orang</span>
                </div>
            </div>

            <!-- E-Wallet Supported Logos text -->
            <div class="text-center">
                <span class="text-[10px] text-brand-muted uppercase font-bold tracking-wider block mb-2">Didukung oleh Standar QRIS Nasional</span>
                <div class="flex items-center justify-center gap-3 text-xs text-gray-500 font-semibold flex-wrap">
                    <span class="px-2 py-1 rounded bg-gray-100">BCA Mobile</span>
                    <span class="px-2 py-1 rounded bg-gray-100">GoPay</span>
                    <span class="px-2 py-1 rounded bg-gray-100">OVO</span>
                    <span class="px-2 py-1 rounded bg-gray-100">Dana</span>
                    <span class="px-2 py-1 rounded bg-gray-100">ShopeePay</span>
                </div>
            </div>

            <!-- Confirmation Action -->
            <form action="{{ route('orders.qris-pay.submit', $order) }}" method="POST" class="pt-2">
                @csrf
                <input type="hidden" name="channel" value="qris_mobile_scan">
                <button type="submit"
                        class="w-full py-4 px-6 bg-brand-primary hover:bg-brand-primary/90 text-white font-heading font-extrabold text-sm rounded-2xl shadow-soft transition-all duration-200 active:scale-95 flex items-center justify-center gap-2">
                    <i class="fa-solid fa-lock"></i>
                    <span>Bayar Sekarang (Rp {{ number_format($order->total_amount, 0, ',', '.') }})</span>
                </button>
            </form>

            <p class="text-[11px] text-gray-400 text-center leading-tight">
                Mode Simulasi Sandbox. Mengklik tombol di atas akan mengkonfirmasi pembayaran secara instan dan mengaktifkan e-ticket.
            </p>
        </div>
    </div>

    <!-- Footer -->
    <div class="text-center text-[11px] text-gray-400 py-2">
        &copy; 2026 The Nice Park Rumpin • Sistem Pembayaran Resmi
    </div>
</body>
</html>
