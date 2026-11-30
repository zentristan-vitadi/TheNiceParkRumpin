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
                            <!-- Button Bayar Sekarang - opens payment modal -->
                            <button type="button"
                                    id="pay-button"
                                    class="w-full inline-flex items-center justify-center py-3.5 px-5 rounded-xl font-heading font-bold text-sm text-brand-ink bg-brand-accent hover:bg-brand-accent-dark transition-all duration-200 shadow-sm active:scale-95 cursor-pointer">
                                <i class="fa-solid fa-lock mr-2 text-xs"></i>
                                Bayar Sekarang
                            </button>

                            <!-- Manual status refresh for Midtrans sandbox/real payments -->
                            <button type="button"
                                    id="check-status-btn"
                                    onclick="manualCheckStatus()"
                                    class="w-full inline-flex items-center justify-center py-2.5 px-5 rounded-xl font-semibold text-xs text-brand-primary bg-brand-tertiary hover:bg-brand-tertiary/80 border border-brand-secondary/30 transition-all duration-200 active:scale-95 cursor-pointer">
                                <i class="fa-solid fa-rotate mr-2"></i>
                                Sudah Bayar? Cek Status
                            </button>
                            <p class="text-[10px] text-center text-brand-muted">
                                Klik tombol di atas setelah menyelesaikan pembayaran di aplikasi/bank kamu.
                            </p>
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

    <!-- Payment Modal (Midtrans Snap style with QRIS + Virtual Account) -->
    @if($order->isPendingPayment() && !empty($snapData['snap_token']))
        @if(empty($snapData['is_mock']))
        {{-- Real Midtrans: load Snap SDK and invoke snap.pay() --}}
        <script src="{{ $snapJs }}" data-client-key="{{ $clientKey }}"></script>
        @endif

        {{-- ===== PAYMENT MODAL ===== --}}
        <div id="payment-modal"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 hidden"
             role="dialog" aria-modal="true" aria-label="Modal Pembayaran">

            {{-- Backdrop --}}
            <div id="modal-backdrop"
                 class="absolute inset-0 bg-black/60 backdrop-blur-sm"
                 onclick="closePaymentModal()"></div>

            {{-- Panel --}}
            <div class="relative w-full max-w-md bg-white rounded-3xl shadow-2xl overflow-hidden flex flex-col max-h-[90vh]">

                {{-- Header --}}
                <div class="bg-brand-primary px-6 py-5 flex items-center justify-between shrink-0">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-full bg-white/20 flex items-center justify-center">
                            <i class="fa-solid fa-shield-halved text-white text-sm"></i>
                        </div>
                        <div>
                            <div class="text-white font-heading font-bold text-sm leading-tight">The Nice Park Rumpin</div>
                            <div class="text-white/70 text-[11px] font-mono">{{ $order->booking_code }}</div>
                        </div>
                    </div>
                    <button onclick="closePaymentModal()"
                            class="w-8 h-8 rounded-full bg-white/20 hover:bg-white/30 flex items-center justify-center text-white transition-colors"
                            aria-label="Tutup modal">
                        <i class="fa-solid fa-xmark text-sm"></i>
                    </button>
                </div>

                {{-- Amount Badge --}}
                <div class="bg-emerald-50 border-b border-emerald-100 px-6 py-3 flex items-center justify-between">
                    <span class="text-xs text-emerald-800 font-semibold">Total Pembayaran</span>
                    <span class="font-heading font-extrabold text-lg text-brand-primary">
                        Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                    </span>
                </div>

                {{-- Tabs --}}
                <div class="flex border-b border-brand-border shrink-0" role="tablist">
                    <button id="tab-qris"
                            role="tab" aria-selected="true" aria-controls="panel-qris"
                            onclick="switchTab('qris')"
                            class="flex-1 py-3 text-xs font-bold flex items-center justify-center gap-1.5 border-b-2 border-brand-primary text-brand-primary transition-colors">
                        <i class="fa-solid fa-qrcode"></i>
                        QRIS / GoPay / DANA
                    </button>
                    <button id="tab-va"
                            role="tab" aria-selected="false" aria-controls="panel-va"
                            onclick="switchTab('va')"
                            class="flex-1 py-3 text-xs font-bold flex items-center justify-center gap-1.5 border-b-2 border-transparent text-brand-muted hover:text-brand-dark transition-colors">
                        <i class="fa-solid fa-building-columns"></i>
                        Virtual Account
                    </button>
                </div>

                {{-- Scrollable content --}}
                <div class="overflow-y-auto flex-1">

                    {{-- ---- QRIS TAB ---- --}}
                    <div id="panel-qris" role="tabpanel" aria-labelledby="tab-qris" class="p-6 space-y-5">

                        <p class="text-xs text-brand-muted text-center leading-relaxed">
                            Pindai QR Code ini menggunakan <strong>GoPay, OVO, Dana, ShopeePay, BCA Mobile, LinkAja</strong>, atau kamera HP Anda.
                        </p>

                        {{-- QR Code --}}
                        <div class="flex flex-col items-center">
                            <div class="p-3 rounded-2xl border-2 border-brand-border bg-white shadow-soft inline-block">
                                {{-- Primary: QR server API (needs internet). Falls back to img-error -> SVG fallback --}}
                                <img id="qr-img"
                                     src="https://api.qrserver.com/v1/create-qr-code/?size=220x220&margin=10&data={{ urlencode(route('orders.qris-pay', $order)) }}"
                                     alt="QRIS Payment QR Code"
                                     width="220" height="220"
                                     class="rounded-xl"
                                     onerror="this.onerror=null; this.src='https://chart.googleapis.com/chart?cht=qr&chs=220x220&chl={{ urlencode(route('orders.qris-pay', $order)) }}&choe=UTF-8'; this.onerror=function(){this.style.display='none';document.getElementById('qr-fallback').style.display='flex';}">
                                <div id="qr-fallback"
                                     class="hidden w-[220px] h-[220px] flex-col items-center justify-center gap-2 rounded-xl bg-gray-50 border border-dashed border-gray-300 text-center p-4">
                                    <i class="fa-solid fa-qrcode text-3xl text-brand-muted"></i>
                                    <p class="text-[11px] text-brand-muted">QR tidak dapat dimuat.<br>Gunakan tombol di bawah.</p>
                                </div>
                            </div>

                            {{-- Live polling indicator --}}
                            <div id="polling-indicator" class="mt-3 flex items-center gap-2 text-[11px] text-brand-muted">
                                <span class="relative flex h-2 w-2">
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                                </span>
                                Menunggu konfirmasi pembayaran...
                            </div>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="space-y-2">
                            {{-- Open mobile payment page in new tab --}}
                            <a href="{{ route('orders.qris-pay', $order) }}"
                               target="_blank"
                               class="w-full inline-flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl text-xs font-bold text-brand-primary bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 transition-colors">
                                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                Buka Simulasi Pembayaran di Tab Baru
                            </a>

                            @if(!config('midtrans.is_production') || ($snapData['is_mock'] ?? false))
                            {{-- 1-click instant sandbox pay --}}
                            <form action="{{ route('orders.qris-pay.submit', $order) }}" method="POST">
                                @csrf
                                <input type="hidden" name="channel" value="qris_sandbox">
                                <button type="submit"
                                        class="w-full inline-flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl text-xs font-bold text-amber-800 bg-amber-50 hover:bg-amber-100 border border-amber-200 transition-colors">
                                    <i class="fa-solid fa-bolt text-amber-500"></i>
                                    Simulasi Bayar 1-Klik (Sandbox)
                                </button>
                            </form>
                            @endif
                        </div>

                        <p class="text-[10px] text-center text-brand-muted">
                            Layar ini akan <strong>otomatis berpindah ke E-Ticket</strong> segera setelah pembayaran terdeteksi.
                        </p>
                    </div>

                    {{-- ---- VIRTUAL ACCOUNT TAB ---- --}}
                    <div id="panel-va" role="tabpanel" aria-labelledby="tab-va" class="p-6 space-y-4 hidden">

                        <p class="text-xs text-brand-muted leading-relaxed">
                            Transfer ke salah satu rekening Virtual Account di bawah ini. Pembayaran akan dikonfirmasi otomatis dalam hitungan detik.
                        </p>

                        {{-- VA Options --}}
                        @php
                            $vaOptions = [
                                ['bank' => 'BCA',     'icon' => 'fa-solid fa-b',           'color' => 'blue',   'number' => '8801' . str_pad($order->id, 8, '0', STR_PAD_LEFT), 'channel' => 'bca_va'],
                                ['bank' => 'Mandiri', 'icon' => 'fa-solid fa-m',            'color' => 'yellow', 'number' => '7001' . str_pad($order->id, 8, '0', STR_PAD_LEFT), 'channel' => 'mandiri_va'],
                                ['bank' => 'BRI',     'icon' => 'fa-solid fa-building-columns', 'color' => 'sky','number' => '0088' . str_pad($order->id, 8, '0', STR_PAD_LEFT), 'channel' => 'bri_va'],
                            ];
                        @endphp

                        @foreach($vaOptions as $va)
                        <div class="rounded-2xl border border-brand-border p-4 space-y-2">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <span class="text-xs font-bold text-brand-dark">Virtual Account {{ $va['bank'] }}</span>
                                </div>
                                <span class="text-[10px] px-2 py-0.5 rounded-full bg-blue-50 text-blue-700 font-semibold">Transfer</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <code class="flex-1 text-sm font-mono font-bold text-brand-primary bg-emerald-50 rounded-lg px-3 py-2 tracking-widest select-all">
                                    {{ $va['number'] }}
                                </code>
                                <button onclick="copyVA('{{ $va['number'] }}', this)"
                                        class="shrink-0 w-9 h-9 rounded-lg bg-brand-primary/10 hover:bg-brand-primary/20 text-brand-primary flex items-center justify-center transition-colors"
                                        title="Salin nomor VA">
                                    <i class="fa-regular fa-copy text-sm"></i>
                                </button>
                            </div>
                            @if(!config('midtrans.is_production') || ($snapData['is_mock'] ?? false))
                            <form action="{{ route('orders.qris-pay.submit', $order) }}" method="POST">
                                @csrf
                                <input type="hidden" name="channel" value="{{ $va['channel'] }}">
                                <button type="submit"
                                        class="w-full text-[11px] font-bold py-1.5 px-3 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 transition-colors flex items-center justify-center gap-1.5">
                                    <i class="fa-solid fa-bolt text-amber-500 text-[10px]"></i>
                                    Simulasi Bayar {{ $va['bank'] }} (Sandbox)
                                </button>
                            </form>
                            @endif
                        </div>
                        @endforeach

                        @if(!config('midtrans.is_production') || ($snapData['is_mock'] ?? false))
                        <p class="text-[10px] text-center text-brand-muted pt-1">
                            Pembayaran akan terdeteksi otomatis. Layar akan berpindah ke E-Ticket.
                        </p>
                        @endif
                    </div>

                </div>{{-- end scrollable --}}

                {{-- Paid Overlay (shown by polling) --}}
                <div id="paid-overlay"
                     class="absolute inset-0 bg-white/95 hidden flex-col items-center justify-center gap-4 rounded-3xl z-10">
                    <div class="w-16 h-16 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center shadow-soft border-4 border-white">
                        <i class="fa-solid fa-check text-2xl"></i>
                    </div>
                    <div class="text-center">
                        <p class="font-heading font-bold text-lg text-brand-dark">Pembayaran Dikonfirmasi!</p>
                        <p class="text-xs text-brand-muted mt-1">Mengalihkan ke E-Ticket...</p>
                    </div>
                    <div class="w-8 h-8 border-2 border-brand-primary border-t-transparent rounded-full animate-spin"></div>
                </div>

            </div>{{-- end panel --}}
        </div>{{-- end modal --}}

        <script>
        // ============================================================
        //  MODAL OPEN / CLOSE
        // ============================================================
        const modal   = document.getElementById('payment-modal');
        const overlay = document.getElementById('paid-overlay');

        function openPaymentModal() {
            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
            startPolling();
        }

        function closePaymentModal() {
            modal.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
            stopPolling();
        }

        // ============================================================
        //  TAB SWITCHING
        // ============================================================
        function switchTab(tab) {
            const isQris = tab === 'qris';

            document.getElementById('panel-qris').classList.toggle('hidden', !isQris);
            document.getElementById('panel-va').classList.toggle('hidden', isQris);

            const tQris = document.getElementById('tab-qris');
            const tVa   = document.getElementById('tab-va');

            tQris.classList.toggle('border-brand-primary', isQris);
            tQris.classList.toggle('text-brand-primary',   isQris);
            tQris.classList.toggle('border-transparent',   !isQris);
            tQris.classList.toggle('text-brand-muted',     !isQris);
            tQris.setAttribute('aria-selected', isQris);

            tVa.classList.toggle('border-brand-primary', !isQris);
            tVa.classList.toggle('text-brand-primary',   !isQris);
            tVa.classList.toggle('border-transparent',   isQris);
            tVa.classList.toggle('text-brand-muted',     isQris);
            tVa.setAttribute('aria-selected', !isQris);
        }

        // ============================================================
        //  COPY VA NUMBER
        // ============================================================
        function copyVA(number, btn) {
            navigator.clipboard.writeText(number).then(function() {
                const icon = btn.querySelector('i');
                icon.className = 'fa-solid fa-check text-sm text-emerald-600';
                setTimeout(function() {
                    icon.className = 'fa-regular fa-copy text-sm';
                }, 2000);
            });
        }

        // ============================================================
        //  LIVE STATUS POLLING
        // ============================================================
        let pollingTimer = null;

        function startPolling() {
            if (pollingTimer) { return; }
            pollingTimer = setInterval(checkPaymentStatus, 1500);
        }

        function stopPolling() {
            if (pollingTimer) {
                clearInterval(pollingTimer);
                pollingTimer = null;
            }
        }

        function checkPaymentStatus() {
            fetch('{{ route('orders.status', $order) }}', {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(function(res) { return res.json(); })
            .then(function(data) {
                if (data.is_paid) {
                    stopPolling();
                    // Show paid overlay inside modal
                    overlay.classList.remove('hidden');
                    overlay.classList.add('flex');
                    // Redirect after a short celebration
                    setTimeout(function() {
                        window.location.href = data.redirect_url;
                    }, 1800);
                }
            })
            .catch(function() { /* ignore network errors, keep polling */ });
        }

        // ============================================================
        //  MANUAL STATUS CHECK (for real Midtrans sandbox payments)
        // ============================================================
        function manualCheckStatus() {
            const btn = document.getElementById('check-status-btn');
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-2"></i>Mengecek Status...';
            }

            fetch('{{ route('orders.status', $order) }}', {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(function(res) { return res.json(); })
            .then(function(data) {
                if (data.is_paid) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Pembayaran Dikonfirmasi!',
                        text: 'Pembayaran berhasil. Mengalihkan ke E-Ticket...',
                        confirmButtonColor: '#1E6B3B',
                        timer: 2000,
                        timerProgressBar: true,
                        showConfirmButton: false,
                    }).then(function() {
                        window.location.href = data.redirect_url;
                    });
                } else {
                    Swal.fire({
                        icon: 'info',
                        title: 'Pembayaran Belum Terkonfirmasi',
                        text: 'Status pembayaran masih "' + data.status_label + '". Pastikan kamu sudah menyelesaikan pembayaran di aplikasi/bank, lalu coba lagi.',
                        confirmButtonColor: '#1E6B3B',
                        confirmButtonText: 'OK',
                    }).then(function() {
                        if (btn) {
                            btn.disabled = false;
                            btn.innerHTML = '<i class="fa-solid fa-rotate mr-2"></i>Sudah Bayar? Cek Status';
                        }
                    });
                }
            })
            .catch(function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Koneksi Gagal',
                    text: 'Tidak dapat terhubung ke server. Coba refresh halaman.',
                    confirmButtonColor: '#1E6B3B',
                });
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fa-solid fa-rotate mr-2"></i>Sudah Bayar? Cek Status';
                }
            });
        }

        // ============================================================
        //  PAY BUTTON WIRE-UP
        // ============================================================
        document.addEventListener('DOMContentLoaded', function () {
            const payButton = document.getElementById('pay-button');
            if (!payButton) { return; }

            payButton.onclick = function () {
                @if(!empty($snapData['is_mock']))
                    // Sandbox / local env → show our interactive payment modal
                    openPaymentModal();
                @else
                    // Production: try real Snap first, fall back to our modal
                    if (typeof snap !== 'undefined') {
                        snap.pay('{{ $snapData['snap_token'] }}', {
                            onSuccess: function () {
                                window.location.href = '{{ route('orders.payment-finish', $order) }}';
                            },
                            onPending: function () {
                                window.location.href = '{{ route('orders.payment-finish', $order) }}';
                            },
                            onError: function () {
                                openPaymentModal();
                            },
                            onClose: function () {
                                fetch('{{ route('orders.status', $order) }}', {
                                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                                })
                                .then(function(res) { return res.json(); })
                                .then(function(data) {
                                    if (data.is_paid) {
                                        Swal.fire({
                                            icon: 'success',
                                            title: 'Pembayaran Dikonfirmasi!',
                                            text: 'Pembayaran berhasil. Mengalihkan ke E-Ticket...',
                                            confirmButtonColor: '#1E6B3B',
                                            timer: 1800,
                                            timerProgressBar: true,
                                            showConfirmButton: false,
                                        }).then(function() {
                                            window.location.href = data.redirect_url;
                                        });
                                    }
                                })
                                .catch(function() {});
                            }
                        });
                    } else {
                        // Snap SDK failed to load, fall back to our modal
                        openPaymentModal();
                    }
                @endif
            };
        });

        // ============================================================
        //  EXPIRY COUNTDOWN (Alpine data fn used by x-data above)
        // ============================================================
        function expiryCountdown(expiresAt) {
            return {
                target: new Date(expiresAt).getTime(),
                timeLeft: '',
                init() {
                    this.update();
                    setInterval(() => this.update(), 1000);
                },
                update() {
                    const now  = new Date().getTime();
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
