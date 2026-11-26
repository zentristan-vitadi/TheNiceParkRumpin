<x-admin-layout>
    <x-slot name="header">
        Tinjauan Pengajuan Rombongan
    </x-slot>

    <div x-data="{ showApproveModal: false, showRejectModal: false }">
        <!-- Back Navigation & Top Bar -->
        <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.school-requests.index') }}"
                   class="p-2 rounded-xl bg-white border border-brand-border hover:bg-gray-50 text-brand-dark transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                </a>
                <div>
                    <div class="flex items-center gap-2">
                        <h1 class="font-heading text-xl font-extrabold text-brand-dark">{{ $schoolRequest->school_name }}</h1>
                        <x-status-badge :status="$schoolRequest->status" />
                    </div>
                    <div class="text-xs text-brand-muted mt-0.5">
                        ID: #REQ-{{ str_pad($schoolRequest->id, 5, '0', STR_PAD_LEFT) }} • Diajukan oleh: {{ $schoolRequest->user->name }} ({{ $schoolRequest->user->email }})
                    </div>
                </div>
            </div>

            <!-- Action Buttons for Pending State -->
            @if ($schoolRequest->isPending())
                <div class="flex items-center gap-3">
                    <button type="button" @click="showRejectModal = true"
                            class="px-4 py-2 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold rounded-xl border border-rose-200 transition-colors">
                        Tolak Pengajuan
                    </button>
                    <button type="button" @click="showApproveModal = true"
                            class="px-5 py-2 bg-brand-primary hover:bg-brand-primary/90 text-white text-xs font-bold rounded-xl shadow-soft transition-all flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span>Setujui & Terbitkan Tagihan</span>
                    </button>
                </div>
            @endif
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

        <!-- Review Status Summary Banner -->
        @if ($schoolRequest->isApproved())
            <div class="mb-6 p-5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 shadow-soft-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <div>
                        <div class="font-bold text-sm text-emerald-900">Pengajuan Ini Telah Disetujui</div>
                        <div class="text-xs text-emerald-700 mt-0.5">
                            Ditinjau oleh: <strong>{{ $schoolRequest->reviewer?->name ?? 'Staf Operasional' }}</strong> pada {{ $schoolRequest->reviewed_at?->translatedFormat('d F Y, H:i') }} WIB
                        </div>
                    </div>
                </div>
                @if ($schoolRequest->order)
                    <div class="flex items-center gap-2">
                        <span class="text-xs text-emerald-800">Booking: <strong class="font-mono">{{ $schoolRequest->order->booking_code }}</strong></span>
                        <a href="{{ route('admin.orders.show', $schoolRequest->order) }}"
                           class="px-3 py-1.5 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold rounded-lg transition-colors">
                            Buka Detail Pesanan
                        </a>
                    </div>
                @endif
            </div>
        @elseif ($schoolRequest->isRejected())
            <div class="mb-6 p-5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 shadow-soft-sm">
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-full bg-rose-100 text-rose-700 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </div>
                    <div>
                        <div class="font-bold text-sm text-rose-900">Pengajuan Ditolak</div>
                        <div class="text-xs text-rose-700 mt-0.5">
                            Ditinjau oleh: <strong>{{ $schoolRequest->reviewer?->name ?? 'Staf Operasional' }}</strong> pada {{ $schoolRequest->reviewed_at?->translatedFormat('d F Y, H:i') }} WIB
                        </div>
                        <div class="mt-2 p-3 bg-white/80 rounded-xl border border-rose-200 text-xs text-rose-800">
                            <strong>Alasan Penolakan:</strong>
                            <p class="mt-0.5 leading-relaxed">{{ $schoolRequest->rejection_reason }}</p>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Details Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
            <!-- Left 2 Cols: School & Package Info -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Data Sekolah & Rombongan -->
                <div class="bg-white rounded-2xl border border-brand-border p-6 shadow-soft-sm">
                    <h3 class="font-heading text-base font-bold text-brand-dark mb-4 pb-3 border-b border-brand-border">
                        Informasi Sekolah & Koordinator
                    </h3>

                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        <div>
                            <dt class="text-brand-muted uppercase font-semibold">Nama Sekolah / Instansi</dt>
                            <dd class="text-sm font-bold text-brand-dark mt-0.5">{{ $schoolRequest->school_name }}</dd>
                        </div>
                        <div>
                            <dt class="text-brand-muted uppercase font-semibold">Rencana Tanggal Kunjungan</dt>
                            <dd class="text-sm font-bold text-brand-primary mt-0.5">
                                {{ \Carbon\Carbon::parse($schoolRequest->visit_date)->translatedFormat('l, d F Y') }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-brand-muted uppercase font-semibold">Nama PIC (Koordinator)</dt>
                            <dd class="text-sm font-medium text-brand-dark mt-0.5">{{ $schoolRequest->pic_name }}</dd>
                        </div>
                        <div>
                            <dt class="text-brand-muted uppercase font-semibold">No. Telepon / WhatsApp</dt>
                            <dd class="text-sm font-medium text-brand-dark mt-0.5">{{ $schoolRequest->pic_phone }}</dd>
                        </div>
                        <div>
                            <dt class="text-brand-muted uppercase font-semibold">Surat Permohonan Resmi</dt>
                            <dd class="mt-1">
                                <a href="{{ route('school-requests.letter', $schoolRequest) }}" target="_blank"
                                   class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gray-100 hover:bg-gray-200 text-brand-dark text-xs font-semibold rounded-lg transition-colors">
                                    <svg class="w-4 h-4 text-brand-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                    Unduh Surat Pengajuan (.pdf/.img)
                                </a>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-brand-muted uppercase font-semibold">Akun Pendaftar</dt>
                            <dd class="text-sm font-medium text-brand-dark mt-0.5">
                                {{ $schoolRequest->user->name }} ({{ $schoolRequest->user->email }})
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>

            <!-- Right Col: Package Calculation -->
            <div class="space-y-6">
                <div class="bg-white rounded-2xl border border-brand-border p-6 shadow-soft-sm">
                    <h3 class="font-heading text-base font-bold text-brand-dark mb-4 pb-3 border-b border-brand-border">
                        Paket Edukasi & Biaya
                    </h3>

                    <div class="mb-3">
                        <div class="text-sm font-extrabold text-brand-dark">{{ $schoolRequest->package->name }}</div>
                        <div class="text-xs text-brand-muted mt-1">{{ $schoolRequest->package->description }}</div>
                    </div>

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
                            <span class="font-heading font-bold text-brand-dark text-xs uppercase">Total Tagihan</span>
                            <span class="font-heading font-extrabold text-brand-primary text-base">
                                Rp {{ number_format($schoolRequest->participant_count * $schoolRequest->package->price_per_person, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Participants Section (Full Table) -->
        <div class="bg-white rounded-2xl border border-brand-border p-6 shadow-soft-sm" x-data="{ search: '' }">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4 pb-3 border-b border-brand-border">
                <div>
                    <h3 class="font-heading text-base font-bold text-brand-dark">Daftar Lengkap Peserta Rombongan</h3>
                    <p class="text-xs text-brand-muted">Total {{ count($schoolRequest->participants ?? []) }} peserta tervalidasi</p>
                </div>
                <div class="flex items-center gap-3">
                    <input type="text" x-model="search" placeholder="Cari nama peserta..."
                           class="text-xs rounded-xl border-gray-200 focus:border-brand-primary focus:ring-brand-primary py-2 px-3 w-48">
                    <a href="{{ route('admin.school-requests.export-participants', $schoolRequest) }}"
                       class="inline-flex items-center gap-1.5 px-3 py-2 bg-gray-100 hover:bg-gray-200 text-brand-dark text-xs font-semibold rounded-xl transition-colors">
                        <svg class="w-4 h-4 text-brand-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                        </svg>
                        Ekspor CSV
                    </a>
                </div>
            </div>

            <div class="overflow-x-auto max-h-96 border border-brand-border rounded-xl">
                <table class="w-full text-left text-xs">
                    <thead class="bg-gray-50 border-b border-brand-border text-brand-muted uppercase font-semibold tracking-wider sticky top-0">
                        <tr>
                            <th class="px-4 py-2.5 w-16">No</th>
                            <th class="px-4 py-2.5">Nama Lengkap</th>
                            <th class="px-4 py-2.5 w-36">Peran</th>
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

        <!-- Approve Modal -->
        <div x-show="showApproveModal" x-cloak
             class="fixed inset-0 z-50 overflow-y-auto bg-black/50 flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-soft" @click.away="showApproveModal = false">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <div>
                        <h4 class="font-heading font-bold text-base text-brand-dark">Konfirmasi Persetujuan Pengajuan</h4>
                        <p class="text-xs text-brand-muted">Pengajuan rombongan sekolah akan disetujui dan tagihan dibuat.</p>
                    </div>
                </div>

                <div class="p-4 rounded-xl bg-gray-50 border border-gray-200 text-xs space-y-2 mb-6">
                    <div class="flex justify-between">
                        <span class="text-brand-muted">Nama Sekolah:</span>
                        <span class="font-bold text-brand-dark">{{ $schoolRequest->school_name }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-brand-muted">Tanggal Kunjungan:</span>
                        <span class="font-bold text-brand-dark">{{ \Carbon\Carbon::parse($schoolRequest->visit_date)->translatedFormat('d M Y') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-brand-muted">Total Peserta:</span>
                        <span class="font-bold text-brand-dark">{{ $schoolRequest->participant_count }} Orang</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-brand-muted">Total Tagihan:</span>
                        <span class="font-bold text-brand-primary">Rp {{ number_format($schoolRequest->participant_count * $schoolRequest->package->price_per_person, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-brand-muted">Batas Waktu Bayar:</span>
                        <span class="font-bold text-amber-700">24 Jam setelah persetujuan</span>
                    </div>
                </div>

                <form action="{{ route('admin.school-requests.approve', $schoolRequest) }}" method="POST" class="flex justify-end gap-3">
                    @csrf
                    <button type="button" @click="showApproveModal = false"
                            class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-brand-dark text-xs font-semibold rounded-xl">
                        Batal
                    </button>
                    <button type="submit"
                            class="px-5 py-2 bg-brand-primary hover:bg-brand-primary/90 text-white text-xs font-bold rounded-xl shadow-soft">
                        Ya, Setujui Pengajuan
                    </button>
                </form>
            </div>
        </div>

        <!-- Reject Modal -->
        <div x-show="showRejectModal" x-cloak
             class="fixed inset-0 z-50 overflow-y-auto bg-black/50 flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-soft" @click.away="showRejectModal = false">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 rounded-full bg-rose-100 text-rose-700 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </div>
                    <div>
                        <h4 class="font-heading font-bold text-base text-brand-dark">Konfirmasi Penolakan Pengajuan</h4>
                        <p class="text-xs text-brand-muted">Tuliskan alasan penolakan secara jelas untuk pemohon.</p>
                    </div>
                </div>

                <form action="{{ route('admin.school-requests.reject', $schoolRequest) }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label for="rejection_reason" class="block text-xs font-semibold uppercase tracking-wider text-brand-dark mb-1.5">
                            Alasan Penolakan <span class="text-rose-500">*</span>
                        </label>
                        <textarea id="rejection_reason" name="rejection_reason" rows="4" required minlength="10"
                                  placeholder="Contoh: Kuota kunjungan untuk tanggal yang diminta telah penuh, atau surat permohonan resmi belum dibubuhi stempel basah sekolah."
                                  class="w-full text-xs rounded-xl border-gray-200 focus:border-brand-primary focus:ring-brand-primary"></textarea>
                        <p class="text-[11px] text-brand-muted mt-1">Minimal 10 karakter.</p>
                    </div>

                    <div class="flex justify-end gap-3">
                        <button type="button" @click="showRejectModal = false"
                                class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-brand-dark text-xs font-semibold rounded-xl">
                            Batal
                        </button>
                        <button type="submit"
                                class="px-5 py-2 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-xl shadow-soft">
                            Tolak Pengajuan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-admin-layout>
