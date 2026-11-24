<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? config('app.name', 'The Nice Park Rumpin - Modern Sustainable Agriculture') }}</title>

    <!-- Typography: Montserrat (Headings) & Poppins (Body) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,500;0,600;0,700;0,800;1,600;1,700&family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">

    <link rel="icon" type="image/x-icon" href="{{ asset('assets/logo-niceparkrumpin.png') }}">

    <script src="https://kit.fontawesome.com/ef1f748698.js" crossorigin="anonymous"></script>

    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased text-brand-dark bg-white selection:bg-brand-tertiary selection:text-brand-primary min-h-screen flex flex-col">

    <!-- Modern Pill-Shaped Navigation Bar (Section 4) -->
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
                    <a href="{{ url('/#hero') }}" class="px-3 py-1.5 rounded-full hover:text-brand-primary hover:bg-brand-tertiary/60 transition-all">Home</a>
                    <a href="{{ url('/#about') }}" class="px-3 py-1.5 rounded-full hover:text-brand-primary hover:bg-brand-tertiary/60 transition-all">About</a>
                    <a href="{{ url('/#services') }}" class="px-3 py-1.5 rounded-full hover:text-brand-primary hover:bg-brand-tertiary/60 transition-all">Solutions</a>
                    <a href="{{ url('/#methods') }}" class="px-3 py-1.5 rounded-full hover:text-brand-primary hover:bg-brand-tertiary/60 transition-all">Methods</a>
                    <a href="{{ url('/#benefits') }}" class="px-3 py-1.5 rounded-full hover:text-brand-primary hover:bg-brand-tertiary/60 transition-all">Benefits</a>
                    <a href="{{ url('/#stories') }}" class="px-3 py-1.5 rounded-full hover:text-brand-primary hover:bg-brand-tertiary/60 transition-all">Stories</a>
                </div>

                <!-- Right: Contact / Auth Button -->
                <div class="hidden md:flex items-center gap-3">
                    @auth
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 text-sm font-medium text-brand-primary hover:text-brand-secondary px-3 py-1.5 transition-colors">
                        <span>Dashboard</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-xs text-brand-muted hover:text-red-600 transition-colors">
                            Log Out
                        </button>
                    </form>
                    @else
                    <a href="{{ route('login') }}" class="text-sm font-medium text-brand-dark hover:text-brand-primary px-3 py-1.5 transition-colors">
                        Sign In
                    </a>
                    @endauth

                    <a href="{{ url('/#contact') }}"
                        class="inline-flex items-center justify-center px-5 py-2.5 text-xs sm:text-sm font-semibold tracking-wide text-white bg-brand-primary rounded-full shadow-sm hover:bg-brand-secondary transition-all duration-200 hover:shadow-soft active:scale-95">
                        Contact Us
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
                <a @click="mobileMenuOpen = false" href="{{ url('/#hero') }}" class="block px-4 py-2 text-sm font-medium text-brand-dark hover:bg-brand-tertiary hover:text-brand-primary rounded-2xl transition-colors">Home</a>
                <a @click="mobileMenuOpen = false" href="{{ url('/#about') }}" class="block px-4 py-2 text-sm font-medium text-brand-dark hover:bg-brand-tertiary hover:text-brand-primary rounded-2xl transition-colors">About Us</a>
                <a @click="mobileMenuOpen = false" href="{{ url('/#services') }}" class="block px-4 py-2 text-sm font-medium text-brand-dark hover:bg-brand-tertiary hover:text-brand-primary rounded-2xl transition-colors">Our Solutions</a>
                <a @click="mobileMenuOpen = false" href="{{ url('/#methods') }}" class="block px-4 py-2 text-sm font-medium text-brand-dark hover:bg-brand-tertiary hover:text-brand-primary rounded-2xl transition-colors">Agricultural Methods</a>
                <a @click="mobileMenuOpen = false" href="{{ url('/#benefits') }}" class="block px-4 py-2 text-sm font-medium text-brand-dark hover:bg-brand-tertiary hover:text-brand-primary rounded-2xl transition-colors">Benefits</a>
                <a @click="mobileMenuOpen = false" href="{{ url('/#stories') }}" class="block px-4 py-2 text-sm font-medium text-brand-dark hover:bg-brand-tertiary hover:text-brand-primary rounded-2xl transition-colors">Stories & Testimonials</a>
                <div class="pt-3 border-t border-gray-100 flex flex-col gap-2">
                    @auth
                    <a @click="mobileMenuOpen = false" href="{{ route('dashboard') }}" class="block px-4 py-2 text-sm font-medium text-brand-primary hover:bg-brand-tertiary rounded-2xl transition-colors">Dashboard</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left px-4 py-2 text-sm text-brand-muted hover:text-red-600 rounded-2xl transition-colors">Log Out</button>
                    </form>
                    @else
                    <a @click="mobileMenuOpen = false" href="{{ route('login') }}" class="block px-4 py-2 text-sm font-medium text-brand-dark hover:bg-brand-tertiary rounded-2xl transition-colors">Sign In</a>
                    @endauth
                    <a @click="mobileMenuOpen = false" href="{{ url('/#contact') }}" class="block w-full text-center px-4 py-2.5 text-sm font-semibold text-white bg-brand-primary rounded-full hover:bg-brand-secondary transition-colors">Contact Us</a>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="flex-grow pt-20 sm:pt-24">
        {{ $slot ?? '' }}
        @yield('content')
    </main>

    <!-- Modern Nature-Inspired Footer -->
    <footer id="contact" class="bg-[#152319] text-white pt-16 pb-12 mt-20 border-t border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Top Footer Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-10 lg:gap-8 mb-14">

                <!-- Col 1: Brand & Mission (2 cols on lg) -->
                <div class="lg:col-span-2 space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center text-white">
                            <img src="{{ asset('assets/logo-niceparkrumpin.png') }}" alt="The Nice Park Rumpin Logo" class="w-full h-full object-cover rounded-full">
                        </div>
                        <span class="font-heading font-bold text-xl tracking-tight text-white">
                            The Nice Park Rumpin
                        </span>
                    </div>
                    <p class="text-sm text-gray-300 leading-relaxed max-w-sm">
                        Eksplorasi, Bermain, dan Berinteraksi dengan Alam di The Nice Park Rumpin, Destinasi wisata keluarga terlengkap dengan wahana edukatif, satwa lucu, dan fasilitas ramah anak.
                    </p>
                    <div class="flex items-center gap-2 pt-2">
                    </div>
                </div>

                <!-- Col 2: Navigation Links -->
                <div class="space-y-4">
                    <h4 class="font-heading font-semibold text-sm tracking-wider uppercase text-white/90">
                        Explore
                    </h4>
                    <ul class="space-y-2.5 text-sm text-gray-300">
                        <li><a href="{{ url('/#hero') }}" class="hover:text-brand-secondary transition-colors">Home Overview</a></li>
                        <li><a href="{{ url('/#about') }}" class="hover:text-brand-secondary transition-colors">About Our Park</a></li>
                        <li><a href="{{ url('/#services') }}" class="hover:text-brand-secondary transition-colors">Agricultural Solutions</a></li>
                        <li><a href="{{ url('/#methods') }}" class="hover:text-brand-secondary transition-colors">Our Methods</a></li>
                        <li><a href="{{ url('/#benefits') }}" class="hover:text-brand-secondary transition-colors">Benefits & Value</a></li>
                        <li><a href="{{ url('/#stories') }}" class="hover:text-brand-secondary transition-colors">Farmer Stories</a></li>
                    </ul>
                </div>

                <!-- Col 3: Services & Solutions -->
                <div class="space-y-4">

                </div>

                <!-- Col 4: Contact & Location Info -->
                <div class="space-y-4">
                    <h4 class="font-heading font-semibold text-sm tracking-wider uppercase text-white/90">
                        Visit & Contact
                    </h4>
                    <div class="space-y-3 text-sm text-gray-300">
                        <div class="flex items-start gap-2.5">
                            <svg class="w-4 h-4 text-brand-secondary shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span>Rumpin, Bogor Regency, West Java 16350, Indonesia</span>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-brand-secondary shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            <a href="mailto:contact@theniceparkrumpin.com" class="hover:text-brand-secondary transition-colors">contact@theniceparkrumpin.com</a>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-brand-secondary shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            <span>+62 812-3456-7890</span>
                        </div>
                        <div class="pt-2 text-xs text-brand-tertiary/80">
                            Weekday : 09.00 s.d 17.45 <br>
                            Weekend : 08.00 s.d 17.45
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Bar -->
            <div class="pt-8 border-t border-white/10 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-gray-400">
                <p>© {{ date('Y') }} The Nice Park Rumpin. All rights reserved.</p>
                <div class="flex items-center gap-6">
                    <a href="#" class="hover:text-brand-secondary transition-colors">Privacy Policy</a>
                    <a href="#" class="hover:text-brand-secondary transition-colors">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

</body>

</html>