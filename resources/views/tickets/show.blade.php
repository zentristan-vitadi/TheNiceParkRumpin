<x-app-layout>
    <x-slot name="title">
        Detail Tiket: {{ $ticket->name }} - The Nice Park Rumpin
    </x-slot>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-16">
        <!-- Breadcrumbs -->
        <nav class="flex items-center gap-2 text-xs text-brand-muted mb-8">
            <a href="{{ url('/') }}" class="hover:text-brand-primary">Beranda</a>
            <span>/</span>
            <a href="{{ route('tickets.index') }}" class="hover:text-brand-primary">Katalog Tiket</a>
            <span>/</span>
            <span class="text-brand-ink font-medium">{{ $ticket->name }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
            <!-- Left Info (8 cols) -->
            <div class="lg:col-span-8 bg-white rounded-3xl border border-brand-border p-6 sm:p-10 shadow-soft-sm space-y-8">
                <!-- Header -->
                <div>
                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-brand-tertiary text-brand-primary mb-3 inline-block">
                        Tiket Umum
                    </span>
                    <h1 class="font-heading font-extrabold text-2xl sm:text-4xl text-brand-dark">
                        {{ $ticket->name }}
                    </h1>
                </div>

                <!-- Price Highlight -->
                <div class="p-6 rounded-2xl bg-brand-offwhite border border-brand-border flex items-center justify-between">
                    <div>
                        <span class="text-xs text-brand-muted block">Tarif Masuk</span>
                        <div class="flex items-baseline gap-1 mt-1">
                            <span class="text-sm font-semibold text-brand-dark">Rp</span>
                            <span class="text-3xl font-heading font-extrabold text-brand-primary">
                                {{ number_format($ticket->price, 0, ',', '.') }}
                            </span>
                            <span class="text-xs text-brand-muted">/ orang</span>
                        </div>
                    </div>

                    <div class="text-right text-xs text-brand-muted">
                        <span>Sudah termasuk pajak</span><br>
                        <span class="text-brand-primary font-medium">Bebas antre loket</span>
                    </div>
                </div>

                <!-- Description -->
                <div>
                    <h2 class="font-heading font-bold text-lg text-brand-dark mb-3">
                        Deskripsi Tiket
                    </h2>
                    <p class="text-sm text-brand-muted leading-relaxed">
                        {{ $ticket->description ?: 'Tiket masuk reguler The Nice Park Rumpin memberikan Anda akses bebas seharian penuh untuk menjelajahi area taman rekreasi keluarga yang asri.' }}
                    </p>
                </div>

                <!-- Terms & Conditions -->
                <div>
                    <h2 class="font-heading font-bold text-lg text-brand-dark mb-3">
                        Ketentuan Penggunaan Tiket
                    </h2>
                    <ul class="text-sm text-brand-muted space-y-2 list-disc list-inside leading-relaxed">
                        <li>Tiket hanya berlaku pada tanggal kunjungan yang dipilih saat proses pemesanan.</li>
                        <li>Anak-anak di bawah usia 2 tahun bebas biaya masuk (gratis).</li>
                        <li>E-ticket akan terbit otomatis dengan kode QR setelah pembayaran berhasil diverifikasi.</li>
                        <li>Tunjukkan barcode / QR code e-ticket di gerbang masuk utama The Nice Park Rumpin.</li>
                        <li>Tiket tidak dapat di-refund atau dibatalkan setelah transaksi diselesaikan.</li>
                    </ul>
                </div>
            </div>

            <!-- Right Sticky Booking CTA (4 cols) -->
            <div class="lg:col-span-4 sticky top-28">
                <div class="bg-white rounded-3xl border border-brand-border p-6 shadow-soft-sm space-y-6">
                    <h3 class="font-heading font-bold text-lg text-brand-dark">
                        Pesan Tiket Sekarang
                    </h3>

                    <p class="text-xs text-brand-muted leading-relaxed">
                        Pilih tanggal kunjungan dan jumlah tiket secara fleksibel. Tersedia opsi tambahan antrean cepat (Fast Lane).
                    </p>

                    <div class="pt-4 border-t border-brand-border space-y-3">
                        <a href="{{ route('orders.create', ['ticket_id' => $ticket->id]) }}"
                           class="w-full inline-flex items-center justify-center py-3.5 px-5 rounded-xl font-heading font-bold text-sm text-brand-ink bg-brand-accent hover:bg-brand-accent-dark transition-all duration-200 shadow-sm">
                            Lanjut ke Pemesanan
                        </a>

                        <a href="{{ route('tickets.index') }}"
                           class="w-full inline-flex items-center justify-center py-3 px-4 rounded-xl text-xs font-semibold text-brand-muted hover:text-brand-dark transition-colors">
                            &larr; Lihat Pilihan Tiket Lain
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
