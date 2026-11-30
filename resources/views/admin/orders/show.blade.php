<x-admin-layout>
    <x-slot name="header">
        Detail Pesanan & Validasi Gerbang
    </x-slot>

    <!-- Top Navigation Bar -->
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.orders.index') }}"
               class="p-2 rounded-xl bg-white border border-brand-border hover:bg-gray-50 text-brand-dark transition-colors">
                <i class="fa-solid fa-arrow-left text-sm"></i>
            </a>
            <div>
                <div class="flex items-center gap-2">
                    <h1 class="font-heading text-xl font-extrabold text-brand-dark">{{ $order->booking_code }}</h1>
                    <x-status-badge :status="$order->status" />
                </div>
                <div class="text-xs text-brand-muted mt-0.5">
                    Dipesan pada {{ $order->created_at->translatedFormat('d F Y, H:i') }} WIB • Kategori: {{ $order->isGeneral() ? 'Tiket Umum' : 'Paket Edukasi Sekolah' }}
                </div>
            </div>
        </div>

        <!-- Direct Gate Check-in Action Button (Header) -->
        <div>
            @if($order->isPaid() && ! $order->isUsed())
                <form action="{{ route('admin.orders.mark-used', $order) }}" method="POST"
                      id="checkin-header-form-{{ $order->id }}">
                    @csrf
                    @method('PATCH')
                    <button type="button"
                            onclick="Swal.fire({
                                icon: 'question',
                                title: 'Konfirmasi Check-in',
                                html: 'Tandai tiket ini sebagai <strong>DIGUNAKAN</strong> dan serahkan <strong>{{ $totalVisitors }} gelang</strong> tanda masuk?',
                                showCancelButton: true,
                                confirmButtonColor: '#1E6B3B',
                                cancelButtonColor: '#6b7280',
                                confirmButtonText: '<i class=\'fa-solid fa-check-to-slot me-1\'></i> Ya, Check-in',
                                cancelButtonText: 'Batal',
                                reverseButtons: true,
                            }).then((result) => { if (result.isConfirmed) document.getElementById('checkin-header-form-{{ $order->id }}').submit(); })"
                            class="px-6 py-2.5 bg-brand-primary hover:bg-brand-primary/90 text-white font-bold text-xs rounded-xl shadow-soft transition-all flex items-center gap-2">
                        <i class="fa-solid fa-check-to-slot"></i>
                        <span>Validasi Masuk (Check-in)</span>
                    </button>
                </form>
            @elseif($order->isUsed())
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-gray-100 text-gray-700 font-bold text-xs border border-gray-300">
                    <i class="fa-solid fa-circle-check text-gray-500"></i>
                    <span>Sudah Check-in ({{ $order->used_at->translatedFormat('d M, H:i') }})</span>
                </div>
            @endif
        </div>
    </div>

    <!-- Big Gate Operational Status Banner -->
    @if(! $order->isPaid())
        <div class="mb-8 p-6 rounded-2xl bg-rose-50 border-2 border-rose-300 text-rose-900 shadow-soft-sm">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-full bg-rose-100 text-rose-700 flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-ban text-2xl"></i>
                </div>
                <div>
                    <h2 class="font-heading font-extrabold text-base text-rose-900">
                        AKSES GERBANG DITOLAK: PESANAN BELUM LUNAS
                    </h2>
                    <p class="text-xs text-rose-800 mt-1 leading-relaxed">
                        Pengunjung tidak dapat masuk menggunakan tiket ini karena transaksi pembayaran belum terselesaikan (Status: <strong>{{ $order->status->label() }}</strong>). Arahkan pengunjung untuk menyelesaikan pembayaran online terlebih dahulu.
                    </p>
                </div>
            </div>
        </div>
    @elseif($order->isUsed())
        <div class="mb-8 p-6 rounded-2xl bg-amber-50 border-2 border-amber-300 text-amber-900 shadow-soft-sm">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-full bg-amber-100 text-amber-800 flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-triangle-exclamation text-2xl"></i>
                </div>
                <div>
                    <h2 class="font-heading font-extrabold text-base text-amber-900">
                        PERINGATAN: TIKET SUDAH PERNAH DIGUNAKAN
                    </h2>
                    <p class="text-xs text-amber-800 mt-1 leading-relaxed">
                        Tiket dengan kode booking <strong>{{ $order->booking_code }}</strong> sudah divalidasi masuk pada <strong>{{ $order->used_at->translatedFormat('l, d F Y pukul H:i') }} WIB</strong>. Dilarang memberikan gelang masuk tambahan untuk mencegah tiket ganda.
                    </p>
                </div>
            </div>
        </div>
    @else
        <div class="mb-8 p-6 rounded-2xl bg-emerald-50 border-2 border-emerald-400 text-emerald-900 shadow-soft-sm">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-circle-check text-2xl"></i>
                    </div>
                    <div>
                        <div class="inline-block px-2.5 py-0.5 rounded text-[10px] font-bold bg-emerald-200 text-emerald-900 uppercase tracking-wider mb-1">
                            Tiket Sah & Valid
                        </div>
                        <h2 class="font-heading font-extrabold text-lg text-emerald-950">
                            PENGUNJUNG DIPERBOLEHKAN MASUK GERBANG
                        </h2>
                        <p class="text-xs text-emerald-800 mt-0.5">
                            Status pembayaran LUNAS. Silakan periksa kesesuaian tanggal kunjungan dan serahkan gelang tanda masuk.
                        </p>
                    </div>
                </div>

                <div class="shrink-0">
                    <form action="{{ route('admin.orders.mark-used', $order) }}" method="POST"
                          id="checkin-banner-form-{{ $order->id }}">
                        @csrf
                        @method('PATCH')
                        <button type="button"
                                onclick="Swal.fire({
                                    icon: 'question',
                                    title: 'Konfirmasi Check-in',
                                    text: 'Validasi check-in dan tandai tiket pengunjung sebagai digunakan sekarang?',
                                    showCancelButton: true,
                                    confirmButtonColor: '#1E6B3B',
                                    cancelButtonColor: '#6b7280',
                                    confirmButtonText: '<i class=\'fa-solid fa-id-badge me-1\'></i> Validasi Sekarang',
                                    cancelButtonText: 'Batal',
                                    reverseButtons: true,
                                }).then((result) => { if (result.isConfirmed) document.getElementById('checkin-banner-form-{{ $order->id }}').submit(); })"
                                class="w-full sm:w-auto px-8 py-3.5 bg-brand-primary hover:bg-brand-primary-dark text-white font-extrabold text-sm rounded-xl shadow-soft transition-all">
                            <i class="fa-solid fa-id-badge mr-2"></i>
                            Tandai Tiket Digunakan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <!-- Operational Handout & Verification Cards -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Left: Handout Wristband Instructions (2 cols) -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Wristband Quantities Card -->
            <div class="bg-white rounded-2xl border border-brand-border p-6 shadow-soft-sm">
                <div class="flex items-center justify-between mb-4 pb-3 border-b border-brand-border">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-hand-holding-hand text-brand-primary"></i>
                        <h3 class="font-heading font-bold text-base text-brand-dark">Panduan Penyerahan Gelang Masuk</h3>
                    </div>
                    <span class="text-xs text-brand-muted">Total Pengunjung: <strong class="text-brand-dark text-sm">{{ $totalVisitors }} Orang</strong></span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Reguler Wristband -->
                    <div class="p-4 rounded-xl bg-gray-50 border border-gray-200">
                        <div class="text-xs text-brand-muted uppercase font-semibold">Gelang Masuk Reguler</div>
                        <div class="text-3xl font-extrabold text-brand-dark mt-1">
                            {{ $totalVisitors }}
                            <span class="text-xs font-normal text-brand-muted">Gelang</span>
                        </div>
                        <p class="text-[11px] text-brand-muted mt-1">Dipasangkan ke seluruh pengunjung rombongan/keluarga.</p>
                    </div>

                    <!-- Fast Lane Wristband -->
                    <div class="p-4 rounded-xl {{ $fastLaneQty > 0 ? 'bg-amber-50/80 border-2 border-amber-300' : 'bg-gray-50 border border-gray-200' }}">
                        <div class="flex items-center justify-between">
                            <span class="text-xs uppercase font-semibold {{ $fastLaneQty > 0 ? 'text-amber-800' : 'text-brand-muted' }}">
                                Gelang Khusus Fast Lane
                            </span>
                            @if($fastLaneQty > 0)
                                <i class="fa-solid fa-bolt text-amber-500 text-sm"></i>
                            @endif
                        </div>
                        <div class="text-3xl font-extrabold mt-1 {{ $fastLaneQty > 0 ? 'text-amber-900' : 'text-gray-400' }}">
                            {{ $fastLaneQty }}
                            <span class="text-xs font-normal text-brand-muted">Gelang</span>
                        </div>
                        <p class="text-[11px] mt-1 {{ $fastLaneQty > 0 ? 'text-amber-700 font-medium' : 'text-brand-muted' }}">
                            {{ $fastLaneQty > 0 ? 'Berikan gelang khusus Fast Lane warna emas untuk antrean prioritas.' : 'Tidak ada akses Fast Lane pada pesanan ini.' }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Ticket Items Table Card -->
            <div class="bg-white rounded-2xl border border-brand-border p-6 shadow-soft-sm">
                <h3 class="font-heading font-bold text-base text-brand-dark mb-4 pb-3 border-b border-brand-border">
                    Rincian Tiket yang Dipesan
                </h3>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-gray-50 border-b border-brand-border text-brand-muted font-semibold uppercase tracking-wider">
                            <tr>
                                <th class="px-4 py-2.5">Item Tiket</th>
                                <th class="px-4 py-2.5 text-center">Jumlah Tiket</th>
                                <th class="px-4 py-2.5 text-center">Fast Lane</th>
                                <th class="px-4 py-2.5 text-right">Harga Satuan</th>
                                <th class="px-4 py-2.5 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-brand-border">
                            @foreach($order->items as $item)
                                <tr>
                                    <td class="px-4 py-3">
                                        <div class="font-bold text-brand-dark text-xs flex items-center gap-1.5">
                                            <span>{{ $item->item_name }}</span>
                                            @if($item->is_bonus)
                                                <span class="px-1.5 py-0.5 rounded text-[10px] bg-brand-tertiary text-brand-primary font-bold">BONUS</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-center font-bold text-brand-dark text-xs">
                                        {{ $item->quantity }}
                                    </td>
                                    <td class="px-4 py-3 text-center text-xs">
                                        @if($item->fast_lane_qty > 0)
                                            <span class="font-bold text-amber-700 bg-amber-50 px-2 py-0.5 rounded border border-amber-200">
                                                {{ $item->fast_lane_qty }}
                                            </span>
                                        @else
                                            <span class="text-brand-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-right text-brand-muted">
                                        Rp {{ number_format($item->unit_price, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-3 text-right font-bold text-brand-dark">
                                        Rp {{ number_format($item->lineSubtotal(), 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="border-t-2 border-brand-border text-xs">
                                <td colspan="4" class="px-4 pt-3 text-right font-bold text-brand-dark">Total Pembayaran:</td>
                                <td class="px-4 pt-3 text-right font-extrabold text-brand-primary text-sm">
                                    Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <!-- Right: Visit & Customer Summary (1 col) -->
        <div class="space-y-6">
            <!-- Visit Date Indicator Card -->
            <div class="bg-white rounded-2xl border border-brand-border p-6 shadow-soft-sm">
                <span class="text-[11px] font-semibold text-brand-muted uppercase tracking-wider block mb-1">
                    Jadwal Kunjungan
                </span>
                <div class="text-lg font-extrabold text-brand-dark">
                    {{ $order->visit_date->translatedFormat('l, d F Y') }}
                </div>

                <div class="mt-3 pt-3 border-t border-brand-border">
                    @if($order->visit_date->isToday())
                        <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs flex items-center gap-2">
                            <i class="fa-solid fa-calendar-check text-emerald-600 text-base shrink-0"></i>
                            <div>
                                <strong class="block">Kunjungan Hari Ini</strong>
                                <span>Sesuai dengan tanggal operasional saat ini.</span>
                            </div>
                        </div>
                    @elseif($order->visit_date->isFuture())
                        <div class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-xs flex items-center gap-2">
                            <i class="fa-solid fa-clock text-amber-600 text-base shrink-0"></i>
                            <div>
                                <strong class="block">Kunjungan Masa Depan</strong>
                                <span>Jadwal kunjungan masih {{ $order->visit_date->diffForHumans() }}.</span>
                            </div>
                        </div>
                    @else
                        <div class="p-3 rounded-xl bg-gray-50 border border-gray-200 text-gray-700 text-xs flex items-center gap-2">
                            <i class="fa-solid fa-calendar-xmark text-gray-500 text-base shrink-0"></i>
                            <div>
                                <strong class="block">Tanggal Telah Lewat</strong>
                                <span>Kunjungan dijadwalkan {{ $order->visit_date->diffForHumans() }}.</span>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Barcode & QR Stamp -->
                <div class="mt-6 pt-6 border-t border-brand-border flex flex-col items-center text-center">
                    <div class="p-2 bg-white rounded-xl border border-brand-border shadow-soft-sm mb-3">
                        {!! $qrCodeSvg !!}
                    </div>
                    <div class="w-full">
                        {!! $barcodeSvg !!}
                        <span class="font-mono text-xs font-bold text-brand-dark block mt-1 tracking-wider">
                            {{ $order->booking_code }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Customer Profile Info -->
            <div class="bg-white rounded-2xl border border-brand-border p-6 shadow-soft-sm text-xs space-y-3">
                <h4 class="font-heading font-bold text-sm text-brand-dark pb-2 border-b border-brand-border">
                    Data Pelanggan
                </h4>
                <div>
                    <span class="text-brand-muted block">Nama Pemesan:</span>
                    <span class="font-bold text-brand-dark text-sm mt-0.5 block">{{ $order->user->name }}</span>
                </div>
                <div>
                    <span class="text-brand-muted block">Email:</span>
                    <span class="font-medium text-brand-dark mt-0.5 block">{{ $order->user->email }}</span>
                </div>
                <div>
                    <span class="text-brand-muted block">No. Telepon / WhatsApp:</span>
                    <span class="font-medium text-brand-dark mt-0.5 block">{{ $order->user->phone ?? '-' }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- School Group Manifest Section (If applicable) -->
    @if($order->isSchool() && $order->schoolRequest)
        <div class="bg-white rounded-2xl border border-brand-border p-6 shadow-soft-sm mb-8" x-data="{ search: '' }">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-4 pb-3 border-b border-brand-border">
                <div>
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-graduation-cap text-brand-primary"></i>
                        <h3 class="font-heading font-bold text-base text-brand-dark">Manifest Peserta Rombongan Sekolah</h3>
                    </div>
                    <p class="text-xs text-brand-muted mt-0.5">
                        {{ $order->schoolRequest->school_name }} • PIC: {{ $order->schoolRequest->pic_name }} ({{ $order->schoolRequest->pic_phone }}) • Total {{ $order->schoolRequest->participant_count }} Peserta
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    <input type="text" x-model="search" placeholder="Cari nama peserta..."
                           class="text-xs rounded-xl border-gray-200 focus:border-brand-primary focus:ring-brand-primary py-2 px-3 w-48">
                    <a href="{{ route('admin.orders.export-manifest', $order) }}"
                       class="inline-flex items-center gap-1.5 px-3 py-2 bg-gray-100 hover:bg-gray-200 text-brand-dark text-xs font-semibold rounded-xl transition-colors">
                        <i class="fa-solid fa-file-csv text-brand-primary"></i>
                        <span>Ekspor CSV</span>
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
                        @foreach($order->schoolRequest->participants ?? [] as $p)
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
    @endif
</x-admin-layout>
