<x-admin-layout>
    <x-slot name="header">
        Pengajuan Rombongan Sekolah
    </x-slot>

    <!-- Header Actions & Summary Cards -->
    <div class="mb-6 grid grid-cols-1 sm:grid-cols-4 gap-4">
        <a href="{{ route('admin.school-requests.index') }}"
           class="p-4 rounded-2xl bg-white border {{ !$status ? 'border-brand-primary ring-2 ring-brand-primary/20 shadow-soft-sm' : 'border-brand-border' }} transition-all">
            <div class="text-xs font-semibold text-brand-muted uppercase">Semua Pengajuan</div>
            <div class="text-2xl font-extrabold text-brand-dark mt-1">{{ $stats['all'] }}</div>
        </a>

        <a href="{{ route('admin.school-requests.index', ['status' => 'menunggu']) }}"
           class="p-4 rounded-2xl bg-white border {{ $status === 'menunggu' ? 'border-amber-500 ring-2 ring-amber-500/20 shadow-soft-sm' : 'border-brand-border' }} transition-all">
            <div class="flex items-center justify-between">
                <div class="text-xs font-semibold text-amber-700 uppercase">Menunggu Tinjauan</div>
                @if ($stats['pending'] > 0)
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500 animate-ping"></span>
                @endif
            </div>
            <div class="text-2xl font-extrabold text-amber-800 mt-1">{{ $stats['pending'] }}</div>
        </a>

        <a href="{{ route('admin.school-requests.index', ['status' => 'disetujui']) }}"
           class="p-4 rounded-2xl bg-white border {{ $status === 'disetujui' ? 'border-brand-primary ring-2 ring-brand-primary/20 shadow-soft-sm' : 'border-brand-border' }} transition-all">
            <div class="text-xs font-semibold text-brand-primary uppercase">Disetujui</div>
            <div class="text-2xl font-extrabold text-brand-dark mt-1">{{ $stats['approved'] }}</div>
        </a>

        <a href="{{ route('admin.school-requests.index', ['status' => 'ditolak']) }}"
           class="p-4 rounded-2xl bg-white border {{ $status === 'ditolak' ? 'border-rose-500 ring-2 ring-rose-500/20 shadow-soft-sm' : 'border-brand-border' }} transition-all">
            <div class="text-xs font-semibold text-rose-700 uppercase">Ditolak</div>
            <div class="text-2xl font-extrabold text-rose-800 mt-1">{{ $stats['rejected'] }}</div>
        </a>
    </div>

    <!-- Filters & Search Bar -->
    <div class="bg-white rounded-2xl border border-brand-border p-4 mb-6 shadow-soft-sm">
        <form action="{{ route('admin.school-requests.index') }}" method="GET" class="flex flex-col sm:flex-row gap-4 items-center justify-between">
            @if ($status)
                <input type="hidden" name="status" value="{{ $status }}">
            @endif

            <div class="relative w-full sm:w-96">
                <input type="text" name="search" value="{{ $search }}"
                       placeholder="Cari nama sekolah, PIC, atau no. telp..."
                       class="w-full pl-10 pr-4 py-2 text-xs rounded-xl border-gray-200 focus:border-brand-primary focus:ring-brand-primary">
                <svg class="w-4 h-4 text-brand-muted absolute left-3.5 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </div>

            <div class="flex items-center gap-2 w-full sm:w-auto justify-end">
                @if ($search || $status)
                    <a href="{{ route('admin.school-requests.index') }}"
                       class="px-4 py-2 text-xs font-medium text-brand-muted hover:text-brand-dark">
                        Reset Filter
                    </a>
                @endif
                <button type="submit"
                        class="px-5 py-2 bg-brand-primary hover:bg-brand-primary/90 text-white text-xs font-bold rounded-xl transition-all">
                    Terapkan
                </button>
            </div>
        </form>
    </div>

    <!-- Table Card -->
    <div class="bg-white rounded-2xl border border-brand-border shadow-soft-sm overflow-hidden">
        @if ($requests->isEmpty())
            <div class="py-16 text-center text-brand-muted text-sm">
                Tidak ada data pengajuan rombongan sekolah yang sesuai filter.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-50 border-b border-brand-border text-xs font-semibold uppercase tracking-wider text-brand-muted">
                        <tr>
                            <th class="px-6 py-4">ID & Tanggal Pengajuan</th>
                            <th class="px-6 py-4">Sekolah & Koordinator</th>
                            <th class="px-6 py-4">Paket Edukasi</th>
                            <th class="px-6 py-4">Tgl Kunjungan</th>
                            <th class="px-6 py-4">Peserta</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-brand-border">
                        @foreach ($requests as $req)
                            <tr class="hover:bg-gray-50/80 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="font-mono text-xs font-bold text-brand-dark">#REQ-{{ str_pad($req->id, 5, '0', STR_PAD_LEFT) }}</div>
                                    <div class="text-[11px] text-brand-muted mt-0.5">{{ $req->created_at->format('d/m/Y H:i') }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-brand-dark text-sm">{{ $req->school_name }}</div>
                                    <div class="text-xs text-brand-muted mt-0.5">
                                        PIC: {{ $req->pic_name }} • {{ $req->pic_phone }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="font-medium text-brand-dark text-xs">{{ $req->package->name }}</div>
                                    <div class="text-[11px] text-brand-muted">
                                        Rp {{ number_format($req->package->price_per_person, 0, ',', '.') }}/org
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap font-medium text-xs text-brand-dark">
                                    {{ \Carbon\Carbon::parse($req->visit_date)->translatedFormat('d M Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-800">
                                        {{ $req->participant_count }} Orang
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <x-status-badge :status="$req->status" />
                                </td>
                                <td class="px-6 py-4 text-right whitespace-nowrap">
                                    <a href="{{ route('admin.school-requests.show', $req) }}"
                                       class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-brand-primary text-white text-xs font-semibold rounded-lg hover:bg-brand-primary/90 transition-colors shadow-soft-sm">
                                        <span>Tinjau</span>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                        </svg>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($requests->hasPages())
                <div class="p-4 border-t border-brand-border">
                    {{ $requests->links() }}
                </div>
            @endif
        @endif
    </div>
</x-admin-layout>
