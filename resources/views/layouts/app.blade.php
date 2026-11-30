<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? config('app.name', 'The Nice Park Rumpin - Tiket & Wisata Rekreasi Keluarga') }}</title>

    <!-- Typography: Montserrat (Headings) & Poppins (Body) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,500;0,600;0,700;0,800;1,600;1,700&family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">

    <link rel="icon" type="image/x-icon" href="{{ asset('assets/logo-niceparkrumpin.png') }}">

    <script src="https://kit.fontawesome.com/ef1f748698.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased text-brand-dark bg-white selection:bg-brand-tertiary selection:text-brand-primary min-h-screen flex flex-col">

    <!-- Modern Pill-Shaped Navigation Bar -->
    <header x-data="{ mobileMenuOpen: false, scrolled: false }"
        x-init="window.addEventListener('scroll', () => { scrolled = window.scrollY > 20 })"
        class="fixed top-0 inset-x-0 z-50 transition-all duration-300 pt-3 sm:pt-4 px-3 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <nav :class="scrolled ? 'bg-white/95 backdrop-blur-md shadow-soft border-gray-200/80' : 'bg-white/90 backdrop-blur-sm shadow-soft-sm border-white/60'"
                class="flex items-center justify-between px-4 sm:px-6 py-2.5 sm:py-3 rounded-full border transition-all duration-300">

                <!-- Left: Brand Logo & Name -->
                <a href="{{ url('/') }}" class="flex items-center gap-3 group focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary rounded-full pr-2">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center text-white shadow-soft transition-transform duration-300 group-hover:scale-105">
                        <img src="{{ asset('assets/logo-niceparkrumpin.png') }}" alt="The Nice Park Rumpin Logo" class="w-full h-full object-cover rounded-full">
                    </div>
                    <div class="flex flex-col text-left">
                        <span class="font-heading font-bold text-base sm:text-lg tracking-tight text-brand-dark group-hover:text-brand-primary transition-colors">
                            The Nice Park
                        </span>
                        <span class="text-[10px] sm:text-[11px] font-medium tracking-wider uppercase text-brand-muted -mt-0.5">
                            Playground & Mini Zoo
                        </span>
                    </div>
                </a>

                <!-- Center: Navigation Links -->
                <div class="hidden md:flex items-center space-x-1 lg:space-x-2 text-sm font-medium text-brand-dark">
                    <a href="{{ url('/#hero') }}" class="px-3 py-1.5 rounded-full hover:text-brand-primary hover:bg-brand-tertiary/60 transition-all">Beranda</a>
                    <a href="{{ url('/#about') }}" class="px-3 py-1.5 rounded-full hover:text-brand-primary hover:bg-brand-tertiary/60 transition-all">Tentang Park</a>
                    <a href="{{ route('tickets.index') }}" class="px-3 py-1.5 rounded-full hover:text-brand-primary hover:bg-brand-tertiary/60 transition-all">Pilihan Tiket</a>
                    <a href="{{ url('/#facilities') }}" class="px-3 py-1.5 rounded-full hover:text-brand-primary hover:bg-brand-tertiary/60 transition-all">Fasilitas</a>
                </div>

                <!-- Right: Contact / Auth Button -->
                <div class="hidden md:flex items-center gap-3">
                    @auth
                    @if(auth()->user()->canAccessAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-white bg-brand-primary hover:bg-brand-primary-dark px-3.5 py-1.5 rounded-full shadow-sm transition-colors">
                        <i class="fa-solid fa-chart-pie"></i>
                        <span>Panel Admin</span>
                    </a>
                    @else
                    <a href="{{ route('orders.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-brand-primary hover:bg-brand-tertiary px-3 py-1.5 rounded-full transition-colors">
                        <i class="fa-solid fa-receipt"></i>
                        <span>Pesanan Saya</span>
                    </a>
                    <a href="{{ route('school-requests.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-brand-primary hover:bg-brand-tertiary px-3 py-1.5 rounded-full transition-colors">
                        <i class="fa-solid fa-graduation-cap"></i>
                        <span>Rombongan</span>
                    </a>
                    @endif

                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-xs text-brand-muted hover:text-brand-danger px-2 py-1.5 transition-colors" title="Keluar">
                            Keluar
                        </button>
                    </form>
                    @else
                    <a href="{{ route('login') }}" class="text-sm font-medium text-brand-dark hover:text-brand-primary px-3 py-1.5 transition-colors">
                        Masuk
                    </a>
                    @endauth

                    <a href="{{ route('tickets.index') }}"
                        class="inline-flex items-center justify-center px-5 py-2.5 text-xs sm:text-sm font-semibold tracking-wide text-brand-ink bg-brand-accent hover:bg-brand-accent-dark rounded-full shadow-sm transition-all duration-200 active:scale-95">
                        Pesan Tiket
                    </a>
                </div>

                <!-- Mobile Menu Hamburger Button -->
                <div class="flex items-center md:hidden">
                    <button @click="mobileMenuOpen = !mobileMenuOpen"
                        type="button"
                        class="inline-flex items-center justify-center p-2 rounded-full text-brand-dark hover:bg-brand-tertiary hover:text-brand-primary focus:outline-none transition-colors"
                        aria-label="Toggle navigation menu">
                        <svg x-show="!mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <svg x-show="mobileMenuOpen" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </nav>

            <!-- Mobile Navigation Dropdown -->
            <div x-show="mobileMenuOpen"
                x-cloak
                @click.away="mobileMenuOpen = false"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 -translate-y-4"
                x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 translate-y-0"
                x-transition:leave-end="opacity-0 -translate-y-4"
                class="md:hidden mt-2 p-4 bg-white/95 backdrop-blur-md rounded-3xl shadow-soft border border-gray-100 space-y-2">
                <a @click="mobileMenuOpen = false" href="{{ url('/#hero') }}" class="block px-4 py-2 text-sm font-medium text-brand-dark hover:bg-brand-tertiary hover:text-brand-primary rounded-2xl transition-colors">Beranda</a>
                <a @click="mobileMenuOpen = false" href="{{ url('/#about') }}" class="block px-4 py-2 text-sm font-medium text-brand-dark hover:bg-brand-tertiary hover:text-brand-primary rounded-2xl transition-colors">Tentang Park</a>
                <a @click="mobileMenuOpen = false" href="{{ route('tickets.index') }}" class="block px-4 py-2 text-sm font-medium text-brand-dark hover:bg-brand-tertiary hover:text-brand-primary rounded-2xl transition-colors">Pilihan Tiket</a>
                <a @click="mobileMenuOpen = false" href="{{ url('/#facilities') }}" class="block px-4 py-2 text-sm font-medium text-brand-dark hover:bg-brand-tertiary hover:text-brand-primary rounded-2xl transition-colors">Fasilitas</a>
                <a @click="mobileMenuOpen = false" href="{{ url('/#services') }}" class="block px-4 py-2 text-sm font-medium text-brand-dark hover:bg-brand-tertiary hover:text-brand-primary rounded-2xl transition-colors">Info Kunjungan</a>
                <div class="pt-3 border-t border-gray-100 flex flex-col gap-2">
                    @auth
                    @if(auth()->user()->canAccessAdmin())
                    <a @click="mobileMenuOpen = false" href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-sm font-medium text-brand-primary hover:bg-brand-tertiary rounded-2xl transition-colors">Panel Admin</a>
                    @else
                    <a @click="mobileMenuOpen = false" href="{{ route('orders.index') }}" class="block px-4 py-2 text-sm font-medium text-brand-primary hover:bg-brand-tertiary rounded-2xl transition-colors">Pesanan Saya</a>
                    <a @click="mobileMenuOpen = false" href="{{ route('school-requests.index') }}" class="block px-4 py-2 text-sm font-medium text-brand-primary hover:bg-brand-tertiary rounded-2xl transition-colors">Rombongan Sekolah</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left px-4 py-2 text-sm text-brand-muted hover:text-red-600 rounded-2xl transition-colors">Keluar</button>
                    </form>
                    @else
                    <a @click="mobileMenuOpen = false" href="{{ route('login') }}" class="block px-4 py-2 text-sm font-medium text-brand-dark hover:bg-brand-tertiary rounded-2xl transition-colors">Masuk</a>
                    <a @click="mobileMenuOpen = false" href="{{ route('register') }}" class="block px-4 py-2 text-sm font-medium text-brand-dark hover:bg-brand-tertiary rounded-2xl transition-colors">Daftar</a>
                    @endauth
                    <a @click="mobileMenuOpen = false" href="{{ route('tickets.index') }}" class="block w-full text-center px-4 py-2.5 text-sm font-semibold text-brand-ink bg-brand-accent rounded-full hover:bg-brand-accent-dark transition-colors">Pesan Tiket Sekarang</a>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="flex-grow pt-20 sm:pt-24">
        {{ $slot ?? '' }}
        @yield('content')
    </main>

    <!-- Nature-Inspired Footer -->
    <footer id="contact" class="bg-[#152319] text-white pt-16 pb-12 mt-20 border-t border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Top Footer Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 lg:gap-8 mb-14">

                <!-- Col 1: Brand & Description -->
                <div class="lg:col-span-2 space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center text-white bg-white p-0.5">
                            <img src="{{ asset('assets/logo-niceparkrumpin.png') }}" alt="The Nice Park Rumpin Logo" class="w-full h-full object-cover rounded-full">
                        </div>
                        <span class="font-heading font-bold text-xl tracking-tight text-white">
                            The Nice Park Rumpin
                        </span>
                    </div>
                    <p class="text-sm text-gray-300 leading-relaxed max-w-sm">
                        Eksplorasi, bermain, dan berinteraksi dengan alam di The Nice Park Rumpin. Destinasi wisata keluarga terlengkap dengan wahana edukatif, satwa jinak, playground, dan fasilitas ramah anak.
                    </p>
                </div>

                <!-- Col 2: Navigation Links -->
                <div class="space-y-4">
                    <h4 class="font-heading font-semibold text-sm tracking-wider uppercase text-white/90">
                        Navigasi Cepat
                    </h4>
                    <ul class="space-y-2.5 text-sm text-gray-300">
                        <li><a href="{{ url('/#hero') }}" class="hover:text-brand-secondary transition-colors">Beranda</a></li>
                        <li><a href="{{ url('/#about') }}" class="hover:text-brand-secondary transition-colors">Tentang Park</a></li>
                        <li><a href="{{ route('tickets.index') }}" class="hover:text-brand-secondary transition-colors">Pilihan Tiket</a></li>
                        <li><a href="{{ url('/#facilities') }}" class="hover:text-brand-secondary transition-colors">Fasilitas</a></li>
                        <li><a href="{{ url('/#services') }}" class="hover:text-brand-secondary transition-colors">Info Kunjungan</a></li>
                    </ul>
                </div>

                <!-- Col 3: Contact & Location Info -->
                <div class="space-y-4">
                    <h4 class="font-heading font-semibold text-sm tracking-wider uppercase text-white/90">
                        Lokasi & Kontak
                    </h4>
                    <div class="space-y-3 text-sm text-gray-300">
                        <div class="flex items-start gap-2.5">
                            <i class="fa-solid fa-location-dot text-brand-secondary shrink-0 mt-1"></i>
                            <span>Jl. Raya Rumpin Leuwiliang, RT.003/RW.001, Rabak, Kec. Rumpin, Kabupaten Bogor, Jawa Barat 16350</span>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <i class="fa-solid fa-envelope text-brand-secondary shrink-0"></i>
                            <a href="mailto:kontak@theniceparkrumpin.com" class="hover:text-brand-secondary transition-colors">kontak@theniceparkrumpin.com</a>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <i class="fa-solid fa-phone text-brand-secondary shrink-0"></i>
                            <span>+62 812-3456-7890</span>
                        </div>
                        <div class="pt-2 text-xs text-brand-tertiary/80 leading-relaxed">
                            ● Hari Kerja (Weekday) : 09.00 – 17.45 WIB <br>
                            ● Akhir Pekan (Weekend) : 08.00 – 17.45 WIB
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Bar -->
            <div class="pt-8 border-t border-white/10 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-gray-400">
                <p>&copy; {{ date('Y') }} The Nice Park Rumpin. Hak cipta dilindungi.</p>
                <div class="flex items-center gap-6">
                    <a href="{{ url('/#services') }}" class="hover:text-brand-secondary transition-colors">Ketentuan Kunjungan</a>
                    <a href="{{ route('tickets.index') }}" class="hover:text-brand-secondary transition-colors">Beli Tiket Online</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- SweetAlert Flash Handler -->
    @if (session('success') || session('swal_success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('success') ?? session('swal_success') }}',
                confirmButtonColor: '#1E6B3B',
                confirmButtonText: 'OK',
                timer: 4000,
                timerProgressBar: true,
            });
        </script>
    @endif
    @if (session('error') || session('swal_error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: '{{ session('error') ?? session('swal_error') }}',
                confirmButtonColor: '#1E6B3B',
                confirmButtonText: 'Tutup',
            });
        </script>
    @endif
    @if (session('warning'))
        <script>
            Swal.fire({
                icon: 'warning',
                title: 'Perhatian!',
                text: '{{ session('warning') }}',
                confirmButtonColor: '#1E6B3B',
                confirmButtonText: 'OK',
            });
        </script>
    @endif

</body>

</html>