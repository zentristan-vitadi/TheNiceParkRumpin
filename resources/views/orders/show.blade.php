<x-app-layout>
    <x-slot name="title">
        Detail Pesanan: {{ $order->booking_code }} - The Nice Park Rumpin
    </x-slot>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-16">
        <!-- Breadcrumbs -->
        <nav class="flex items-center gap-2 text-xs text-brand-muted mb-8">
            <a href="{{ url('/') }}" class="hover:text-brand-primary">Beranda</a>
            <span>/</span>
            <a href="{{ route('orders.index') }}" class="hover:text-brand-primary">Pesanan Saya</a>
            <span>/</span>
            <span class="text-brand-ink font-medium">{{ $order->booking_code }}</span>
        </nav>

        <!-- Header -->
        <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-brand-tertiary text-brand-primary inline-block mb-2">
                    {{ $order->isGeneral() ? 'Tiket Umum' : 'Paket Rombongan Sekolah' }}
                </span>
                <h1 class="font-heading font-extrabold text-2xl sm:text-3xl text-brand-dark">
                    Detail Pesanan {{ $order->booking_code }}
                </h1>
                <p class="text-xs text-brand-muted mt-1">
                    Tanggal Pemesanan: {{ $order->created_at->format('d M Y, H:i') }} WIB
                </p>
            </div>

            <div>
                <x-status-badge :status="$order->status" />
            </div>
        </div>

        <div class="bg-white rounded-3xl border border-brand-border p-6 sm:p-8 shadow-soft-sm space-y-8">
            <!-- Summary Info -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 pb-6 border-b border-brand-border text-xs">
                <div>
                    <span class="text-brand-muted block">Tanggal Kunjungan</span>
                    <span class="font-semibold text-brand-dark text-sm block mt-0.5">
                        {{ $order->visit_date->format('l, d F Y') }}
                    </span>
                </div>
                <div>
                    <span class="text-brand-muted block">Status Pemakaian Tiket</span>
                    <span class="font-semibold text-sm block mt-0.5 {{ $order->isUsed() ? 'text-brand-muted' : 'text-brand-primary' }}">
                        {{ $order->isUsed() ? 'Sudah Digunakan pada ' . $order->used_at->format('d M Y H:i') : 'Belum Digunakan' }}
                    </span>
                </div>
                <div>
                    <span class="text-brand-muted block">Status Pembayaran</span>
                    <span class="font-semibold text-sm block mt-0.5 {{ $order->isPaid() ? 'text-brand-primary' : 'text-[#7A5C00]' }}">
                        {{ $order->status->label() }}
                    </span>
                </div>
            </div>

            <!-- Items List -->
            <div>
                <h2 class="font-heading font-bold text-base text-brand-dark mb-4">
                    Rincian Item Tiket
                </h2>

                <div class="divide-y divide-brand-border">
                    @foreach($order->items as $item)
                        <div class="py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <div>
                                <div class="flex items-center gap-2">
                                    <p class="font-semibold text-sm text-brand-dark">{{ $item->item_name }}</p>
                                    @if($item->is_bonus)
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-brand-tertiary text-brand-primary">BONUS PROMO</span>
                                    @endif
                                </div>
                                <p class="text-xs text-brand-muted mt-0.5">
                                    {{ $item->quantity }} x Rp {{ number_format($item->unit_price, 0, ',', '.') }}
                                </p>
                                @if($item->fast_lane_qty > 0)
                                    <div class="flex items-center gap-1.5 mt-1 text-[11px] text-brand-primary">
                                        <i class="fa-solid fa-bolt text-[10px]"></i>
                                        <span>Fast Lane: {{ $item->fast_lane_qty }} tiket (+Rp {{ number_format($item->fast_lane_price * $item->fast_lane_qty, 0, ',', '.') }})</span>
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

            <!-- Pricing Breakdown -->
            <div class="pt-6 border-t border-brand-border space-y-2 text-xs">
                <div class="flex justify-between items-center text-brand-muted">
                    <span>Subtotal</span>
                    <span class="font-semibold text-brand-dark">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                </div>

                @if($order->discount_amount > 0)
                    <div class="flex justify-between items-center text-brand-primary font-medium">
                        <span>Potongan Diskon ({{ $order->discount->name ?? 'Promo' }})</span>
                        <span>-Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</span>
                    </div>
                @endif

                <div class="pt-3 border-t border-brand-border flex justify-between items-baseline text-sm">
                    <span class="font-heading font-bold text-brand-dark">Total Biaya</span>
                    <span class="font-heading font-extrabold text-2xl text-brand-primary">
                        Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                    </span>
                </div>
            </div>

            <!-- Actions Footer -->
            <div class="pt-6 border-t border-brand-border flex flex-col sm:flex-row items-center justify-between gap-4">
                <a href="{{ route('orders.index') }}" class="text-xs text-brand-muted hover:text-brand-dark font-medium">
                    &larr; Kembali ke Daftar Pesanan
                </a>

                @if($order->isPaid())
                    <a href="{{ route('orders.ticket', $order) }}"
                       class="inline-flex items-center gap-2 px-6 py-3 rounded-xl font-heading font-bold text-xs text-white bg-brand-primary hover:bg-brand-primary/90 transition-all duration-200 shadow-soft">
                        <i class="fa-solid fa-ticket text-xs"></i>
                        <span>Buka E-Ticket Masuk</span>
                    </a>
                @elseif($order->isPendingPayment() && Carbon\Carbon::now()->lessThanOrEqualTo($order->expires_at))
                    <a href="{{ route('orders.checkout', $order) }}"
                       class="inline-flex items-center gap-2 px-6 py-3 rounded-xl font-heading font-bold text-xs text-brand-ink bg-brand-accent hover:bg-brand-accent-dark transition-all duration-200 shadow-sm">
                        <span>Lanjut ke Pembayaran</span>
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </a>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
