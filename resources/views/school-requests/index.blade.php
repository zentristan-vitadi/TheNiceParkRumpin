<x-app-layout>
    <div class="py-12 bg-brand-light min-h-screen">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header Section -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
                <div>
                    <h1 class="font-heading text-2xl sm:text-3xl font-extrabold text-brand-dark">
                        Pengajuan Rombongan Sekolah
                    </h1>
                    <p class="text-sm text-brand-muted mt-1">
                        Pantau status verifikasi dan tagihan pemesanan paket edukasi rombongan sekolah Anda.
                    </p>
                </div>
                <div>
                    <a href="{{ route('school-requests.create') }}"
                       class="inline-flex items-center gap-2 px-5 py-2.5 bg-brand-primary hover:bg-brand-primary/90 text-white font-medium text-sm rounded-xl shadow-soft transition-all duration-200">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        Ajukan Rombongan Baru
                    </a>
                </div>
            </div>

            <!-- Flash Alerts -->
            @if (session('success'))
                <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-start gap-3">
                    <svg class="w-5 h-5 text-emerald-600 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm flex items-start gap-3">
                    <svg class="w-5 h-5 text-rose-600 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <!-- List Card -->
            <div class="bg-white rounded-2xl border border-brand-border shadow-soft-sm overflow-hidden">
                @if ($requests->isEmpty())
                    <div class="py-16 px-4 text-center">
                        <div class="w-16 h-16 mx-auto rounded-full bg-emerald-50 text-brand-primary flex items-center justify-center mb-4">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                        </div>
                        <h3 class="font-heading text-lg font-bold text-brand-dark mb-1">Belum Ada Pengajuan Rombongan</h3>
                        <p class="text-sm text-brand-muted max-w-md mx-auto mb-6">
                            Sekolah atau instansi Anda ingin berkunjung ke The Nice Park Rumpin? Daftarkan rombongan untuk mendapatkan fasilitas edukasi dan harga khusus.
                        </p>
                        <a href="{{ route('school-requests.create') }}"
                           class="inline-flex items-center gap-2 px-6 py-2.5 bg-brand-primary hover:bg-brand-primary/90 text-white font-medium text-sm rounded-xl shadow-soft transition-all">
                            Buat Pengajuan Sekarang
                        </a>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-gray-50 border-b border-brand-border text-xs font-semibold uppercase tracking-wider text-brand-muted">
                                <tr>
                                    <th class="px-6 py-4">Sekolah & Paket</th>
                                    <th class="px-6 py-4">Tanggal Kunjungan</th>
                                    <th class="px-6 py-4">Peserta</th>
                                    <th class="px-6 py-4">Status Pengajuan</th>
                                    <th class="px-6 py-4 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-brand-border">
                                @foreach ($requests as $req)
                                    <tr class="hover:bg-gray-50/75 transition-colors">
                                        <td class="px-6 py-4">
                                            <div class="font-semibold text-brand-dark text-base">{{ $req->school_name }}</div>
                                            <div class="text-xs text-brand-muted mt-0.5">
                                                {{ $req->package->name }} • PIC: {{ $req->pic_name }} ({{ $req->pic_phone }})
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-brand-dark font-medium whitespace-nowrap">
                                            {{ \Carbon\Carbon::parse($req->visit_date)->translatedFormat('l, d F Y') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-800">
                                                {{ $req->participant_count }} Peserta
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <x-status-badge :status="$req->status" />
                                        </td>
                                        <td class="px-6 py-4 text-right whitespace-nowrap">
                                            <div class="flex items-center justify-end gap-2">
                                                <a href="{{ route('school-requests.show', $req) }}"
                                                   class="px-3 py-1.5 bg-gray-100 hover:bg-brand-primary hover:text-white text-brand-dark text-xs font-medium rounded-lg transition-colors">
                                                    Lihat Detail
                                                </a>
                                                @if ($req->isApproved() && $req->order)
                                                    <a href="{{ route('orders.show', $req->order) }}"
                                                       class="px-3 py-1.5 bg-brand-primary text-white text-xs font-medium rounded-lg hover:bg-brand-primary/90 transition-colors shadow-soft-sm">
                                                        Bayar Tiket
                                                    </a>
                                                @endif
                                            </div>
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
        </div>
    </div>
</x-app-layout>
