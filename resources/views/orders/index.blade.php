<x-app-layout>
    <x-slot name="title">
        Riwayat Pesanan Saya - The Nice Park Rumpin
    </x-slot>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-16">
        <!-- Header -->
        <div class="mb-10 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-brand-tertiary text-brand-primary inline-block mb-2">
                    Akun Pelanggan
                </span>
                <h1 class="font-heading font-extrabold text-2xl sm:text-4xl text-brand-dark">
                    Riwayat Pesanan Saya
                </h1>
                <p class="text-sm text-brand-muted mt-1">
                    Daftar seluruh tiket umum dan paket kunjungan yang telah Anda pesan.
                </p>
            </div>

            <a href="{{ route('tickets.index') }}"
               class="inline-flex items-center gap-2 px-5 py-3 rounded-xl font-heading font-bold text-xs text-brand-ink bg-brand-accent hover:bg-brand-accent-dark transition-all duration-200 shadow-sm self-start sm:self-auto">
                <i class="fa-solid fa-plus text-xs"></i>
                <span>Pesan Tiket Baru</span>
            </a>
        </div>

        <!-- Orders Table -->
        <div class="bg-white rounded-3xl border border-brand-border shadow-soft-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-brand-tertiary/50 text-xs font-semibold text-brand-muted uppercase border-b border-brand-border">
                            <th class="px-6 py-4">Kode Booking</th>
                            <th class="px-6 py-4">Tgl. Kunjungan</th>
                            <th class="px-6 py-4">Jenis</th>
                            <th class="px-6 py-4">Total Biaya</th>
                            <th class="px-6 py-4 text-center">Status</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-brand-border">
                        @forelse($orders as $order)
                            <tr class="hover:bg-gray-50/80 transition-colors">
                                <td class="px-6 py-4 font-mono font-semibold text-xs text-brand-dark">
                                    <a href="{{ route('orders.show', $order) }}" class="text-brand-primary hover:underline">
                                        {{ $order->booking_code }}
                                    </a>
                                </td>
                                <td class="px-6 py-4 text-xs text-brand-dark whitespace-nowrap">
                                    {{ $order->visit_date->format('d M Y') }}
                                </td>
                                <td class="px-6 py-4 text-xs whitespace-nowrap">
                                    <span class="px-2.5 py-1 rounded-md text-[11px] font-medium {{ $order->isGeneral() ? 'bg-gray-100 text-brand-dark' : 'bg-brand-tertiary text-brand-primary font-semibold' }}">
                                        {{ $order->isGeneral() ? 'Tiket Umum' : 'Rombongan Sekolah' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 font-heading font-bold text-brand-dark whitespace-nowrap">
                                    Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-center whitespace-nowrap">
                                    <x-status-badge :status="$order->status" />
                                </td>
                                <td class="px-6 py-4 text-right whitespace-nowrap">
                                    @if($order->isPaid())
                                        <a href="{{ route('orders.ticket', $order) }}"
                                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-brand-primary text-white hover:bg-brand-primary/90 transition-colors shadow-soft-sm">
                                            <i class="fa-solid fa-ticket text-[10px]"></i>
                                            <span>Buka Tiket</span>
                                        </a>
                                    @elseif($order->isPendingPayment() && Carbon\Carbon::now()->lessThanOrEqualTo($order->expires_at))
                                        <a href="{{ route('orders.checkout', $order) }}"
                                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-brand-accent text-brand-ink hover:bg-brand-accent-dark transition-colors shadow-sm">
                                            <span>Bayar</span>
                                            <i class="fa-solid fa-arrow-right text-[10px]"></i>
                                        </a>
                                    @else
                                        <a href="{{ route('orders.show', $order) }}"
                                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium text-brand-primary hover:bg-brand-tertiary transition-colors">
                                            <span>Detail</span>
                                            <i class="fa-solid fa-chevron-right text-[10px]"></i>
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-sm text-brand-muted">
                                    <i class="fa-solid fa-receipt text-3xl text-gray-300 block mb-3"></i>
                                    Anda belum memiliki riwayat pemesanan tiket.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($orders->hasPages())
                <div class="px-6 py-4 border-t border-brand-border">
                    {{ $orders->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
