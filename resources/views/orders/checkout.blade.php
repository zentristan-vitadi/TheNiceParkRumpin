<x-app-layout>
    <x-slot name="title">
        Checkout Pembayaran: {{ $order->booking_code }} - The Nice Park Rumpin
    </x-slot>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-16">
        <!-- Header -->
        <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-brand-tertiary text-brand-primary inline-block mb-2">
                    Checkout Pembayaran
                </span>
                <h1 class="font-heading font-extrabold text-2xl sm:text-3xl text-brand-dark">
                    Pesanan {{ $order->booking_code }}
                </h1>
                <p class="text-xs text-brand-muted mt-1">
                    Dibuat pada {{ $order->created_at->translatedFormat('d M Y, H:i') }} WIB
                </p>
            </div>

            <div>
                <x-status-badge :status="$order->status" />
            </div>
        </div>

        @if(session('success'))
            <div class="mb-6 p-4 rounded-2xl bg-brand-tertiary border border-brand-secondary/30 text-brand-primary text-sm flex items-center gap-3">
                <i class="fa-solid fa-circle-check text-brand-secondary"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm flex items-center gap-3">
                <i class="fa-solid fa-circle-xmark text-rose-600"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if($order->isExpired())
            <div class="mb-8 p-5 rounded-2xl bg-[#EEF1EF] border border-gray-300 text-brand-dark text-sm flex items-center gap-4">
                <i class="fa-solid fa-clock-rotate-left text-brand-muted text-xl"></i>
                <div>
                    <p class="font-semibold text-brand-dark">Batas Waktu Pembayaran Telah Berakhir</p>
                    <p class="text-xs text-brand-muted mt-0.5">Pesanan ini telah kedaluwarsa. Silakan buat pesanan baru untuk mendapatkan tiket.</p>
                </div>
            </div>
        @elseif($order->isPendingPayment())
            <!-- Expiration Warning Alert with countdown -->
            <div class="mb-8 p-4 rounded-2xl bg-[#FFF6D6] border border-[#F7C61E]/50 text-[#7A5C00] text-xs sm:text-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3"
                 x-data="expiryCountdown('{{ $order->expires_at->toIso8601String() }}')">
                <div class="flex items-center gap-3">
                    <i class="fa-solid fa-hourglass-half text-lg text-[#D4A300]"></i>
                    <div>
                        <p class="font-semibold">Selesaikan Pembayaran Sebelum:</p>
                        <p class="text-xs font-mono font-bold mt-0.5">{{ $order->expires_at->translatedFormat('d M Y, H:i') }} WIB</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-xs text-amber-900 font-medium">Sisa Waktu:</span>
                    <span class="text-xs font-mono font-bold bg-white px-3 py-1 rounded-lg border border-amber-300 shadow-soft-sm"
                          x-text="timeLeft"></span>
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Left: Order Breakdown (8 cols) -->
            <div class="lg:col-span-8 bg-white rounded-3xl border border-brand-border p-6 sm:p-8 shadow-soft-sm space-y-6">
                <!-- Info Kunjungan -->
                <div class="pb-6 border-b border-brand-border grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div>
                        <span class="text-brand-muted block uppercase font-semibold">Nama Pemesan</span>
                        <span class="font-semibold text-brand-dark text-sm">{{ $order->user->name }}</span>
                        <span class="text-brand-muted block mt-0.5">{{ $order->user->email }} • {{ $order->user->phone ?? '-' }}</span>
                    </div>
                    <div>
                        <span class="text-brand-muted block uppercase font-semibold">Tanggal Kunjungan</span>
                        <span class="font-semibold text-brand-dark text-sm">{{ $order->visit_date->translatedFormat('l, d F Y') }}</span>
                        <span class="text-brand-primary font-medium block mt-0.5">The Nice Park Rumpin, Bogor</span>
                    </div>
                </div>

                <!-- Items Table -->
                <div>
                    <h2 class="font-heading font-bold text-base text-brand-dark mb-4">
                        Rincian Tiket & Wahana
                    </h2>

                    <div class="divide-y divide-brand-border">
                        @foreach($order->items as $item)
                            <div class="py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <p class="font-semibold text-sm text-brand-dark">{{ $item->item_name }}</p>
                                        @if($item->is_bonus)
                                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-brand-tertiary text-brand-primary">GRATIS BONUS</span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-brand-muted mt-0.5">
                                        {{ $item->quantity }} x Rp {{ number_format($item->unit_price, 0, ',', '.') }}
                                    </p>
                                    @if($item->fast_lane_qty > 0)
                                        <div class="flex items-center gap-1.5 mt-1 text-[11px] text-brand-primary font-medium">
                                            <i class="fa-solid fa-bolt text-[10px] text-amber-500"></i>
                                            <span>Akses Fast Lane: {{ $item->fast_lane_qty }} tiket (+Rp {{ number_format($item->fast_lane_price * $item->fast_lane_qty, 0, ',', '.') }})</span>
                                        </div>
                                    @endif
                                </div>

                                <div class="text-right sm:self-center">
                                    <span class="font-heading font-bold text-sm text-brand-dark">
                                        Rp {{ number_format($item->lineSubtotal(), 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Calculation Summary -->
                <div class="pt-6 border-t border-brand-border space-y-2.5 text-xs">
                    <div class="flex justify-between items-center text-brand-muted">
                        <span>Subtotal Pemesanan</span>
                        <span class="font-semibold text-brand-dark">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                    </div>

                    @if($order->discount_amount > 0)
                        <div class="flex justify-between items-center text-brand-primary font-medium">
                            <span>Diskon ({{ $order->discount->name ?? 'Promo' }})</span>
                            <span>-Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</span>
                        </div>
                    @endif

                    <div class="pt-3 border-t border-brand-border flex justify-between items-baseline text-sm">
                        <span class="font-heading font-bold text-brand-dark">Total Pembayaran</span>
                        <span class="font-heading font-extrabold text-2xl text-brand-primary">
                            Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Right: Action CTA (4 cols) -->
            <div class="lg:col-span-4 space-y-6">
                <div class="bg-white rounded-3xl border border-brand-border p-6 shadow-soft-sm space-y-6">
                    <h3 class="font-heading font-bold text-base text-brand-dark">
                        Metode Pembayaran
                    </h3>

                    <p class="text-xs text-brand-muted leading-relaxed">
                        Pembayaran instan dan otomatis melalui <strong>Midtrans Snap</strong>: QRIS, GoPay, ShopeePay, Virtual Account BCA, BRI, BNI, Mandiri, dan Kartu Kredit.
                    </p>

                    @if($order->isPendingPayment() && Carbon\Carbon::now()->lessThanOrEqualTo($order->expires_at))
                        <div class="pt-2 space-y-3">
                            <!-- Button Bayar Sekarang Midtrans Snap -->
                            <button type="button"
                                    id="pay-button"
                                    class="w-full inline-flex items-center justify-center py-3.5 px-5 rounded-xl font-heading font-bold text-sm text-brand-ink bg-brand-accent hover:bg-brand-accent-dark transition-all duration-200 shadow-sm active:scale-95 cursor-pointer">
                                <i class="fa-solid fa-lock mr-2 text-xs"></i>
                                Bayar Sekarang
                            </button>

                            <!-- Sandbox Fast Payment Simulation Option -->
                            @if(!config('midtrans.is_production') || ($snapData['is_mock'] ?? false))
                                <div class="pt-3 border-t border-gray-100">
                                    <div class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider mb-2 text-center">
                                        Mode Sandbox / Pengujian
                                    </div>
                                    <form action="{{ route('orders.simulate-payment', $order) }}" method="POST">
                                        @csrf
                                        <button type="submit"
                                                class="w-full inline-flex items-center justify-center py-2.5 px-4 rounded-xl text-xs font-bold text-brand-primary bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 transition-colors">
                                            <i class="fa-solid fa-bolt text-xs mr-1.5 text-amber-500"></i>
                                            Simulasi Bayar Berhasil (Sandbox)
                                        </button>
                                    </form>
                                    <p class="text-[10px] text-gray-400 text-center mt-1">
                                        Memungkinkan pengujian instan tanpa membuka jendela perbankan nyata.
                                    </p>
                                </div>
                            @endif
                        </div>
                    @elseif($order->isPaid())
                        <div class="pt-2">
                            <a href="{{ route('orders.ticket', $order) }}"
                               class="w-full inline-flex items-center justify-center py-3.5 px-5 rounded-xl font-heading font-bold text-sm text-white bg-brand-primary hover:bg-brand-primary/90 transition-colors shadow-soft">
                                <i class="fa-solid fa-ticket mr-2"></i>
                                Buka E-Ticket
                            </a>
                        </div>
                    @else
                        <div class="pt-2">
                            <a href="{{ route('orders.create') }}"
                               class="w-full inline-flex items-center justify-center py-3.5 px-5 rounded-xl font-heading font-bold text-sm text-white bg-brand-primary hover:bg-brand-primary/90 transition-colors shadow-soft">
                                Pesan Ulang Tiket
                            </a>
                        </div>
                    @endif

                    <div class="pt-4 border-t border-brand-border text-center">
                        <a href="{{ route('orders.index') }}" class="text-xs text-brand-muted hover:text-brand-dark font-medium">
                            &larr; Kembali ke Riwayat Pesanan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Midtrans Snap JS Integration -->
    @if($order->isPendingPayment() && !empty($snapData['snap_token']))
        <script src="{{ $snapJs }}" data-client-key="{{ $clientKey }}"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const payButton = document.getElementById('pay-button');
                if (payButton) {
                    payButton.onclick = function () {
                        @if(!empty($snapData['is_mock']))
                            // If running on local mock without live network key
                            if (confirm('Anda berada di mode sandbox. Lanjutkan simulasi pembayaran otomatis?')) {
                                const form = document.createElement('form');
                                form.method = 'POST';
                                form.action = '{{ route('orders.simulate-payment', $order) }}';
                                const tokenInput = document.createElement('input');
                                tokenInput.type = 'hidden';
                                tokenInput.name = '_token';
                                tokenInput.value = '{{ csrf_token() }}';
                                form.appendChild(tokenInput);
                                document.body.appendChild(form);
                                form.submit();
                            }
                        @else
                            if (typeof snap !== 'undefined') {
                                snap.pay('{{ $snapData['snap_token'] }}', {
                                    onSuccess: function (result) {
                                        window.location.href = "{{ route('orders.payment-finish', $order) }}";
                                    },
                                    onPending: function (result) {
                                        window.location.href = "{{ route('orders.payment-finish', $order) }}";
                                    },
                                    onError: function (result) {
                                        alert('Pembayaran gagal atau dibatalkan.');
                                        window.location.reload();
                                    },
                                    onClose: function () {
                                        // User closed popup
                                    }
                                });
                            } else {
                                alert('Midtrans Snap SDK gagal dimuat. Silakan periksa koneksi internet atau gunakan simulasi sandbox.');
                            }
                        @endif
                    };
                }
            });

            function expiryCountdown(expiresAt) {
                return {
                    target: new Date(expiresAt).getTime(),
                    timeLeft: '',
                    init() {
                        this.update();
                        setInterval(() => this.update(), 1000);
                    },
                    update() {
                        const now = new Date().getTime();
                        const diff = this.target - now;
                        if (diff <= 0) {
                            this.timeLeft = 'Kedaluwarsa';
                            return;
                        }
                        const m = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
                        const s = Math.floor((diff % (1000 * 60)) / 1000);
                        this.timeLeft = `${m}m ${s < 10 ? '0' : ''}${s}d`;
                    }
                };
            }
        </script>
    @endif
</x-app-layout>
