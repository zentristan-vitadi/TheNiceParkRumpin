<x-admin-layout>
    <x-slot name="header">
        Dashboard
    </x-slot>

    <!-- Metrics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        <!-- Pesanan Hari Ini -->
        <div class="bg-white p-5 rounded-2xl border border-brand-border shadow-soft-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-brand-muted uppercase tracking-wider">Pesanan Hari Ini</p>
                    <p class="mt-2 text-2xl font-bold font-heading text-brand-ink">{{ number_format($ordersTodayCount, 0, ',', '.') }}</p>
                </div>
                <div class="w-11 h-11 rounded-xl bg-brand-tertiary text-brand-primary flex items-center justify-center text-lg">
                    <i class="fa-solid fa-receipt"></i>
                </div>
            </div>
            <div class="mt-3 flex items-center text-xs text-brand-muted">
                <span>Total pesanan dibuat hari ini</span>
            </div>
        </div>

        <!-- Pembayaran Menunggu -->
        <div class="bg-white p-5 rounded-2xl border border-brand-border shadow-soft-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-brand-muted uppercase tracking-wider">Menunggu Bayar</p>
                    <p class="mt-2 text-2xl font-bold font-heading text-[#7A5C00]">{{ number_format($pendingPaymentsCount, 0, ',', '.') }}</p>
                </div>
                <div class="w-11 h-11 rounded-xl bg-[#FFF6D6] text-[#7A5C00] flex items-center justify-center text-lg">
                    <i class="fa-solid fa-clock"></i>
                </div>
            </div>
            <div class="mt-3 flex items-center text-xs text-brand-muted">
                <span>Pesanan belum diselesaikan</span>
            </div>
        </div>

        @if(auth()->user()->isAdmin())
        <!-- Pendapatan Bulan Ini (Admin) -->
        <div class="bg-white p-5 rounded-2xl border border-brand-border shadow-soft-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-brand-muted uppercase tracking-wider">Pendapatan Bulan Ini</p>
                    <p class="mt-2 text-2xl font-bold font-heading text-brand-primary">Rp {{ number_format($monthlyRevenue, 0, ',', '.') }}</p>
                </div>
                <div class="w-11 h-11 rounded-xl bg-brand-tertiary text-brand-primary flex items-center justify-center text-lg">
                    <i class="fa-solid fa-wallet"></i>
                </div>
            </div>
            <div class="mt-3 flex items-center text-xs text-brand-muted">
                <span>Order lunas di bulan {{ Carbon\Carbon::now()->translatedFormat('F Y') }}</span>
            </div>
        </div>
        @else
        <!-- Check-in Gerbang Hari Ini (Staff) -->
        <div class="bg-white p-5 rounded-2xl border border-brand-border shadow-soft-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-brand-muted uppercase tracking-wider">Check-in Hari Ini</p>
                    <p class="mt-2 text-2xl font-bold font-heading text-emerald-800">{{ number_format($todayCheckedInCount, 0, ',', '.') }}</p>
                </div>
                <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-check-to-slot"></i>
                </div>
            </div>
            <div class="mt-3 flex items-center text-xs text-brand-muted">
                <span>Tiket divalidasi masuk hari ini</span>
            </div>
        </div>
        @endif

        <!-- Pengajuan Sekolah Menunggu (Admin & Staff) -->
        <div class="bg-white p-5 rounded-2xl border border-brand-border shadow-soft-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-brand-muted uppercase tracking-wider">Pengajuan Menunggu</p>
                    <p class="mt-2 text-2xl font-bold font-heading text-amber-800">{{ number_format($pendingSchoolRequestsCount, 0, ',', '.') }}</p>
                </div>
                <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-file-signature"></i>
                </div>
            </div>
            <div class="mt-3 flex items-center text-xs text-brand-muted">
                <a href="{{ route('admin.school-requests.index', ['status' => 'menunggu']) }}" class="text-brand-primary hover:underline font-semibold">
                    Tinjau pengajuan sekolah &rarr;
                </a>
            </div>
        </div>
    </div>

    <!-- Tables Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Pesanan Terbaru -->
        <div class="bg-white rounded-2xl border border-brand-border shadow-soft-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-brand-border flex items-center justify-between">
                <h2 class="font-heading font-semibold text-base text-brand-ink">Pesanan Terbaru</h2>
                <a href="{{ route('admin.orders.index') }}" class="text-xs font-medium text-brand-primary hover:text-brand-primary-dark transition-colors">
                    Lihat Semua &rarr;
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-brand-tertiary/50 text-xs font-semibold text-brand-muted uppercase border-b border-brand-border">
                            <th class="px-5 py-3">Kode Booking</th>
                            <th class="px-5 py-3">Pemesan</th>
                            <th class="px-5 py-3">Total</th>
                            <th class="px-5 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-brand-border">
                        @forelse($recentOrders as $order)
                            <tr class="hover:bg-gray-50/80 transition-colors">
                                <td class="px-5 py-3.5 font-medium text-brand-ink font-mono text-xs">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="text-brand-primary hover:underline">
                                        {{ $order->booking_code }}
                                    </a>
                                </td>
                                <td class="px-5 py-3.5 text-brand-ink">
                                    {{ $order->user->name ?? '-' }}
                                    <span class="block text-xs text-brand-muted">{{ $order->type === 'general' ? 'Tiket Umum' : 'Paket Sekolah' }}</span>
                                </td>
                                <td class="px-5 py-3.5 font-semibold text-brand-ink">
                                    Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                </td>
                                <td class="px-5 py-3.5">
                                    <x-status-badge :status="$order->status" />
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-8 text-center text-sm text-brand-muted">
                                    Belum ada transaksi pesanan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pengajuan Sekolah Terbaru -->
        <div class="bg-white rounded-2xl border border-brand-border shadow-soft-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-brand-border flex items-center justify-between">
                <h2 class="font-heading font-semibold text-base text-brand-ink">Pengajuan Sekolah Terbaru</h2>
                <a href="{{ route('admin.school-requests.index') }}" class="text-xs font-medium text-brand-primary hover:text-brand-primary-dark transition-colors">
                    Lihat Semua &rarr;
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-brand-tertiary/50 text-xs font-semibold text-brand-muted uppercase border-b border-brand-border">
                            <th class="px-5 py-3">Sekolah</th>
                            <th class="px-5 py-3">Paket</th>
                            <th class="px-5 py-3">Peserta</th>
                            <th class="px-5 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-brand-border">
                        @forelse($recentSchoolRequests as $req)
                            <tr class="hover:bg-gray-50/80 transition-colors">
                                <td class="px-5 py-3.5 font-medium text-brand-ink">
                                    <a href="{{ route('admin.school-requests.show', $req) }}" class="text-brand-primary hover:underline">
                                        {{ $req->school_name }}
                                    </a>
                                    <span class="block text-xs text-brand-muted">Tgl: {{ $req->visit_date->format('d M Y') }}</span>
                                </td>
                                <td class="px-5 py-3.5 text-xs text-brand-ink">
                                    {{ $req->package->name ?? '-' }}
                                </td>
                                <td class="px-5 py-3.5 text-xs text-brand-ink font-semibold">
                                    {{ $req->participant_count }} orang
                                </td>
                                <td class="px-5 py-3.5">
                                    <x-status-badge :status="$req->status" />
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-8 text-center text-sm text-brand-muted">
                                    Belum ada pengajuan sekolah.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-admin-layout>
