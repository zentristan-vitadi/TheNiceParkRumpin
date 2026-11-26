<x-app-layout>
    <x-slot name="title">
        The Nice Park Rumpin - Playground & Mini Zoo Bogor
    </x-slot>

    <!-- 1. Hero Section -->
    <section id="hero" class="relative px-4 sm:px-6 lg:px-8 pt-4 pb-12 sm:pb-16 max-w-7xl mx-auto">
        <div class="relative w-full h-[540px] sm:h-[600px] lg:h-[660px] rounded-3xl sm:rounded-[2.5rem] overflow-hidden shadow-soft-lg group">

            <!-- Hero Background Image -->
            <img src="{{ asset('assets/TheNicePark.webp') }}"
                alt="The Nice Park Rumpin - Playground & Mini Zoo"
                class="absolute inset-0 w-full h-full object-cover object-center transform transition-transform duration-1000 scale-100 group-hover:scale-105"
                loading="eager" />

            <!-- Dark Overlay for Readability -->
            <div class="absolute inset-0 bg-black/45 backdrop-blur-[1px]"></div>

            <!-- Hero Content (Centered) -->
            <div class="relative h-full flex flex-col items-center justify-center text-center px-4 sm:px-8 max-w-4xl mx-auto z-10">

                <!-- Main Headline -->
                <h1 class="font-heading font-extrabold text-3xl sm:text-5xl lg:text-6xl text-white tracking-tight leading-[1.15] mb-6 drop-shadow-md">
                    Liburan Seru Tanpa Batas untuk Keluarga Tercinta di Bogor!
                </h1>

                <!-- Short Supporting Description -->
                <p class="text-base sm:text-lg lg:text-xl text-gray-100 max-w-2xl font-normal leading-relaxed mb-8 drop-shadow-sm">
                    Nikmati keseruan puluhan wahana playground, mini zoo satwa jinak, dan suasana alam terbuka yang asri dalam satu tiket terusan.
                </p>

                <!-- Call to Actions -->
                <div class="flex flex-col sm:flex-row items-center gap-4 sm:gap-5 w-full sm:w-auto">
                    <!-- Bright Noticeable CTA Button -->
                    <a href="{{ route('tickets.index') }}"
                        class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-3.5 rounded-full font-heading font-bold text-sm tracking-wide text-brand-ink bg-brand-accent hover:bg-brand-accent-dark hover:shadow-soft-lg transform hover:-translate-y-0.5 transition-all duration-200">
                        <span>Pesan Tiket Sekarang</span>
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </a>

                    <!-- Secondary Transparent Glass Button -->
                    <a href="#about"
                        class="w-full sm:w-auto inline-flex items-center justify-center px-7 py-3.5 rounded-full font-medium text-sm text-white bg-white/20 hover:bg-white/30 backdrop-blur-md border border-white/40 transition-all duration-200">
                        Tentang Park
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. Tentang Kami Section -->
    <section id="about" class="py-16 sm:py-24 bg-white" x-data="{ activeAccordion: 1 }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">

                <!-- Left: Large Rounded Photo -->
                <div class="lg:col-span-5 relative">
                    <div class="relative rounded-3xl sm:rounded-[2.5rem] overflow-hidden shadow-soft-lg border border-gray-100 aspect-[4/5] bg-brand-tertiary">
                        <img src="{{ asset('assets/about_us.webp') }}"
                            alt="Suasana The Nice Park Rumpin"
                            class="w-full h-full object-cover object-center"
                            loading="lazy" />
                    </div>
                </div>

                <!-- Right: Text & Details -->
                <div class="lg:col-span-7 space-y-6">
                    <div>
                        <span class="inline-block text-xs font-semibold uppercase tracking-wider text-brand-primary bg-brand-tertiary px-3.5 py-1.5 rounded-full mb-3">
                            Tentang Kami
                        </span>
                        <h2 class="font-heading font-bold text-2xl sm:text-3xl lg:text-4xl text-brand-dark tracking-tight leading-snug">
                            Menghadirkan Keceriaan & Kebersamaan Keluarga di Alam Terbuka Bogor
                        </h2>
                    </div>

                    <!-- Accordion Info -->
                    <div class="space-y-4 pt-2">
                        <div class="border border-brand-primary/20 bg-brand-tertiary/30 rounded-2xl shadow-soft-sm">
                            <div class="px-6 py-5 flex items-center justify-between text-left">
                                <span class="font-heading font-bold text-base sm:text-lg text-brand-dark">
                                    Sekilas The Nice Park Rumpin
                                </span>
                            </div>
                            <div class="px-6 pb-6 text-sm text-brand-muted leading-relaxed">
                                The Nice Park Rumpin lahir dari keinginan untuk menghadirkan destinasi wisata keluarga yang lengkap, edukatif, dan ramah di kantong bagi masyarakat Bogor dan sekitarnya. Berdiri di atas area yang luas dan asri, kami memadukan keseruan taman bermain modern dengan pengalaman berinteraksi langsung bersama alam dan satwa jinak.
                                <br><br>
                                Kami percaya bahwa waktu berkualitas (quality time) bersama keluarga tidak harus rumit. Melalui pemesanan tiket online terpadu, nikmati kemudahan reservasi tanpa antre dan dapatkan e-ticket instan langsung dari ponsel Anda.
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- 3. Pembelian Tiket (Backend Connected) -->
    <section id="tickets" class="py-20 sm:py-24 bg-[#FAFBF9]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Section Heading -->
            <div class="max-w-2xl mb-12 sm:mb-16">
                <span class="inline-block text-xs font-semibold uppercase tracking-wider text-brand-primary bg-brand-tertiary px-3.5 py-1.5 rounded-full mb-3">
                    Tiket & Reservasi
                </span>
                <h2 class="text-3xl sm:text-4xl font-bold font-heading text-brand-dark leading-tight">
                    Pilihan Tiket Kunjungan
                </h2>
                <p class="text-brand-muted text-base sm:text-lg leading-relaxed mt-3">
                    Pilih jenis tiket umum untuk kunjungan individu/keluarga, atau pilih paket sekolah untuk rombongan edukasi dengan harga istimewa.
                </p>
            </div>

            <!-- Dynamic Ticket Cards Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-7 lg:gap-8">

                <!-- 1. Tiket Umum (Dynamic from Backend) -->
                @forelse($tickets as $t)
                    <div class="group bg-white rounded-3xl border border-brand-border p-7 sm:p-8 shadow-soft-sm hover:shadow-soft-lg hover:-translate-y-1.5 transition-all duration-300 flex flex-col justify-between">
                        <div>
                            <!-- Icon -->
                            <div class="w-14 h-14 flex items-center justify-center rounded-2xl bg-brand-tertiary text-brand-primary mb-6 group-hover:bg-brand-primary group-hover:text-white transition-colors duration-300">
                                <i class="fa-solid fa-ticket text-xl"></i>
                            </div>

                            <!-- Title -->
                            <h3 class="text-xl font-bold font-heading text-brand-dark mb-2">
                                {{ $t->name }}
                            </h3>

                            <p class="text-sm text-brand-muted leading-relaxed line-clamp-2 mb-6">
                                {{ $t->description ?: 'Akses penuh ke taman dan fasilitas The Nice Park Rumpin.' }}
                            </p>

                            <!-- Price -->
                            <div class="border-y border-brand-border py-4 mb-6">
                                <p class="text-xs text-brand-muted mb-1">Tarif tiket</p>
                                <div class="flex items-baseline gap-1">
                                    <span class="text-sm font-semibold text-brand-dark">Rp</span>
                                    <span class="text-3xl font-bold font-heading text-brand-primary">
                                        {{ number_format($t->price, 0, ',', '.') }}
                                    </span>
                                </div>
                                <p class="text-[11px] text-brand-muted mt-1">Per orang / satu kali kunjungan</p>
                            </div>
                        </div>

                        <!-- Button -->
                        <a href="{{ route('tickets.show', $t) }}"
                            class="flex items-center justify-center gap-2 w-full py-3.5 rounded-xl border border-brand-primary text-brand-primary font-semibold text-sm hover:bg-brand-primary hover:text-white transition-all duration-200">
                            <span>Lihat Detail Tiket</span>
                            <span>&rarr;</span>
                        </a>
                    </div>
                @empty
                    <div class="col-span-full p-8 text-center bg-white rounded-2xl border border-brand-border text-brand-muted">
                        Belum ada tiket umum yang dipublikasikan saat ini.
                    </div>
                @endforelse

                <!-- 2. Paket Sekolah Card (Rombongan) -->
                <div class="group bg-brand-primary text-white rounded-3xl p-7 sm:p-8 shadow-soft-sm hover:shadow-soft-lg hover:-translate-y-1.5 transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <!-- Icon -->
                        <div class="w-14 h-14 flex items-center justify-center rounded-2xl bg-white/20 text-brand-accent mb-6">
                            <i class="fa-solid fa-school text-xl"></i>
                        </div>

                        <!-- Badge -->
                        <span class="inline-block px-2.5 py-1 rounded-full text-[11px] font-semibold bg-brand-accent text-brand-ink mb-3">
                            Khusus Rombongan
                        </span>

                        <!-- Title -->
                        <h3 class="text-xl font-bold font-heading text-white mb-2">
                            Paket Kunjungan Sekolah
                        </h3>

                        <p class="text-sm text-gray-200 leading-relaxed mb-6">
                            Program studi wisata edukatif fauna dan flora dengan pendampingan tour guide, paket makan, serta pakan satwa per peserta.
                        </p>

                        <!-- Price summary -->
                        <div class="border-y border-white/20 py-4 mb-6">
                            <p class="text-xs text-gray-300 mb-1">Mulai dari</p>
                            <div class="flex items-baseline gap-1">
                                <span class="text-sm font-semibold text-white">Rp</span>
                                <span class="text-3xl font-bold font-heading text-brand-accent">
                                    {{ $schoolPackages->isNotEmpty() ? number_format($schoolPackages->min('price_per_person'), 0, ',', '.') : '45.000' }}
                                </span>
                            </div>
                            <p class="text-[11px] text-gray-300 mt-1">Per peserta • Minimal rombongan berlaku</p>
                        </div>
                    </div>

                    <!-- Button -->
                    <a href="{{ route('tickets.index') }}#school-packages"
                        class="flex items-center justify-center gap-2 w-full py-3.5 rounded-xl bg-brand-accent hover:bg-brand-accent-dark text-brand-ink font-semibold text-sm transition-all duration-200">
                        <span>Jelajahi Paket Sekolah</span>
                        <span>&rarr;</span>
                    </a>
                </div>

            </div>

        </div>
    </section>

    <!-- 4. Fasilitas & Wahana (Dynamic from Backend) -->
    <section id="facilities" class="py-16 sm:py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-16">
                <span class="inline-block text-xs font-semibold uppercase tracking-wider text-brand-primary bg-brand-tertiary px-3.5 py-1.5 rounded-full mb-3">
                    Fasilitas Unggulan
                </span>
                <h2 class="font-heading font-bold text-3xl sm:text-4xl text-brand-dark tracking-tight">
                    Wahana & Aktivitas Menarik
                </h2>
                <p class="text-brand-muted text-base mt-3">
                    Beragam wahana bermain dan spot rekreasi ramah anak yang dapat dinikmati sepuasnya.
                </p>
            </div>

            <div class="space-y-20 sm:space-y-24">
                @forelse($facilities as $index => $facility)
                    <div class="flex flex-col {{ $index % 2 === 1 ? 'lg:flex-row-reverse' : 'lg:flex-row' }} gap-10 lg:gap-16 items-center">
                        <!-- Image -->
                        <div class="w-full lg:w-1/2">
                            <div class="relative rounded-3xl overflow-hidden aspect-[4/3] group shadow-soft-lg border border-brand-border">
                                <img src="{{ asset($facility->image ?? 'assets/rainbow-slide.webp') }}"
                                    alt="{{ $facility->name }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out"
                                    loading="lazy">
                            </div>
                        </div>

                        <!-- Text Info -->
                        <div class="w-full lg:w-1/2">
                            <span class="block text-6xl sm:text-7xl font-heading font-extrabold text-brand-tertiary mb-2 select-none leading-none">
                                {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                            </span>

                            <div class="w-14 h-1.5 bg-brand-secondary rounded-full mb-5"></div>

                            <h3 class="text-2xl sm:text-3xl font-heading font-bold text-brand-dark mb-4">
                                {{ $facility->name }}
                            </h3>

                            <p class="text-brand-muted text-base leading-relaxed mb-6 max-w-xl">
                                {{ $facility->description ?: 'Nikmati keseruan wahana interaktif ini bersama keluarga dan teman.' }}
                            </p>

                            <a href="{{ route('tickets.index') }}"
                                class="inline-flex items-center gap-2 text-sm font-semibold text-brand-primary hover:text-brand-primary-dark transition-colors">
                                <span>Pesan Tiket Kunjungan</span>
                                <span>&rarr;</span>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-brand-muted bg-brand-offwhite rounded-2xl border border-brand-border">
                        Fasilitas akan segera diperbarui oleh admin pengelola.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- 5. Info Kunjungan (Jam Buka, Lokasi, Ketentuan) -->
    <section id="services" class="py-16 sm:py-24 bg-brand-offwhite">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="text-center max-w-2xl mx-auto mb-14">
                <span class="inline-block text-xs font-semibold uppercase tracking-wider text-brand-primary bg-brand-tertiary px-3.5 py-1.5 rounded-full mb-3">
                    Panduan Pengunjung
                </span>
                <h2 class="font-heading font-bold text-3xl sm:text-4xl text-brand-dark tracking-tight">
                    Informasi Kunjungan
                </h2>
                <p class="text-brand-muted text-base mt-3">
                    Ketahui jam operasional, petunjuk arah lokasi, serta aturan kunjungan sebelum Anda tiba di taman.
                </p>
            </div>

            <!-- Card Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 sm:gap-8 max-w-6xl mx-auto">
                <!-- 1. Jam Buka -->
                <div class="bg-white rounded-3xl p-7 border border-brand-border shadow-soft-sm hover:shadow-soft transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <div class="w-14 h-14 rounded-2xl bg-brand-tertiary text-brand-primary flex items-center justify-center mb-6 text-xl">
                            <i class="fa-solid fa-clock"></i>
                        </div>
                        <h3 class="font-heading font-bold text-xl text-brand-dark mb-3">
                            Jam Operasional
                        </h3>
                        <div class="text-sm text-brand-muted leading-relaxed space-y-1.5">
                            <p><strong>Hari Kerja (Weekday):</strong><br>09.00 s/d 17.45 WIB</p>
                            <p class="pt-2"><strong>Akhir Pekan (Weekend) & Libur:</strong><br>08.00 s/d 17.45 WIB</p>
                        </div>
                    </div>
                </div>

                <!-- 2. Lokasi -->
                <div class="bg-white rounded-3xl p-7 border border-brand-border shadow-soft-sm hover:shadow-soft transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <div class="w-14 h-14 rounded-2xl bg-brand-tertiary text-brand-primary flex items-center justify-center mb-6 text-xl">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <h3 class="font-heading font-bold text-xl text-brand-dark mb-3">
                            Lokasi Park
                        </h3>
                        <p class="text-sm text-brand-muted leading-relaxed">
                            Jl. Raya Rumpin Leuwiliang, RT.003/RW.001, Rabak, Kec. Rumpin, Kabupaten Bogor, Jawa Barat 16350.
                        </p>
                        <p class="text-xs text-brand-primary font-semibold mt-4">
                            Akses mudah dijangkau kendaraan roda dua maupun bus rombongan.
                        </p>
                    </div>
                </div>

                <!-- 3. Ketentuan Tiket -->
                <div class="bg-white rounded-3xl p-7 border border-brand-border shadow-soft-sm hover:shadow-soft transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <div class="w-14 h-14 rounded-2xl bg-brand-tertiary text-brand-primary flex items-center justify-center mb-6 text-xl">
                            <i class="fa-solid fa-file-circle-check"></i>
                        </div>
                        <h3 class="font-heading font-bold text-xl text-brand-dark mb-3">
                            Ketentuan Tiket
                        </h3>
                        <ul class="text-sm text-brand-muted leading-relaxed space-y-2 list-disc list-inside">
                            <li>Tiket berlaku sesuai tanggal kunjungan yang dipilih.</li>
                            <li>E-ticket ber-QR code terbit otomatis setelah pembayaran lunas.</li>
                            <li>Satu e-ticket hanya berlaku satu kali scan di gerbang masuk.</li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </section>

</x-app-layout>
