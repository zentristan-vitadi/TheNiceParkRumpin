<x-app-layout>
    <x-slot name="title">
        The Nice Park Rumpin
    </x-slot>
    <!-- 1. Hero Section (Section 5) -->
    <section id="hero" class="relative px-4 sm:px-6 lg:px-8 pt-4 pb-12 sm:pb-16 max-w-7xl mx-auto">
        <div class="relative w-full h-[580px] sm:h-[640px] lg:h-[700px] rounded-3xl sm:rounded-[2.5rem] overflow-hidden shadow-soft-lg group">

            <!-- Hero Background Image (using TheNicePark.webp) -->
            <img src="{{ asset('assets/TheNicePark.webp') }}"
                alt="The Nice Park Rumpin - Sustainable Farmland & Agropark"
                class="absolute inset-0 w-full h-full object-cover object-center transform transition-transform duration-1000 scale-100 group-hover:scale-105"
                loading="eager" />

            <!-- Hero Content (Centered) -->
            <div class="relative h-full flex flex-col items-center justify-center text-center px-4 sm:px-8 max-w-4xl mx-auto z-10">

                <!-- Main Headline -->
                <h1 class="font-heading font-extrabold text-3xl sm:text-5xl lg:text-6xl text-white tracking-tight leading-[1.15] mb-6 drop-shadow-sm">
                    Liburan Seru Tanpa Batas untuk Keluarga Tercinta di Bogor!<br class="hidden sm:inline" />
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-secondary via-brand-tertiary to-brand-accent">
                    </span>
                </h1>

                <!-- Short Supporting Description -->
                <p class="text-base sm:text-lg lg:text-xl text-gray-200 max-w-2xl font-normal leading-relaxed mb-8 drop-shadow-sm">
                    Nikmati keseruan playground luas, mini zoo, dan kuliner lezat dalam satu tiket terusan sepuasnya seharian.
                </p>

                <!-- Call to Actions -->
                <div class="flex flex-col sm:flex-row items-center gap-4 sm:gap-5 w-full sm:w-auto">
                    <!-- Bright Noticeable CTA Button (Brand Accent #F7C61E) -->
                    <a href="#services"
                        class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-3.5 rounded-full font-heading font-bold text-sm tracking-wide text-brand-dark bg-brand-accent hover:bg-yellow-400 hover:shadow-soft-lg transform hover:-translate-y-0.5 transition-all duration-200">
                        Explore Our Solutions
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </a>

                    <!-- Secondary Transparent Glass Button -->
                    <a href="#about"
                        class="w-full sm:w-auto inline-flex items-center justify-center px-7 py-3.5 rounded-full font-medium text-sm text-white bg-white/15 hover:bg-white/25 backdrop-blur-md border border-white/30 hover:border-white/50 transition-all duration-200">
                        About Us
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- abot us -->
    <section id="methods" class="py-16 sm:py-24 bg-white" x-data="{ activeAccordion: 1 }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">

                <!-- Left: Large Rounded Agricultural Photograph -->
                <div class="lg:col-span-5 relative">
                    <div class="relative rounded-3xl sm:rounded-[2.5rem] overflow-hidden shadow-soft-lg border border-gray-100 aspect-[4/5] bg-brand-tertiary">
                        <!-- High quality agricultural method photo -->
                        <img src="{{ asset('assets/about_us.webp') }}"
                            alt="Modern Tractor and Sustainable Farming in Field"
                            class="w-full h-full object-cover object-center"
                            loading="lazy" />
                    </div>
                </div>

                <!-- Right: Accordion of Processes -->
                <div class="lg:col-span-7 space-y-6">
                    <div>
                        <h2 class="font-heading font-bold text-2xl sm:text-3xl lg:text-4xl text-brand-dark tracking-tight leading-snug">
                            Menghadirkan Keceriaan & Kebersamaan
                            Keluarga di Alam Terbuka Bogor
                        </h2>
                    </div>

                    <!-- Accordion List -->
                    <div class="space-y-4 pt-2">

                        <!-- Item 01 -->
                        <div class="border border-gray-200/80 rounded-2xl ? 'bg-brand-tertiary/40 border-brand-primary/30 shadow-soft-sm' : 'bg-white hover:border-gray-300'">
                            <div class="w-full px-6 py-5 flex items-center justify-between text-left focus:outline-none">
                                <div class="flex items-center gap-4">
                                    <span class="font-heading font-bold text-base sm:text-lg text-brand-dark">
                                        About Us
                                    </span>
                                </div>
                                <div class="w-8 h-8 rounded-full bg-white flex items-center justify-center text-brand-primary shrink-0 transition-transform duration-300"
                                    :class="activeAccordion === 1 ? 'rotate-180 bg-brand-primary text-white' : ''">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </div>
                            </div>
                            <div class="px-6 pb-6 pt-1 text-sm text-brand-muted leading-relaxed">
                                The Nice Park Rumpin lahir dari keinginan untuk menghadirkan destinasi wisata keluarga yang lengkap, edukatif, dan ramah di kantong bagi masyarakat Bogor dan sekitarnya. Berdiri di atas area yang luas dan asri, kami memadukan keseruan taman bermain modern dengan pengalaman berinteraksi langsung bersama alam dan satwa.

                                Kami percaya bahwa waktu berkualitas (quality time) bersama keluarga tidak harus rumit. Dengan konsep "Sekali Bayar, Main Sepuasnya", setiap pengunjung bebas mengeksplorasi puluhan wahana permainan tanpa perlu khawatir biaya tambahan di setiap titik.
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- Pembelian Tiket -->
    <section id="tickets" class="py-20 sm:py-28 bg-[#FAFBF9]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Section Heading -->
            <div class="max-w-2xl mb-14 sm:mb-16">
                <h1 class="text-3xl sm:text-4xl lg:text-3xl font-bold text-[#1C211D] leading-tight">
                    Pilih Tiket
                </h1>

                <p class="text-[#737A74] text-base sm:text-lg leading-relaxed mt-5">
                    Temukan pilihan tiket yang sesuai dengan kebutuhanmu
                    dan nikmati pengalaman seru bersama keluarga maupun teman.
                </p>
            </div>

            <!-- Ticket Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-7 lg:gap-8">

                <!-- Card 1: Regular -->
                <div class="group bg-white rounded-3xl border border-[#E8F3EC] p-7 sm:p-8 shadow-sm hover:shadow-xl hover:-translate-y-2 transition-all duration-300">

                    <!-- Icon -->
                    <div class="w-14 h-14 flex items-center justify-center rounded-2xl bg-[#E8F3EC] text-[#1E6B3B] mb-7">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 7.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0ZM4.5 20.1a7.5 7.5 0 0 1 15 0" />
                        </svg>
                    </div>

                    <!-- Title -->
                    <h3 class="text-2xl font-bold text-[#1C211D] mb-3">
                        Tiket Reguler
                    </h3>

                    <p class="text-sm text-[#737A74] leading-relaxed mb-7">
                        Pilihan tepat untuk kamu yang ingin menikmati
                        keseruan dan berbagai pengalaman di dalam park.
                    </p>

                    <!-- Price -->
                    <div class="border-y border-[#E8F3EC] py-6 mb-7">
                        <p class="text-sm text-[#737A74] mb-2">Harga tiket</p>
                        <div class="flex items-baseline gap-1">
                            <span class="text-sm font-medium text-[#1C211D]">Rp</span>
                            <span class="text-3xl font-bold text-[#1E6B3B]">
                                XX.XXX
                            </span>
                        </div>
                        <p class="text-xs text-[#737A74] mt-2">Per orang</p>
                    </div>

                    <!-- Features -->
                    <div class="space-y-4 mb-8">
                        <p class="text-sm font-semibold text-[#1C211D]">
                            Informasi Tiket
                        </p>

                        <div class="flex items-start gap-3 text-sm text-[#737A74]">
                            <span class="text-[#68B647] mt-0.5">✓</span>
                            <span>Akses masuk ke area park</span>
                        </div>

                        <div class="flex items-start gap-3 text-sm text-[#737A74]">
                            <span class="text-[#68B647] mt-0.5">✓</span>
                            <span>Ketentuan penggunaan tiket</span>
                        </div>

                        <div class="flex items-start gap-3 text-sm text-[#737A74]">
                            <span class="text-[#68B647] mt-0.5">✓</span>
                            <span>Informasi fasilitas yang tersedia</span>
                        </div>
                    </div>

                    <!-- Button -->
                    <a href="#"
                        class="flex items-center justify-center gap-2 w-full py-4 rounded-xl border border-[#1E6B3B] text-[#1E6B3B] font-semibold text-sm hover:bg-[#1E6B3B] hover:text-white transition-all duration-300">
                        Pilih Tiket
                        <span>&rarr;</span>
                    </a>

                </div>

                <!-- Card 3: Group -->
                <div class="group bg-white rounded-3xl border border-[#E8F3EC] p-7 sm:p-8 shadow-sm hover:shadow-xl hover:-translate-y-2 transition-all duration-300">

                    <!-- Icon -->
                    <div class="w-14 h-14 flex items-center justify-center rounded-2xl bg-[#E8F3EC] text-[#1E6B3B] mb-7">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2M10 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM20 8v6m3-3h-6" />
                        </svg>
                    </div>

                    <!-- Title -->
                    <h3 class="text-2xl font-bold text-[#1C211D] mb-3">
                        Tiket Rombongan
                    </h3>

                    <p class="text-sm text-[#737A74] leading-relaxed mb-7">
                        Pilihan untuk kunjungan bersama teman,
                        komunitas, maupun kelompok lainnya.
                    </p>

                    <!-- Price -->
                    <div class="border-y border-[#E8F3EC] py-6 mb-7">
                        <p class="text-sm text-[#737A74] mb-2">Harga tiket</p>
                        <div class="flex items-baseline gap-1">
                            <span class="text-3xl font-bold text-[#1E6B3B]">
                                Hubungi Kami
                            </span>
                        </div>
                        <p class="text-xs text-[#737A74] mt-2">Informasi harga rombongan</p>
                    </div>

                    <!-- Features -->
                    <div class="space-y-4 mb-8">
                        <p class="text-sm font-semibold text-[#1C211D]">
                            Informasi Paket
                        </p>

                        <div class="flex items-start gap-3 text-sm text-[#737A74]">
                            <span class="text-[#68B647] mt-0.5">✓</span>
                            <span>Pilihan kunjungan kelompok</span>
                        </div>

                        <div class="flex items-start gap-3 text-sm text-[#737A74]">
                            <span class="text-[#68B647] mt-0.5">✓</span>
                            <span>Informasi ketentuan rombongan</span>
                        </div>

                        <div class="flex items-start gap-3 text-sm text-[#737A74]">
                            <span class="text-[#68B647] mt-0.5">✓</span>
                            <span>Konsultasi kebutuhan kunjungan</span>
                        </div>
                    </div>

                    <!-- Button -->
                    <a href="#"
                        class="flex items-center justify-center gap-2 w-full py-4 rounded-xl border border-[#1E6B3B] text-[#1E6B3B] font-semibold text-sm hover:bg-[#1E6B3B] hover:text-white transition-all duration-300">
                        Hubungi Kami
                        <span>&rarr;</span>
                    </a>

                </div>

            </div>

            <!-- Additional Information -->
            <div class="mt-14 sm:mt-16 p-6 sm:p-8 rounded-2xl bg-[#E8F3EC] flex flex-col sm:flex-row items-start sm:items-center justify-between gap-5">

                <div>
                    <h3 class="text-lg font-bold text-[#1E6B3B] mb-2">
                        Butuh informasi lebih lanjut?
                    </h3>

                    <p class="text-sm text-[#737A74] leading-relaxed">
                        Hubungi tim kami untuk mengetahui informasi
                        tiket, fasilitas, dan ketentuan kunjungan.
                    </p>
                </div>

                <a href="#"
                    class="inline-flex items-center gap-2 px-6 py-3.5 rounded-xl bg-[#1E6B3B] text-white text-sm font-semibold hover:bg-[#18552F] transition shrink-0">
                    Hubungi Kami
                    <span>&rarr;</span>
                </a>

            </div>

        </div>
    </section>

    <!-- Fasilitas -->
    <section id="facilities" class="py-16 sm:py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="space-y-24 sm:space-y-28 my-3" id="facilities-container">

                <div class="facility-row flex flex-col lg:flex-row gap-10 lg:gap-16 xl:gap-20 items-center">

                    <!-- Image -->
                    <div class="w-full lg:w-1/2 facility-image">
                        <div class="relative rounded-3xl overflow-hidden aspect-[4/3] group shadow-2xl border border-slate-200">

                            <div class="absolute inset-0 bg-amber-500/20 translate-x-4 translate-y-4 rounded-3xl z-[-1] transition-transform duration-500 group-hover:translate-x-6 group-hover:translate-y-6"></div>

                            <img
                                src="{{ asset('assets/rainbow-slide.webp') }}"
                                alt="Testing"
                                class="relative w-full h-full object-cover z-10 group-hover:scale-105 transition-transform duration-700 ease-out">
                        </div>
                    </div>

                    <!-- Text -->
                    <div class="w-full lg:w-1/2 facility-text relative lg:pl-2">

                        <span class="block text-7xl sm:text-8xl font-black text-slate-100 mb-2 select-none leading-none">
                            01
                        </span>

                        <div class="w-16 h-1.5 bg-amber-500 rounded-full mb-6"></div>

                        <h3 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mb-5 leading-tight">
                            Perosotan Pelangi
                        </h3>

                        <p class="text-slate-600 text-base sm:text-lg leading-8 mb-8 max-w-xl">
                            Deskripsi fasilitas semacam ini. Jelaskan pengalaman
                            menarik yang bisa didapatkan pengunjung ketika
                            mencoba wahana atau menggunakan fasilitas ini.
                        </p>

                        <a href="#" class="inline-flex items-center gap-2 text-amber-600 font-bold hover:text-amber-700 transition">
                            <span>Jelajahi Wahana</span>
                            <span class="text-xl leading-none">&rarr;</span>
                        </a>

                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- 3. Services Section (Section 7) -->
    <section id="services" class="py-16 sm:py-24 bg-brand-offwhite">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 sm:mb-16 gap-6">
                <div class="max-w-2xl">
                    <h2 class="font-heading font-bold text-2xl sm:text-3xl lg:text-4xl text-brand-dark tracking-tight">
                        Info Kunjungan
                    </h2>
                </div>
            </div>

            <!-- Card Grid (4 Services) -->
            <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-3 max-w-6xl mx-auto gap-6 sm:gap-8">
                <!-- Service 1 -->
                <div class="bg-white rounded-3xl p-7 border border-gray-100 shadow-soft-sm hover:shadow-soft hover:-translate-y-1.5 transition-all duration-300 flex flex-col justify-between group">
                    <div>
                        <div class="w-14 h-14 rounded-2xl bg-brand-tertiary text-brand-primary flex items-center justify-center mb-6 group-hover:bg-brand-primary group-hover:text-white transition-colors duration-300">
                            <!-- Drone / Tech Icon -->
                            <i class="fa-solid fa-clock" style="color: rgb(255, 255, 255);"></i>
                        </div>
                        <h3 class="font-heading font-bold text-xl text-brand-dark group-hover:text-brand-primary transition-colors mb-3">
                            Jam Buka
                        </h3>
                        <p class="text-base text-brand-muted leading-relaxed">
                            ● Weekday : 09.00 s.d 17.45 <br>
                            ● Weekend : 08.00 s.d 17.45
                        </p>
                    </div>
                    <div class="pt-6 mt-6 border-t border-gray-100 flex items-center text-xs font-semibold text-brand-primary group-hover:text-brand-secondary transition-colors">
                    </div>
                </div>

                <!-- Service 2 -->
                <div class="bg-white rounded-3xl p-7 border border-gray-100 shadow-soft-sm hover:shadow-soft hover:-translate-y-1.5 transition-all duration-300 flex flex-col justify-between group">
                    <div>
                        <div class="w-14 h-14 rounded-2xl bg-brand-tertiary text-brand-primary flex items-center justify-center mb-6 group-hover:bg-brand-primary group-hover:text-white transition-colors duration-300">
                            <i class="fa-solid fa-location-dot" style="color: rgb(255, 255, 255);"></i>
                        </div>
                        <h3 class="font-heading font-bold text-lg text-brand-dark group-hover:text-brand-primary transition-colors mb-3">
                            Lokasi
                        </h3>
                        <p class="text-sm text-brand-muted leading-relaxed">
                            ● Jl. Raya Rumpin Leuwililiang, RT.003/RW.001, Rabak, Kec. Rumpin, Kabupaten Bogor, Jawa Barat 16350
                        </p>
                    </div>
                    <div class="pt-6 mt-6 border-t border-gray-100 flex items-center text-xs font-semibold text-brand-primary group-hover:text-brand-secondary transition-colors">

                    </div>
                </div>

                <!-- Service 3 -->
                <div class="bg-white rounded-3xl p-7 border border-gray-100 shadow-soft-sm hover:shadow-soft hover:-translate-y-1.5 transition-all duration-300 flex flex-col justify-between group">
                    <div>
                        <div class="w-14 h-14 rounded-2xl bg-brand-tertiary text-brand-primary flex items-center justify-center mb-6 group-hover:bg-brand-primary group-hover:text-white transition-colors duration-300">
                            <i class="fa-solid fa-file" style="color: rgb(255, 255, 255);"></i>
                        </div>
                        <h3 class="font-heading font-bold text-lg text-brand-dark group-hover:text-brand-primary transition-colors mb-3">
                            Ketentuan
                        </h3>
                        <p class="text-sm text-brand-muted leading-relaxed">
                            ● Tiket berlaku hanya untuk tanggal kunjungan yang dipilih saat pemesanan. <br>
                            ● E-ticket terbit setelah pembayaran terverifikasi. Tunjukkan QR code atau kode booking di pintu masuk. <br>
                            ● Satu e-ticket hanya dapat digunakan satu kali.
                        </p>
                    </div>
                    <div class="pt-6 mt-6 border-t border-gray-100 flex items-center text-xs font-semibold text-brand-primary group-hover:text-brand-secondary transition-colors">
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- 6. Video / About Section (Section 11) -->
    <section id="about" class="py-16 sm:py-24 bg-white" x-data="{ videoOpen: false }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="text-center max-w-3xl mx-auto mb-12 sm:mb-16">
                <span class="inline-block text-xs font-semibold uppercase tracking-wider text-brand-primary bg-brand-tertiary px-3.5 py-1.5 rounded-full mb-3">
                    Our People & Park
                </span>
                <h2 class="font-heading font-bold text-2xl sm:text-3xl lg:text-4xl text-brand-dark tracking-tight">
                    Where Agricultural Science Meets Nature's Bounty
                </h2>
                <p class="mt-3 text-sm sm:text-base text-brand-muted leading-relaxed">
                    Located in Rumpin, Bogor, The Nice Park serves as both an active agricultural research center and a community retreat demonstrating the future of sustainable food production.
                </p>
            </div>

            <!-- Wide Video / Image Container -->
            <div class="relative w-full h-[400px] sm:h-[520px] lg:h-[600px] rounded-3xl sm:rounded-[2.5rem] overflow-hidden shadow-soft-lg group cursor-pointer"
                @click="videoOpen = true">

                <!-- Authentic Agricultural Team & Park Photo -->
                <img src="https://images.unsplash.com/photo-1595974482597-4b8da8879bc5?auto=format&fit=crop&w=1600&q=80"
                    alt="Agricultural Team and Farmers Collaborating in Green Park"
                    class="w-full h-full object-cover object-center transform transition-transform duration-700 group-hover:scale-105"
                    loading="lazy" />

                <!-- Darkening Gradient Overlay -->
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-black/20"></div>

                <!-- Centered Play Button -->
                <div class="absolute inset-0 flex flex-col items-center justify-center text-center z-10 px-4">
                    <div class="relative flex items-center justify-center">
                        <!-- Ripple Effect Ring -->
                        <span class="absolute w-20 h-20 sm:w-24 sm:h-24 rounded-full bg-brand-secondary/40 animate-ping"></span>

                        <!-- Play Button Circle -->
                        <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-brand-primary group-hover:bg-brand-secondary text-white shadow-soft-lg flex items-center justify-center transition-transform duration-300 transform group-hover:scale-110">
                            <svg class="w-6 h-6 sm:w-8 sm:h-8 translate-x-0.5 fill-current" viewBox="0 0 24 24">
                                <path d="M8 5v14l11-7z" />
                            </svg>
                        </div>
                    </div>
                    <span class="mt-4 font-heading font-bold text-base sm:text-lg text-white tracking-wide drop-shadow-md">
                        Watch Company Story & Agropark Tour
                    </span>
                    <span class="text-xs text-gray-300 mt-1">
                        4 minutes • The Nice Park Rumpin Documentary
                    </span>
                </div>
            </div>

            <!-- Video Modal Preview -->
            <div x-show="videoOpen"
                x-cloak
                class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm"
                @keydown.escape.window="videoOpen = false">
                <div class="relative w-full max-w-4xl bg-brand-dark rounded-3xl overflow-hidden shadow-2xl border border-white/20"
                    @click.away="videoOpen = false">
                    <div class="flex items-center justify-between p-4 border-b border-white/10 text-white">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-brand-secondary"></span>
                            <span class="font-heading font-semibold text-sm">The Nice Park Rumpin Overview</span>
                        </div>
                        <button @click="videoOpen = false" class="text-gray-400 hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                    <div class="aspect-video w-full bg-black flex items-center justify-center">
                        <iframe class="w-full h-full"
                            src="https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ?autoplay=0"
                            title="The Nice Park Rumpin Experience"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen>
                        </iframe>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- 7. Success Stories / Testimonials (Section 10) -->
    <section id="stories" class="py-16 sm:py-24 bg-brand-offwhite">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="text-center max-w-3xl mx-auto mb-14 sm:mb-16">
                <span class="inline-block text-xs font-semibold uppercase tracking-wider text-brand-primary bg-brand-tertiary px-3.5 py-1.5 rounded-full mb-3">
                    Voices from the Field
                </span>
                <h2 class="font-heading font-bold text-2xl sm:text-3xl lg:text-4xl text-brand-dark tracking-tight">
                    Farming Success Stories & Partner Experiences
                </h2>
                <p class="mt-3 text-sm sm:text-base text-brand-muted leading-relaxed">
                    Real results shared by local farm owners, agritech managers, and cooperative leaders working alongside The Nice Park.
                </p>
            </div>

            <!-- Horizontal Testimonials Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                <!-- Testimonial 1 -->
                <div class="bg-white rounded-3xl p-8 border border-gray-100 shadow-soft-sm hover:shadow-soft transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <!-- 5 Star Rating -->
                        <div class="flex items-center space-x-1 text-brand-accent mb-5">
                            @for ($i = 0; $i < 5; $i++)
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                                @endfor
                        </div>
                        <p class="text-sm text-brand-dark italic leading-relaxed mb-6">
                            "Adopting The Nice Park’s biological soil restoration protocol cut our synthetic nitrogen usage by 60% in year one. Our heirloom chili yield is sweeter, denser, and fetches premium pricing at organic markets in Jakarta."
                        </p>
                    </div>

                    <div class="flex items-center gap-4 pt-6 border-t border-gray-100">
                        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=150&q=80"
                            alt="Bambang Soekarno"
                            class="w-12 h-12 rounded-full object-cover shadow-soft-sm"
                            loading="lazy" />
                        <div>
                            <h3 class="font-heading font-bold text-sm text-brand-dark">
                                Bambang Soekarno
                            </h3>
                            <p class="text-xs text-brand-muted">
                                Head of Rumpin Agro Cooperative
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Testimonial 2 -->
                <div class="bg-white rounded-3xl p-8 border border-gray-100 shadow-soft-sm hover:shadow-soft transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <!-- 5 Star Rating -->
                        <div class="flex items-center space-x-1 text-brand-accent mb-5">
                            @for ($i = 0; $i < 5; $i++)
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                                @endfor
                        </div>
                        <p class="text-sm text-brand-dark italic leading-relaxed mb-6">
                            "Their low-pressure drip irrigation advice prevented major water shortages on our hillside terrace during last summer's dry spell. The agronomy workshops gave our younger farm operators huge confidence."
                        </p>
                    </div>

                    <div class="flex items-center gap-4 pt-6 border-t border-gray-100">
                        <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=150&q=80"
                            alt="Siti Rahmawati"
                            class="w-12 h-12 rounded-full object-cover shadow-soft-sm"
                            loading="lazy" />
                        <div>
                            <h3 class="font-heading font-bold text-sm text-brand-dark">
                                Siti Rahmawati
                            </h3>
                            <p class="text-xs text-brand-muted">
                                Director, West Java Organic Orchards
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Testimonial 3 -->
                <div class="bg-white rounded-3xl p-8 border border-gray-100 shadow-soft-sm hover:shadow-soft transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <!-- 5 Star Rating -->
                        <div class="flex items-center space-x-1 text-brand-accent mb-5">
                            @for ($i = 0; $i < 5; $i++)
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                                @endfor
                        </div>
                        <p class="text-sm text-brand-dark italic leading-relaxed mb-6">
                            "The Nice Park demonstrates that agriculture doesn't have to choose between profitability and eco-preservation. Their agropark model is an outstanding benchmark for Indonesia's rural future."
                        </p>
                    </div>

                    <div class="flex items-center gap-4 pt-6 border-t border-gray-100">
                        <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=150&q=80"
                            alt="Hendrik Wijaya"
                            class="w-12 h-12 rounded-full object-cover shadow-soft-sm"
                            loading="lazy" />
                        <div>
                            <h3 class="font-heading font-bold text-sm text-brand-dark">
                                Hendrik Wijaya
                            </h3>
                            <p class="text-xs text-brand-muted">
                                Agritech Enterprise Consultant
                            </p>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- 8. Interactive Call to Action Banner -->
    <section class="py-12 sm:py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="relative bg-gradient-to-br from-brand-primary via-[#16552e] to-[#0f3d20] rounded-3xl sm:rounded-[2.5rem] p-8 sm:p-14 lg:p-16 text-white overflow-hidden shadow-soft-lg">

                <!-- Background Geometric Accents -->
                <div class="absolute -right-24 -top-24 w-96 h-96 rounded-full bg-brand-secondary/20 blur-3xl pointer-events-none"></div>
                <div class="absolute -left-20 -bottom-20 w-80 h-80 rounded-full bg-brand-accent/15 blur-2xl pointer-events-none"></div>

                <div class="relative z-10 max-w-3xl">
                    <span class="inline-block text-xs font-semibold uppercase tracking-wider text-brand-accent bg-white/10 px-3.5 py-1.5 rounded-full mb-4 border border-white/15">
                        Start Your Green Transition
                    </span>
                    <h2 class="font-heading font-extrabold text-2xl sm:text-4xl lg:text-5xl tracking-tight leading-tight mb-4">
                        Ready to Cultivate Sustainable Success Together?
                    </h2>
                    <p class="text-sm sm:text-base text-gray-200 leading-relaxed mb-8 max-w-2xl">
                        Whether you are a local grower seeking regenerative guidance, an educational institution scheduling an agropark field trip, or a partner exploring agribusiness cooperation, our team is ready to welcome you.
                    </p>

                    <div class="flex flex-col sm:flex-row items-center gap-4">
                        <a href="mailto:contact@theniceparkrumpin.com"
                            class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-3.5 rounded-full font-heading font-bold text-sm text-brand-dark bg-brand-accent hover:bg-yellow-400 transition-all duration-200 shadow-soft">
                            Schedule a Consultation
                        </a>
                        <a href="#about"
                            class="w-full sm:w-auto inline-flex items-center justify-center px-7 py-3.5 rounded-full font-medium text-sm text-white bg-white/15 hover:bg-white/25 border border-white/25 transition-all duration-200">
                            Visit The Nice Park
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>

</x-app-layout>