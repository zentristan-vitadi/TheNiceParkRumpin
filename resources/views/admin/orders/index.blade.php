<x-admin-layout>
    <x-slot name="header">
        Operasional Pesanan & Validasi Gerbang
    </x-slot>

    <!-- Operational Stat Summary Cards -->
    <div class="mb-6 grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="p-4 rounded-2xl bg-white border border-brand-border shadow-soft-sm">
            <div class="text-[11px] font-semibold text-brand-muted uppercase tracking-wider">Total Pesanan</div>
            <div class="text-2xl font-extrabold text-brand-dark mt-1">{{ number_format($stats['total_orders']) }}</div>
        </div>

        <div class="p-4 rounded-2xl bg-white border border-brand-border shadow-soft-sm">
            <div class="text-[11px] font-semibold text-brand-primary uppercase tracking-wider">Pesanan Lunas</div>
            <div class="text-2xl font-extrabold text-brand-dark mt-1">{{ number_format($stats['paid_orders']) }}</div>
        </div>

        <div class="p-4 rounded-2xl bg-white border border-brand-border shadow-soft-sm">
            <div class="text-[11px] font-semibold text-amber-700 uppercase tracking-wider">Kunjungan Hari Ini</div>
            <div class="text-2xl font-extrabold text-amber-900 mt-1">{{ number_format($stats['today_visits']) }}</div>
        </div>

        <div class="p-4 rounded-2xl bg-white border border-emerald-300 bg-emerald-50/40 shadow-soft-sm">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold text-emerald-800 uppercase tracking-wider">Check-in Hari Ini</span>
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
            </div>
            <div class="text-2xl font-extrabold text-emerald-900 mt-1">{{ number_format($stats['today_checked_in']) }}</div>
        </div>
    </div>

    <!-- Quick Barcode / Booking Code Scanner Card -->
    <div class="bg-gradient-to-r from-brand-primary to-brand-primary-dark rounded-2xl p-6 text-white mb-6 shadow-soft">
        <div class="max-w-2xl">
            <div class="flex items-center gap-2 mb-2">
                <i class="fa-solid fa-barcode text-brand-secondary text-lg"></i>
                <h2 class="font-heading font-extrabold text-lg text-white">Scanner / Check-in Gerbang Cepat</h2>
            </div>
            <p class="text-xs text-white/80 mb-4 leading-relaxed">
                Arahkan barcode scanner fisik atau ketik kode booking (misal: <code>NPR-20261126-XXXXXX</code>) untuk membuka rincian tiket atau langsung memvalidasi check-in pengunjung.
            </p>

            <form action="{{ route('admin.orders.quick-scan') }}" method="POST" class="flex flex-col sm:flex-row gap-3">
                @csrf
                <div class="relative flex-1">
                    <input type="text" name="booking_code" required autofocus
                           placeholder="Scan barcode atau masukkan kode booking..."
                           class="w-full uppercase font-mono font-bold text-brand-dark text-sm pl-4 pr-10 py-3 rounded-xl border-0 focus:ring-2 focus:ring-brand-secondary placeholder:normal-case placeholder:font-normal placeholder:text-gray-400">
                    <i class="fa-solid fa-qrcode absolute right-3.5 top-3.5 text-gray-400 text-lg pointer-events-none"></i>
                </div>

                <div class="flex items-center gap-2">
                    <button type="submit" name="action" value="show"
                            class="px-5 py-3 bg-white hover:bg-gray-100 text-brand-dark text-xs font-bold rounded-xl shadow-sm transition-colors whitespace-nowrap">
                        Lihat Tiket
                    </button>
                    <button type="submit" name="action" value="validate"
                            class="px-5 py-3 bg-brand-secondary hover:bg-brand-secondary-dark text-brand-ink text-xs font-bold rounded-xl shadow-sm transition-colors whitespace-nowrap">
                        <i class="fa-solid fa-check mr-1.5"></i>
                        Langsung Check-in
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Flash Alerts -->
    @if(session('success'))
        <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-start gap-3">
            <i class="fa-solid fa-circle-check text-emerald-600 mt-0.5 text-base shrink-0"></i>
            <div>
                <p class="font-semibold">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm flex items-start gap-3">
            <i class="fa-solid fa-triangle-exclamation text-rose-600 mt-0.5 text-base shrink-0"></i>
            <div>
                <p class="font-semibold">{{ session('error') }}</p>
            </div>
        </div>
    @endif

    <!-- Filters & Search Toolbar -->
    <div class="bg-white rounded-2xl border border-brand-border p-4 mb-6 shadow-soft-sm">
        <form action="{{ route('admin.orders.index') }}" method="GET" class="flex flex-col lg:flex-row gap-3 items-center justify-between">
            <div class="flex flex-col sm:flex-row gap-2 w-full lg:w-auto flex-1">
                <!-- Search text input -->
                <div class="relative flex-1 sm:max-w-xs">
                    <input type="text" name="search" value="{{ $search }}"
                           placeholder="Cari kode booking, nama, email..."
                           class="w-full text-xs rounded-xl border-gray-200 pl-9 pr-3 py-2 focus:border-brand-primary focus:ring-brand-primary">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-2.5 text-gray-400 text-xs"></i>
                </div>

                <!-- Status Filter -->
                <select name="status" class="text-xs rounded-xl border-gray-200 py-2 focus:border-brand-primary focus:ring-brand-primary">
                    <option value="">Semua Status Bayar</option>
                    <option value="lunas" {{ $status === 'lunas' ? 'selected' : '' }}>Lunas</option>
                    <option value="menunggu_pembayaran" {{ $status === 'menunggu_pembayaran' ? 'selected' : '' }}>Menunggu Bayar</option>
                    <option value="kedaluwarsa" {{ $status === 'kedaluwarsa' ? 'selected' : '' }}>Kedaluwarsa</option>
                    <option value="dibatalkan" {{ $status === 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                </select>

                <!-- Usage Filter -->
                <select name="usage" class="text-xs rounded-xl border-gray-200 py-2 focus:border-brand-primary focus:ring-brand-primary">
                    <option value="">Semua Pemakaian</option>
                    <option value="belum_digunakan" {{ $usage === 'belum_digunakan' ? 'selected' : '' }}>Belum Digunakan</option>
                    <option value="sudah_digunakan" {{ $usage === 'sudah_digunakan' ? 'selected' : '' }}>Sudah Digunakan</option>
                </select>

                <!-- Type Filter -->
                <select name="type" class="text-xs rounded-xl border-gray-200 py-2 focus:border-brand-primary focus:ring-brand-primary">
                    <option value="">Semua Kategori</option>
                    <option value="general" {{ $type === 'general' ? 'selected' : '' }}>Tiket Umum</option>
                    <option value="school" {{ $type === 'school' ? 'selected' : '' }}>Paket Sekolah</option>
                </select>

                <!-- Date Filter -->
                <select name="date" class="text-xs rounded-xl border-gray-200 py-2 focus:border-brand-primary focus:ring-brand-primary">
                    <option value="">Semua Tanggal</option>
                    <option value="today" {{ $dateFilter === 'today' ? 'selected' : '' }}>Kunjungan Hari Ini</option>
                </select>
            </div>

            <div class="flex items-center gap-2 w-full lg:w-auto justify-end">
                @if($search || $status || $usage || $type || $dateFilter)
                    <a href="{{ route('admin.orders.index') }}"
                       class="px-3 py-2 text-xs text-brand-muted hover:text-brand-dark font-medium">
                        Reset Filter
                    </a>
                @endif
                <button type="submit"
                        class="px-5 py-2 bg-brand-primary hover:bg-brand-primary/90 text-white text-xs font-bold rounded-xl shadow-soft-sm transition-colors">
                    Terapkan Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Orders Table Card -->
    <div class="bg-white rounded-2xl border border-brand-border shadow-soft-sm overflow-hidden">
        @if($orders->isEmpty())
            <div class="py-16 text-center text-brand-muted text-sm">
                <i class="fa-solid fa-receipt text-3xl text-gray-300 block mb-2"></i>
                Tidak ada data pesanan yang sesuai dengan kriteria filter.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-50 border-b border-brand-border text-xs font-semibold uppercase tracking-wider text-brand-muted">
                        <tr>
                            <th class="px-6 py-4">Kode Booking</th>
                            <th class="px-6 py-4">Pemesan & Kategori</th>
                            <th class="px-6 py-4">Tgl Kunjungan</th>
                            <th class="px-6 py-4 text-center">Pengunjung</th>
                            <th class="px-6 py-4">Total Biaya</th>
                            <th class="px-6 py-4">Status Bayar</th>
                            <th class="px-6 py-4">Status Gerbang</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-brand-border">
                        @foreach($orders as $ord)
                            @php
                                $isToday = $ord->visit_date->isToday();
                                $totalVis = $ord->totalVisitors();
                                $fastLane = (int) $ord->items->sum('fast_lane_qty');
                            @endphp
                            <tr class="hover:bg-gray-50/80 transition-colors {{ $isToday ? 'bg-amber-50/30' : '' }}">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <a href="{{ route('admin.orders.show', $ord) }}"
                                       class="font-mono text-xs font-extrabold text-brand-primary hover:underline block">
                                        {{ $ord->booking_code }}
                                    </a>
                                    <span class="text-[10px] text-brand-muted block mt-0.5">
                                        {{ $ord->created_at->format('d/m/Y H:i') }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-brand-dark text-xs">{{ $ord->user->name }}</div>
                                    <div class="text-[11px] text-brand-muted mt-0.5">
                                        @if($ord->isSchool() && $ord->schoolRequest)
                                            <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-semibold bg-emerald-100 text-emerald-800">
                                                {{ $ord->schoolRequest->school_name }}
                                            </span>
                                        @else
                                            <span>Umum</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-xs">
                                    <span class="font-medium {{ $isToday ? 'text-amber-800 font-bold' : 'text-brand-dark' }}">
                                        {{ $ord->visit_date->translatedFormat('d M Y') }}
                                    </span>
                                    @if($isToday)
                                        <span class="ml-1 px-1.5 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800">Hari Ini</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-center whitespace-nowrap text-xs">
                                    <span class="font-bold text-brand-dark">{{ $totalVis }} Org</span>
                                    @if($fastLane > 0)
                                        <div class="text-[10px] text-amber-600 font-semibold mt-0.5">
                                            <i class="fa-solid fa-bolt text-[9px]"></i> {{ $fastLane }} Fast Lane
                                        </div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap font-bold text-xs text-brand-dark">
                                    Rp {{ number_format($ord->total_amount, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <x-status-badge :status="$ord->status" />
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-xs">
                                    @if($ord->isUsed())
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-gray-100 text-gray-700">
                                            <span class="w-1.5 h-1.5 rounded-full bg-gray-500"></span>
                                            Sudah Masuk
                                        </span>
                                    @else
                                        @if($ord->isPaid())
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                                Siap Masuk
                                            </span>
                                        @else
                                            <span class="text-brand-muted text-[11px]">Belum Lunas</span>
                                        @endif
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right whitespace-nowrap">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.orders.show', $ord) }}"
                                           class="px-3 py-1.5 bg-gray-100 hover:bg-brand-primary hover:text-white text-brand-dark text-xs font-semibold rounded-lg transition-colors">
                                            Detail & Scan
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($orders->hasPages())
                <div class="p-4 border-t border-brand-border">
                    {{ $orders->links() }}
                </div>
            @endif
        @endif
    </div>
</x-admin-layout>
