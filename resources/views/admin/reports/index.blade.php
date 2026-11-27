<x-admin-layout>
    <x-slot name="header">
        Laporan Keuangan Bulanan
    </x-slot>

    @php
        $periodCarbon = \Carbon\Carbon::createFromDate($selectedYear, $selectedMonth, 1);
        $periodName = $periodCarbon->translatedFormat('F Y');
    @endphp

    <!-- Top Action Bar: Filters & Export Button -->
    <div class="mb-8 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <!-- Month & Year Selector -->
        <form action="{{ route('admin.reports.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
            <div class="flex items-center gap-2">
                <label for="month" class="text-xs font-semibold text-brand-dark uppercase">Bulan:</label>
                <select id="month" name="month" class="text-xs rounded-xl border-gray-200 py-2 pl-3 pr-8 focus:border-brand-primary focus:ring-brand-primary">
                    @for($m = 1; $m <= 12; $m++)
                        @php
                            $mCarbon = \Carbon\Carbon::create(null, $m, 1);
                        @endphp
                        <option value="{{ $m }}" {{ $selectedMonth === $m ? 'selected' : '' }}>
                            {{ $mCarbon->translatedFormat('F') }}
                        </option>
                    @endfor
                </select>
            </div>

            <div class="flex items-center gap-2">
                <label for="year" class="text-xs font-semibold text-brand-dark uppercase">Tahun:</label>
                <select id="year" name="year" class="text-xs rounded-xl border-gray-200 py-2 pl-3 pr-8 focus:border-brand-primary focus:ring-brand-primary">
                    @for($y = 2024; $y <= 2028; $y++)
                        <option value="{{ $y }}" {{ $selectedYear === $y ? 'selected' : '' }}>
                            {{ $y }}
                        </option>
                    @endfor
                </select>
            </div>

            <button type="submit"
                    class="px-5 py-2 bg-brand-primary hover:bg-brand-primary/90 text-white text-xs font-bold rounded-xl shadow-soft-sm transition-colors">
                Tampilkan
            </button>
        </form>

        <!-- CSV Export Button -->
        <div>
            <a href="{{ route('admin.reports.export', ['month' => $selectedMonth, 'year' => $selectedYear]) }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold rounded-xl shadow-soft transition-colors">
                <i class="fa-solid fa-file-csv text-sm"></i>
                <span>Unduh Laporan CSV ({{ $periodName }})</span>
            </a>
        </div>
    </div>

    <!-- Primary Executive Financial Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <!-- Total Pendapatan Bersih -->
        <div class="p-5 rounded-2xl bg-white border border-brand-border shadow-soft-sm">
            <span class="text-[11px] font-semibold text-brand-primary uppercase tracking-wider block">Total Pendapatan Bersih</span>
            <div class="text-2xl font-extrabold text-brand-dark mt-1">
                Rp {{ number_format($totalRevenue, 0, ',', '.') }}
            </div>
            <div class="mt-2 text-xs text-brand-muted">
                Berdasarkan {{ $totalOrders }} transaksi lunas di {{ $periodName }}
            </div>
        </div>

        <!-- Subtotal Kotor & Diskon -->
        <div class="p-5 rounded-2xl bg-white border border-brand-border shadow-soft-sm">
            <span class="text-[11px] font-semibold text-brand-muted uppercase tracking-wider block">Subtotal &amp; Diskon</span>
            <div class="text-xl font-bold text-brand-dark mt-1">
                Rp {{ number_format($totalSubtotal, 0, ',', '.') }}
            </div>
            <div class="mt-2 text-xs text-rose-600 font-medium">
                Potongan Promo: -Rp {{ number_format($totalDiscount, 0, ',', '.') }}
            </div>
        </div>

        <!-- Total Tiket Terjual (Berbayar vs Bonus) -->
        <div class="p-5 rounded-2xl bg-white border border-brand-border shadow-soft-sm">
            <span class="text-[11px] font-semibold text-brand-dark uppercase tracking-wider block">Volume Tiket Terjual</span>
            <div class="text-2xl font-extrabold text-brand-dark mt-1">
                {{ number_format($paidTicketsCount) }}
                <span class="text-xs font-normal text-brand-muted">Tiket Berbayar</span>
            </div>
            <div class="mt-2 text-xs text-brand-primary font-medium">
                + {{ number_format($bonusTicketsCount) }} Tiket Gratis (Promo)
            </div>
        </div>

        <!-- Fast Lane Revenue -->
        <div class="p-5 rounded-2xl bg-amber-50/60 border border-amber-200 shadow-soft-sm">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold text-amber-800 uppercase tracking-wider block">Akses Fast Lane</span>
                <i class="fa-solid fa-bolt text-amber-500 text-xs"></i>
            </div>
            <div class="text-2xl font-extrabold text-amber-900 mt-1">
                {{ number_format($fastLaneCount) }}
                <span class="text-xs font-normal text-amber-800">Akses</span>
            </div>
            <div class="mt-2 text-xs text-amber-800 font-medium">
                Pendapatan FL: Rp {{ number_format($fastLaneRevenue, 0, ',', '.') }}
            </div>
        </div>
    </div>

    <!-- Category Revenue Comparison -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
        <div class="p-5 rounded-2xl bg-white border border-brand-border shadow-soft-sm flex items-center justify-between">
            <div>
                <span class="text-xs uppercase font-semibold text-brand-muted">Pendapatan Tiket Umum (Reguler/Keluarga)</span>
                <div class="text-2xl font-extrabold text-brand-dark mt-1">
                    Rp {{ number_format($generalRevenue, 0, ',', '.') }}
                </div>
                <div class="text-xs text-brand-muted mt-1">{{ $generalCount }} Transaksi Lunas</div>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-brand-tertiary text-brand-primary flex items-center justify-center text-xl">
                <i class="fa-solid fa-ticket"></i>
            </div>
        </div>

        <div class="p-5 rounded-2xl bg-white border border-brand-border shadow-soft-sm flex items-center justify-between">
            <div>
                <span class="text-xs uppercase font-semibold text-brand-muted">Pendapatan Paket Rombongan Sekolah</span>
                <div class="text-2xl font-extrabold text-brand-dark mt-1">
                    Rp {{ number_format($schoolRevenue, 0, ',', '.') }}
                </div>
                <div class="text-xs text-brand-muted mt-1">{{ $schoolCount }} Transaksi Rombongan Lunas</div>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-brand-tertiary text-brand-primary flex items-center justify-center text-xl">
                <i class="fa-solid fa-graduation-cap"></i>
            </div>
        </div>
    </div>

    <!-- Section 1: Item-level Breakdown Table -->
    <div class="bg-white rounded-2xl border border-brand-border shadow-soft-sm p-6 mb-8">
        <h3 class="font-heading font-bold text-base text-brand-dark mb-4 pb-3 border-b border-brand-border">
            Rekapitulasi Penjualan per Jenis Tiket &amp; Paket ({{ $periodName }})
        </h3>

        @if(empty($itemBreakdown))
            <div class="py-8 text-center text-brand-muted text-xs">
                Belum ada data penjualan tiket pada periode bulan yang dipilih.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-gray-50 border-b border-brand-border text-brand-muted uppercase font-semibold tracking-wider">
                        <tr>
                            <th class="px-4 py-3">Nama Tiket / Paket</th>
                            <th class="px-4 py-3 text-center">Tiket Berbayar</th>
                            <th class="px-4 py-3 text-center">Tiket Bonus Promo</th>
                            <th class="px-4 py-3 text-center">Akses Fast Lane</th>
                            <th class="px-4 py-3 text-right">Total Pendapatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-brand-border">
                        @foreach($itemBreakdown as $row)
                            <tr class="hover:bg-gray-50/80 transition-colors">
                                <td class="px-4 py-3 font-bold text-brand-dark text-sm">{{ $row['name'] }}</td>
                                <td class="px-4 py-3 text-center font-semibold text-brand-dark">{{ number_format($row['paid_qty']) }}</td>
                                <td class="px-4 py-3 text-center text-brand-primary font-semibold">
                                    {{ $row['bonus_qty'] > 0 ? '+'.number_format($row['bonus_qty']) : '-' }}
                                </td>
                                <td class="px-4 py-3 text-center text-amber-700 font-semibold">
                                    {{ $row['fast_lane_qty'] > 0 ? number_format($row['fast_lane_qty']) : '-' }}
                                </td>
                                <td class="px-4 py-3 text-right font-extrabold text-brand-dark text-sm">
                                    Rp {{ number_format($row['total_revenue'], 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <!-- Section 2: Full Transaction Details Table -->
    <div class="bg-white rounded-2xl border border-brand-border shadow-soft-sm p-6">
        <div class="flex items-center justify-between mb-4 pb-3 border-b border-brand-border">
            <div>
                <h3 class="font-heading font-bold text-base text-brand-dark">
                    Daftar Seluruh Transaksi Lunas
                </h3>
                <p class="text-xs text-brand-muted mt-0.5">Semua pesanan yang dibayar pada {{ $periodName }}</p>
            </div>
            <span class="text-xs px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 font-bold">
                {{ $totalOrders }} Transaksi
            </span>
        </div>

        @if($orders->isEmpty())
            <div class="py-12 text-center text-brand-muted text-sm">
                <i class="fa-solid fa-receipt text-3xl text-gray-300 block mb-2"></i>
                Tidak ada riwayat transaksi pembayaran pada bulan {{ $periodName }}.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-gray-50 border-b border-brand-border text-brand-muted uppercase font-semibold tracking-wider">
                        <tr>
                            <th class="px-4 py-3">Waktu Bayar</th>
                            <th class="px-4 py-3">Kode Booking</th>
                            <th class="px-4 py-3">Pemesan</th>
                            <th class="px-4 py-3">Kategori</th>
                            <th class="px-4 py-3 text-center">Pengunjung</th>
                            <th class="px-4 py-3 text-right">Subtotal</th>
                            <th class="px-4 py-3 text-right">Diskon</th>
                            <th class="px-4 py-3 text-right">Total Bayar</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-brand-border">
                        @foreach($orders as $ord)
                            @php
                                $totalVis = $ord->totalVisitors();
                                $fastLane = (int) $ord->items->sum('fast_lane_qty');
                            @endphp
                            <tr class="hover:bg-gray-50/80 transition-colors">
                                <td class="px-4 py-3 text-brand-dark whitespace-nowrap">
                                    {{ $ord->paid_at->translatedFormat('d/m/Y H:i') }} WIB
                                </td>
                                <td class="px-4 py-3 font-mono font-bold text-brand-primary whitespace-nowrap">
                                    <a href="{{ route('admin.orders.show', $ord) }}" class="hover:underline">
                                        {{ $ord->booking_code }}
                                    </a>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="font-bold text-brand-dark">{{ $ord->user->name }}</div>
                                    <div class="text-[10px] text-brand-muted">{{ $ord->user->email }}</div>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    @if($ord->isSchool() && $ord->schoolRequest)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-emerald-100 text-emerald-800">
                                            {{ $ord->schoolRequest->school_name }}
                                        </span>
                                    @else
                                        <span class="text-brand-dark font-medium">Umum</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-center whitespace-nowrap">
                                    <span class="font-bold text-brand-dark">{{ $totalVis }} Org</span>
                                    @if($fastLane > 0)
                                        <div class="text-[10px] text-amber-600 font-semibold mt-0.5">
                                            +{{ $fastLane }} FL
                                        </div>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right text-brand-muted whitespace-nowrap">
                                    Rp {{ number_format($ord->subtotal, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 text-right text-rose-600 font-medium whitespace-nowrap">
                                    {{ $ord->discount_amount > 0 ? '-Rp '.number_format($ord->discount_amount, 0, ',', '.') : '-' }}
                                </td>
                                <td class="px-4 py-3 text-right font-extrabold text-brand-dark whitespace-nowrap">
                                    Rp {{ number_format($ord->total_amount, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <a href="{{ route('admin.orders.show', $ord) }}"
                                       class="px-2.5 py-1 bg-gray-100 hover:bg-brand-primary hover:text-white text-brand-dark text-xs font-semibold rounded-lg transition-colors">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="border-t-2 border-brand-border bg-gray-50/50 font-bold text-xs">
                            <td colspan="7" class="px-4 py-3 text-right uppercase tracking-wider text-brand-dark">
                                Total Keseluruhan ({{ $periodName }}):
                            </td>
                            <td class="px-4 py-3 text-right font-extrabold text-brand-primary text-sm whitespace-nowrap">
                                Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                            </td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        @endif
    </div>
</x-admin-layout>
