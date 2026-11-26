<x-app-layout>
    <x-slot name="title">
        Paket Sekolah: {{ $schoolPackage->name }} - The Nice Park Rumpin
    </x-slot>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-16">
        <!-- Breadcrumbs -->
        <nav class="flex items-center gap-2 text-xs text-brand-muted mb-8">
            <a href="{{ url('/') }}" class="hover:text-brand-primary">Beranda</a>
            <span>/</span>
            <a href="{{ route('tickets.index') }}#school-packages" class="hover:text-brand-primary">Paket Sekolah</a>
            <span>/</span>
            <span class="text-brand-ink font-medium">{{ $schoolPackage->name }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
            <!-- Left (8 cols) -->
            <div class="lg:col-span-8 space-y-8">
                <!-- Package Hero Card -->
                <div class="bg-white rounded-3xl border border-brand-border overflow-hidden shadow-soft-sm">
                    @if($schoolPackage->image)
                        <div class="aspect-[16/9] w-full relative">
                            <img src="{{ asset($schoolPackage->image) }}" alt="{{ $schoolPackage->name }}" class="w-full h-full object-cover">
                        </div>
                    @endif

                    <div class="p-6 sm:p-8 space-y-6">
                        <div>
                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-brand-tertiary text-brand-primary mb-3 inline-block">
                                Rombongan Sekolah
                            </span>
                            <h1 class="font-heading font-extrabold text-2xl sm:text-3xl text-brand-dark">
                                {{ $schoolPackage->name }}
                            </h1>
                        </div>

                        <!-- Price & Min Participants Box -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 p-5 rounded-2xl bg-brand-offwhite border border-brand-border">
                            <div>
                                <span class="text-xs text-brand-muted block">Tarif per Peserta</span>
                                <div class="flex items-baseline gap-1 mt-1">
                                    <span class="text-sm font-semibold text-brand-dark">Rp</span>
                                    <span class="text-3xl font-heading font-extrabold text-brand-primary">
                                        {{ number_format($schoolPackage->price_per_person, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>
                            <div class="sm:border-l sm:border-brand-border sm:pl-4">
                                <span class="text-xs text-brand-muted block">Ketentuan Rombongan</span>
                                <p class="text-sm font-semibold text-brand-dark mt-1">
                                    Minimal {{ $schoolPackage->min_participants }} peserta
                                </p>
                                <span class="text-[11px] text-brand-muted">Siswa dan guru pendamping dihitung per peserta</span>
                            </div>
                        </div>

                        <!-- Description -->
                        <div>
                            <h2 class="font-heading font-bold text-lg text-brand-dark mb-2">
                                Tentang Program Kunjungan
                            </h2>
                            <p class="text-sm text-brand-muted leading-relaxed">
                                {{ $schoolPackage->description }}
                            </p>
                        </div>

                        <!-- Inclusions -->
                        @if(!empty($schoolPackage->inclusions) && is_array($schoolPackage->inclusions))
                            <div>
                                <h2 class="font-heading font-bold text-lg text-brand-dark mb-3">
                                    Fasilitas yang Termasuk dalam Paket
                                </h2>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    @foreach($schoolPackage->inclusions as $inc)
                                        <div class="flex items-start gap-2.5 p-3 rounded-xl bg-brand-tertiary/40 border border-brand-border text-xs text-brand-dark">
                                            <i class="fa-solid fa-circle-check text-brand-secondary mt-0.5 shrink-0"></i>
                                            <span>{{ $inc }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- Syarat & Alur Pengajuan -->
                        <div class="pt-4 border-t border-brand-border">
                            <h2 class="font-heading font-bold text-lg text-brand-dark mb-3">
                                Syarat Dokumen & Alur Pengajuan
                            </h2>
                            <ol class="text-xs text-brand-muted space-y-2 list-decimal list-inside leading-relaxed">
                                <li>Ajukan formulir minimal <strong>7 hari</strong> sebelum tanggal kunjungan yang diinginkan.</li>
                                <li>Unggah <strong>Surat Pengajuan Resmi</strong> berkop surat sekolah (format PDF/JPG/PNG, maks 2 MB).</li>
                                <li>Unggah daftar peserta menggunakan <strong>template Excel resmi</strong> yang kami sediakan.</li>
                                <li>Admin The Nice Park akan meninjau dan memverifikasi pengajuan Anda dalam 1x24 jam.</li>
                                <li>Setelah disetujui, pembayaran dapat diselesaikan secara online dan e-ticket rombongan akan langsung terbit.</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Sticky Booking CTA (4 cols) -->
            <div class="lg:col-span-4 sticky top-28">
                <div class="bg-white rounded-3xl border border-brand-border p-6 shadow-soft-sm space-y-6">
                    <h3 class="font-heading font-bold text-lg text-brand-dark">
                        Tertarik dengan Paket Ini?
                    </h3>

                    <p class="text-xs text-brand-muted leading-relaxed">
                        Klik tombol di bawah untuk mengisi formulir pengajuan sekolah dan mengunggah berkas peserta.
                    </p>

                    <div class="space-y-3 pt-4 border-t border-brand-border">
                        <a href="{{ route('school-requests.create', ['package_id' => $schoolPackage->id]) }}"
                           class="w-full inline-flex items-center justify-center py-3.5 px-5 rounded-xl font-heading font-bold text-sm text-white bg-brand-primary hover:bg-brand-primary-dark transition-all duration-200 shadow-sm">
                            Ajukan Paket Sekolah Ini
                        </a>

                        <a href="{{ route('tickets.index') }}#school-packages"
                           class="w-full inline-flex items-center justify-center py-3 px-4 rounded-xl text-xs font-semibold text-brand-muted hover:text-brand-dark transition-colors">
                            &larr; Lihat Pilihan Paket Lain
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
