<x-app-layout>
    <x-slot name="title">
        E-Ticket Resmi: {{ $order->booking_code }} - The Nice Park Rumpin
    </x-slot>

    <div class="py-12 bg-brand-light min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Top Controls -->
            <div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4 print:hidden">
                <a href="{{ route('orders.show', $order) }}"
                   class="inline-flex items-center gap-2 text-sm text-brand-muted hover:text-brand-primary transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Kembali ke Rincian Pesanan
                </a>

                <div class="flex items-center gap-3">
                    <a href="{{ route('orders.ticket.print', $order) }}" target="_blank"
                       class="inline-flex items-center gap-2 px-5 py-2.5 bg-brand-primary hover:bg-brand-primary/90 text-white font-bold text-xs rounded-xl shadow-soft transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                        </svg>
                        <span>Cetak / Unduh PDF</span>
                    </a>
                </div>
            </div>

            <!-- Flash Message -->
            @if(session('success'))
                <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center gap-3 print:hidden">
                    <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <!-- Boarding Pass Ticket Container -->
            <div class="bg-white rounded-3xl border border-brand-border shadow-soft overflow-hidden relative">
                <!-- Ticket Header Banner -->
                <div class="bg-brand-primary px-6 sm:px-10 py-6 text-white flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full bg-white p-1 shrink-0 shadow-sm">
                            <img src="{{ asset('assets/logo-niceparkrumpin.png') }}" alt="Logo The Nice Park Rumpin" class="w-full h-full object-cover rounded-full">
                        </div>
                        <div>
                            <span class="text-xs uppercase tracking-widest text-brand-secondary font-bold">E-Ticket Resmi Masuk</span>
                            <h2 class="font-heading font-extrabold text-xl sm:text-2xl tracking-tight text-white">The Nice Park Rumpin</h2>
                            <p class="text-[11px] text-white/80">Playground & Mini Zoo Edukatif Keluarga • Rumpin, Bogor</p>
                        </div>
                    </div>

                    <div class="text-left sm:text-right">
                        <span class="text-[11px] uppercase tracking-wider text-white/70 block">Kode Booking</span>
                        <span class="font-mono font-extrabold text-lg sm:text-xl text-brand-secondary">{{ $order->booking_code }}</span>
                    </div>
                </div>

                <!-- Main Ticket Body & Perforated Stub -->
                <div class="grid grid-cols-1 md:grid-cols-12 divide-y md:divide-y-0 md:divide-x divide-dashed divide-brand-border">
                    <!-- Left (8 cols): Order & Visitor Information -->
                    <div class="p-6 sm:p-8 md:col-span-8 space-y-6">
                        <!-- Visitor Profile -->
                        <div class="grid grid-cols-2 gap-4 text-xs pb-6 border-b border-gray-100">
                            <div>
                                <span class="text-brand-muted block uppercase font-semibold">Nama Pemesan</span>
                                <span class="font-bold text-brand-dark text-sm mt-0.5 block">{{ $order->user->name }}</span>
                                <span class="text-brand-muted block mt-0.5">{{ $order->user->email }}</span>
                            </div>
                            <div>
                                <span class="text-brand-muted block uppercase font-semibold">Tanggal Berlaku Kunjungan</span>
                                <span class="font-bold text-brand-primary text-sm mt-0.5 block">
                                    {{ $order->visit_date->translatedFormat('l, d F Y') }}
                                </span>
                                <span class="text-xs text-brand-muted block mt-0.5">Pukul 09.00 - 17.45 WIB</span>
                            </div>
                        </div>

                        <!-- Ticket Items -->
                        <div>
                            <span class="text-xs text-brand-muted block uppercase font-semibold mb-3">Rincian Tiket & Fasilitas</span>
                            <div class="space-y-3">
                                @foreach($order->items as $item)
                                    <div class="flex items-center justify-between p-3 rounded-xl bg-gray-50 border border-gray-100 text-xs">
                                        <div>
                                            <div class="font-bold text-brand-dark flex items-center gap-2">
                                                <span>{{ $item->item_name }}</span>
                                                @if($item->is_bonus)
                                                    <span class="px-1.5 py-0.5 rounded text-[10px] bg-brand-tertiary text-brand-primary font-bold">BONUS</span>
                                                @endif
                                            </div>
                                            <div class="text-brand-muted mt-0.5">
                                                Jumlah: <strong class="text-brand-dark">{{ $item->quantity }} Tiket</strong>
                                                @if($item->fast_lane_qty > 0)
                                                    • <span class="text-brand-primary font-semibold">Fast Lane ({{ $item->fast_lane_qty }} tiket)</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <span class="font-bold text-brand-dark">
                                                Rp {{ number_format($item->lineSubtotal(), 0, ',', '.') }}
                                            </span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- School Group Note if applicable -->
                        @if($order->isSchool() && $order->schoolRequest)
                            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-900">
                                <div class="font-bold text-sm">Paket Rombongan Sekolah Terverifikasi</div>
                                <div class="mt-1">
                                    Sekolah: <strong>{{ $order->schoolRequest->school_name }}</strong> • Koordinator PIC: {{ $order->schoolRequest->pic_name }} ({{ $order->schoolRequest->pic_phone }})
                                </div>
                                <div class="text-[11px] text-emerald-700 mt-1">
                                    Total {{ $order->schoolRequest->participant_count }} peserta terdaftar di manifest gerbang masuk.
                                </div>
                            </div>
                        @endif

                        <!-- Summary Status & Total -->
                        <div class="pt-4 border-t border-gray-100 flex items-center justify-between">
                            <div>
                                <span class="text-xs text-brand-muted block uppercase font-semibold">Status Penggunaan</span>
                                @if($order->isUsed())
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-gray-100 text-gray-700 mt-1">
                                        <span class="w-2 h-2 rounded-full bg-gray-500"></span>
                                        Sudah Digunakan ({{ $order->used_at->translatedFormat('d M Y, H:i') }})
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 mt-1">
                                        <span class="w-2 h-2 rounded-full bg-emerald-600 animate-pulse"></span>
                                        Valid / Siap Digunakan di Gerbang
                                    </span>
                                @endif
                            </div>

                            <div class="text-right">
                                <span class="text-xs text-brand-muted block uppercase font-semibold">Total Biaya (Lunas)</span>
                                <span class="font-heading font-extrabold text-xl text-brand-primary mt-0.5 block">
                                    Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Right Stub (4 cols): QR Code & Gate Barcode -->
                    <div class="p-6 sm:p-8 md:col-span-4 bg-gray-50/70 flex flex-col items-center justify-between text-center space-y-4">
                        <div>
                            <span class="text-[11px] font-bold text-brand-muted uppercase tracking-wider block mb-1">Pindai di Gerbang Masuk</span>
                            <p class="text-[11px] text-brand-muted">Arahkan QR Code ini ke scanner turnstile atau tunjukkan ke petugas gerbang.</p>
                        </div>

                        <!-- High Resolution QR Matrix SVG -->
                        <div class="p-3 bg-white rounded-2xl border border-brand-border shadow-soft-sm">
                            {!! $qrCodeSvg !!}
                        </div>

                        <!-- Barcode Code128 representation -->
                        <div class="w-full">
                            <div class="overflow-hidden">
                                {!! $barcodeSvg !!}
                            </div>
                            <span class="font-mono text-xs font-bold tracking-widest text-brand-dark block mt-1">
                                {{ $order->booking_code }}
                            </span>
                        </div>

                        <div class="text-[10px] text-brand-muted leading-tight border-t border-gray-200 pt-3 w-full">
                            Tercatat pada sistem validasi elektronik The Nice Park Rumpin.
                        </div>
                    </div>
                </div>

                <!-- Ticket Footer Rules -->
                <div class="bg-gray-100/90 px-6 sm:px-10 py-4 border-t border-brand-border text-[11px] text-brand-muted">
                    <span class="font-bold text-brand-dark block mb-1">Tata Tertib & Ketentuan Penggunaan Tiket:</span>
                    <ol class="list-decimal list-inside space-y-0.5 text-gray-600">
                        <li>Tiket ini berlaku sebagai tanda masuk sah untuk jumlah pengunjung yang tertera pada tanggal kunjungan.</li>
                        <li>Petugas akan memindai QR Code di gerbang masuk utama dan memberikan gelang tanda masuk resmi.</li>
                        <li>Tiket dengan akses Fast Lane berhak menggunakan jalur antrean khusus pada wahana permainan prioritas.</li>
                        <li>Dilarang memperbanyak atau memindahtangankan tiket yang telah digunakan. Tiket tidak dapat diuangkan kembali.</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
