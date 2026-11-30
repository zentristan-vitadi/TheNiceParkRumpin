<x-app-layout>
    <div class="py-12 bg-brand-light min-h-screen">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Breadcrumbs -->
            <div class="mb-6 flex items-center justify-between">
                <a href="{{ route('school-requests.index') }}"
                   class="inline-flex items-center gap-2 text-sm text-brand-muted hover:text-brand-primary transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Kembali ke Daftar Pengajuan
                </a>
                <div class="text-xs text-brand-muted">
                    Diajukan pada: {{ $schoolRequest->created_at->translatedFormat('d F Y, H:i') }} WIB
                </div>
            </div>

            <!-- Status Banner -->
            @if ($schoolRequest->isPending())
                <div class="mb-8 p-6 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 shadow-soft-sm">
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h3 class="font-heading font-bold text-base text-amber-900">Pengajuan Sedang Dalam Peninjauan</h3>
                            <p class="text-sm text-amber-800 mt-1">
                                Tim operasional The Nice Park Rumpin sedang memverifikasi surat resmi dan ketersediaan kuota pada tanggal kunjungan yang Anda ajukan. Anda masih dapat mengubah rincian atau membatalkan pengajuan ini selama status masih menunggu.
                            </p>
                            <div class="mt-4 flex flex-wrap gap-3">
                                <a href="{{ route('school-requests.edit', $schoolRequest) }}"
                                   class="px-4 py-2 bg-white border border-amber-300 hover:bg-amber-100 text-amber-900 text-xs font-semibold rounded-xl transition-colors">
                                    Ubah Pengajuan
                                </a>
                                <form action="{{ route('school-requests.destroy', $schoolRequest) }}" method="POST"
                                      id="cancel-school-request-{{ $schoolRequest->id }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button"
                                            onclick="Swal.fire({
                                                icon: 'warning',
                                                title: 'Batalkan Pengajuan?',
                                                html: 'Pengajuan rombongan sekolah ini akan dibatalkan dan <strong>dihapus permanen</strong>.',
                                                showCancelButton: true,
                                                confirmButtonColor: '#dc2626',
                                                cancelButtonColor: '#6b7280',
                                                confirmButtonText: 'Ya, Batalkan',
                                                cancelButtonText: 'Kembali',
                                                reverseButtons: true,
                                                focusCancel: true,
                                            }).then((result) => { if (result.isConfirmed) document.getElementById('cancel-school-request-{{ $schoolRequest->id }}').submit(); })"
                                            class="px-4 py-2 bg-rose-50 border border-rose-200 hover:bg-rose-100 text-rose-700 text-xs font-semibold rounded-xl transition-colors">
                                        Batalkan Pengajuan
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @elseif ($schoolRequest->isApproved())
                <div class="mb-8 p-6 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 shadow-soft-sm">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-heading font-bold text-base text-emerald-900">Pengajuan Telah Disetujui!</h3>
                                <p class="text-sm text-emerald-800 mt-1">
                                    Pengajuan rombongan Anda telah disetujui oleh tim operasional. Tagihan pemesanan telah diterbitkan dan menunggu proses pembayaran.
                                </p>
                                @if ($schoolRequest->order)
                                    <div class="mt-2 text-xs text-emerald-700 font-medium">
                                        Kode Booking: <span class="font-mono font-bold">{{ $schoolRequest->order->booking_code }}</span> • Batas Waktu Bayar: {{ $schoolRequest->order->expires_at->translatedFormat('d M Y, H:i') }} WIB
                                    </div>
                                @endif
                            </div>
                        </div>
                        @if ($schoolRequest->order)
                            <div class="shrink-0">
                                <a href="{{ route('orders.show', $schoolRequest->order) }}"
                                   class="inline-flex items-center gap-2 px-6 py-3 bg-brand-primary hover:bg-brand-primary/90 text-white font-bold text-sm rounded-xl shadow-soft transition-all">
                                    <span>Lanjut ke Pembayaran</span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                    </svg>
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            @elseif ($schoolRequest->isRejected())
                <div class="mb-8 p-6 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 shadow-soft-sm">
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-full bg-rose-100 text-rose-700 flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-heading font-bold text-base text-rose-900">Pengajuan Rombongan Ditolak</h3>
                            <div class="mt-2 p-3 bg-white/80 rounded-xl border border-rose-200 text-xs text-rose-800">
                                <span class="font-bold">Alasan Penolakan:</span>
                                <p class="mt-1 leading-relaxed">{{ $schoolRequest->rejection_reason ?? 'Tidak ada catatan tambahan.' }}</p>
                            </div>
                            <div class="mt-3 text-xs text-rose-700">
                                Ditinjau pada: {{ $schoolRequest->reviewed_at?->translatedFormat('d F Y, H:i') }} WIB
                            </div>
                            <div class="mt-4">
                                <a href="{{ route('school-requests.create', ['package_id' => $schoolRequest->school_package_id]) }}"
                                   class="inline-flex items-center gap-2 px-4 py-2 bg-brand-primary hover:bg-brand-primary/90 text-white text-xs font-semibold rounded-xl transition-colors">
                                    Ajukan Ulang dengan Penyesuaian
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Main Content Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Left 2 Cols: Details & Participants -->
                <div class="lg:col-span-2 space-y-8">
                    <!-- School & Visit Information -->
                    <div class="bg-white rounded-2xl border border-brand-border p-6 shadow-soft-sm">
                        <div class="flex items-center justify-between mb-4 pb-3 border-b border-brand-border">
                            <h2 class="font-heading text-lg font-bold text-brand-dark">Detail Sekolah & Rencana Kunjungan</h2>
                            <x-status-badge :status="$schoolRequest->status" />
                        </div>

                        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                            <div>
                                <dt class="text-xs text-brand-muted uppercase font-semibold">Nama Sekolah</dt>
                                <dd class="text-base font-bold text-brand-dark mt-0.5">{{ $schoolRequest->school_name }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs text-brand-muted uppercase font-semibold">Tanggal Kunjungan</dt>
                                <dd class="text-base font-bold text-brand-primary mt-0.5">
                                    {{ \Carbon\Carbon::parse($schoolRequest->visit_date)->translatedFormat('l, d F Y') }}
                                </dd>
                            </div>
                            <div>
                                <dt class="text-xs text-brand-muted uppercase font-semibold">Penanggung Jawab (PIC)</dt>
                                <dd class="font-medium text-brand-dark mt-0.5">{{ $schoolRequest->pic_name }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs text-brand-muted uppercase font-semibold">No. Telepon / WhatsApp</dt>
                                <dd class="font-medium text-brand-dark mt-0.5">{{ $schoolRequest->pic_phone }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs text-brand-muted uppercase font-semibold">Dokumen Surat Resmi</dt>
                                <dd class="mt-1">
                                    <a href="{{ route('school-requests.letter', $schoolRequest) }}"
                                       class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gray-100 hover:bg-gray-200 text-brand-dark text-xs font-semibold rounded-lg transition-colors">
                                        <svg class="w-4 h-4 text-brand-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                        </svg>
                                        Unduh Surat Pengajuan
                                    </a>
                                </dd>
                            </div>
                            <div>
                                <dt class="text-xs text-brand-muted uppercase font-semibold">Total Peserta Terdaftar</dt>
                                <dd class="font-bold text-brand-dark text-base mt-0.5">
                                    {{ $schoolRequest->participant_count }} Orang
                                </dd>
                            </div>
                        </dl>
                    </div>

                    <!-- Participant List Table -->
                    <div class="bg-white rounded-2xl border border-brand-border p-6 shadow-soft-sm"
                         x-data="{ search: '' }">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4 pb-3 border-b border-brand-border">
                            <div>
                                <h2 class="font-heading text-lg font-bold text-brand-dark">Daftar Peserta Rombongan</h2>
                                <p class="text-xs text-brand-muted">Total {{ count($schoolRequest->participants ?? []) }} peserta telah tervalidasi</p>
                            </div>
                            <div>
                                <input type="text" x-model="search" placeholder="Cari nama peserta..."
                                       class="text-xs rounded-xl border-gray-200 focus:border-brand-primary focus:ring-brand-primary py-2 px-3 w-48">
                            </div>
                        </div>

                        <div class="overflow-x-auto max-h-96 border border-brand-border rounded-xl">
                            <table class="w-full text-left text-xs">
                                <thead class="bg-gray-50 border-b border-brand-border text-brand-muted uppercase font-semibold tracking-wider sticky top-0">
                                    <tr>
                                        <th class="px-4 py-2.5 w-16">No</th>
                                        <th class="px-4 py-2.5">Nama Lengkap</th>
                                        <th class="px-4 py-2.5 w-32">Peran</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-brand-border">
                                    @foreach ($schoolRequest->participants ?? [] as $p)
                                        <tr x-show="!search || '{{ strtolower($p['name'] ?? '') }}'.includes(search.toLowerCase())"
                                            class="hover:bg-gray-50 transition-colors">
                                            <td class="px-4 py-2 text-brand-muted">{{ $p['no'] ?? $loop->iteration }}</td>
                                            <td class="px-4 py-2 font-medium text-brand-dark">{{ $p['name'] ?? '-' }}</td>
                                            <td class="px-4 py-2">
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium {{ ($p['role'] ?? '') === 'Guru' ? 'bg-purple-50 text-purple-700' : (($p['role'] ?? '') === 'Pendamping' ? 'bg-amber-50 text-amber-700' : 'bg-blue-50 text-blue-700') }}">
                                                    {{ $p['role'] ?? 'Siswa' }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Right Col: Package & Pricing Summary -->
                <div class="space-y-6">
                    <div class="bg-white rounded-2xl border border-brand-border p-6 shadow-soft-sm sticky top-24">
                        <h3 class="font-heading text-base font-bold text-brand-dark mb-4 pb-3 border-b border-brand-border">
                            Paket yang Dipilih
                        </h3>

                        <div class="mb-4">
                            <div class="text-base font-extrabold text-brand-dark">{{ $schoolRequest->package->name }}</div>
                            <div class="text-xs text-brand-muted mt-1 leading-relaxed">{{ $schoolRequest->package->description }}</div>
                        </div>

                        @if (!empty($schoolRequest->package->inclusions))
                            <div class="mb-6 pt-4 border-t border-gray-100">
                                <div class="text-xs font-semibold text-brand-dark mb-2">Fasilitas Termasuk:</div>
                                <ul class="space-y-1.5 text-xs text-brand-muted">
                                    @foreach ($schoolRequest->package->inclusions as $inc)
                                        <li class="flex items-start gap-1.5">
                                            <svg class="w-4 h-4 text-brand-primary shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                            <span>{{ $inc }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <!-- Calculation Breakdown -->
                        <div class="pt-4 border-t border-brand-border space-y-2 text-xs">
                            <div class="flex justify-between text-brand-muted">
                                <span>Harga per Peserta</span>
                                <span class="font-semibold text-brand-dark">Rp {{ number_format($schoolRequest->package->price_per_person, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-brand-muted">
                                <span>Jumlah Peserta</span>
                                <span class="font-semibold text-brand-dark">{{ $schoolRequest->participant_count }} Orang</span>
                            </div>
                            <div class="pt-3 border-t border-brand-border flex justify-between items-baseline">
                                <span class="font-heading font-bold text-brand-dark text-sm">Estimasi Total Biaya</span>
                                <span class="font-heading font-extrabold text-brand-primary text-lg">
                                    Rp {{ number_format($schoolRequest->participant_count * $schoolRequest->package->price_per_person, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>

                        @if ($schoolRequest->isApproved() && $schoolRequest->order)
                            <div class="mt-6">
                                <a href="{{ route('orders.show', $schoolRequest->order) }}"
                                   class="w-full inline-flex justify-center items-center gap-2 px-5 py-3 bg-brand-primary hover:bg-brand-primary/90 text-white font-bold text-sm rounded-xl shadow-soft transition-all">
                                    Lihat Tagihan & Bayar
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
