<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-gray-50">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Panel Admin' }} - The Nice Park Rumpin</title>

    <!-- Typography: Montserrat & Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <link rel="icon" type="image/x-icon" href="{{ asset('assets/logo-niceparkrumpin.png') }}">

    <!-- FontAwesome & SweetAlert2 -->
    <script src="https://kit.fontawesome.com/ef1f748698.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body class="h-full font-sans antialiased text-brand-ink" x-data="{ sidebarOpen: false }">
    <div class="min-h-full flex">
        <!-- Mobile Sidebar Backdrop -->
        <div x-show="sidebarOpen"
             x-transition:enter="transition-opacity ease-linear duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-linear duration-300"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="sidebarOpen = false"
             class="fixed inset-0 bg-brand-ink/50 z-40 lg:hidden"
             x-cloak></div>

        <!-- Sidebar -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
               class="fixed inset-y-0 left-0 z-50 w-64 bg-brand-primary text-white flex flex-col transition-transform duration-300 ease-in-out lg:static lg:inset-auto lg:translate-x-0 shrink-0">
            <!-- Brand Logo -->
            <div class="h-16 flex items-center justify-between px-6 border-b border-brand-primary-dark/60 bg-brand-primary-dark/30">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                    <img src="{{ asset('assets/logo-niceparkrumpin.png') }}" alt="Logo" class="w-9 h-9 rounded-full object-cover shadow-sm bg-white p-0.5">
                    <div class="flex flex-col">
                        <span class="font-heading font-bold text-sm tracking-tight text-white leading-tight">The Nice Park</span>
                        <span class="text-[10px] text-brand-tertiary tracking-wider uppercase font-medium">Panel Pengelola</span>
                    </div>
                </a>
                <button @click="sidebarOpen = false" class="lg:hidden text-white/80 hover:text-white p-1">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <!-- Navigation Links -->
            <nav class="flex-1 overflow-y-auto px-4 py-5 space-y-6">
                <!-- Operasional Section -->
                <div>
                    <span class="px-3 text-[11px] font-semibold text-brand-tertiary/70 tracking-wider uppercase">Operasional</span>
                    <div class="mt-2 space-y-1">
                        <!-- Dashboard -->
                        <a href="{{ route('admin.dashboard') }}"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-white text-brand-primary shadow-sm font-semibold' : 'text-white/90 hover:bg-brand-primary-dark/40 hover:text-white' }}">
                            <i class="fa-solid fa-chart-pie w-5 text-center {{ request()->routeIs('admin.dashboard') ? 'text-brand-primary' : 'text-brand-tertiary' }}"></i>
                            <span>Dashboard</span>
                        </a>

                        <!-- Tiket Umum -->
                        <a href="{{ route('admin.tickets.index') }}"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('admin.tickets.*') ? 'bg-white text-brand-primary shadow-sm font-semibold' : 'text-white/90 hover:bg-brand-primary-dark/40 hover:text-white' }}">
                            <i class="fa-solid fa-ticket w-5 text-center {{ request()->routeIs('admin.tickets.*') ? 'text-brand-primary' : 'text-brand-tertiary' }}"></i>
                            <span>Tiket Umum</span>
                        </a>

                        <!-- Diskon -->
                        <a href="{{ route('admin.discounts.index') }}"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('admin.discounts.*') ? 'bg-white text-brand-primary shadow-sm font-semibold' : 'text-white/90 hover:bg-brand-primary-dark/40 hover:text-white' }}">
                            <i class="fa-solid fa-tags w-5 text-center {{ request()->routeIs('admin.discounts.*') ? 'text-brand-primary' : 'text-brand-tertiary' }}"></i>
                            <span>Diskon & Promo</span>
                        </a>

                        <!-- Daftar Pesanan -->
                        <a href="{{ route('admin.orders.index') }}"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('admin.orders.*') ? 'bg-white text-brand-primary shadow-sm font-semibold' : 'text-white/90 hover:bg-brand-primary-dark/40 hover:text-white' }}">
                            <i class="fa-solid fa-receipt w-5 text-center {{ request()->routeIs('admin.orders.*') ? 'text-brand-primary' : 'text-brand-tertiary' }}"></i>
                            <span>Daftar Pesanan</span>
                        </a>

                        <!-- Pemindai QR Gerbang -->
                        <a href="{{ route('admin.gate.index') }}"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('admin.gate.index') ? 'bg-white text-brand-primary shadow-sm font-semibold' : 'text-white/90 hover:bg-brand-primary-dark/40 hover:text-white' }}">
                            <i class="fa-solid fa-qrcode w-5 text-center {{ request()->routeIs('admin.gate.index') ? 'text-brand-primary' : 'text-brand-tertiary' }}"></i>
                            <span>Pemindai QR Gerbang</span>
                        </a>

                        <!-- Daftar Masuk Gerbang -->
                        <a href="{{ route('admin.gate.entries') }}"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('admin.gate.entries') ? 'bg-white text-brand-primary shadow-sm font-semibold' : 'text-white/90 hover:bg-brand-primary-dark/40 hover:text-white' }}">
                            <i class="fa-solid fa-clipboard-check w-5 text-center {{ request()->routeIs('admin.gate.entries') ? 'text-brand-primary' : 'text-brand-tertiary' }}"></i>
                            <span>Daftar Masuk</span>
                        </a>

                        <!-- Pengajuan Sekolah (Admin & Staff) -->
                        <a href="{{ route('admin.school-requests.index') }}"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('admin.school-requests.*') ? 'bg-white text-brand-primary shadow-sm font-semibold' : 'text-white/90 hover:bg-brand-primary-dark/40 hover:text-white' }}">
                            <i class="fa-solid fa-file-signature w-5 text-center {{ request()->routeIs('admin.school-requests.*') ? 'text-brand-primary' : 'text-brand-tertiary' }}"></i>
                            <span>Pengajuan Sekolah</span>
                        </a>
                    </div>
                </div>

                <!-- Admin Only Section -->
                @if(auth()->user()->isAdmin())
                <div>
                    <span class="px-3 text-[11px] font-semibold text-brand-tertiary/70 tracking-wider uppercase">Manajemen Khusus Admin</span>
                    <div class="mt-2 space-y-1">
                        <!-- Paket Sekolah -->
                        <a href="{{ route('admin.school-packages.index') }}"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('admin.school-packages.*') ? 'bg-white text-brand-primary shadow-sm font-semibold' : 'text-white/90 hover:bg-brand-primary-dark/40 hover:text-white' }}">
                            <i class="fa-solid fa-school w-5 text-center {{ request()->routeIs('admin.school-packages.*') ? 'text-brand-primary' : 'text-brand-tertiary' }}"></i>
                            <span>Paket Sekolah</span>
                        </a>

                        <!-- Fasilitas Park -->
                        <a href="{{ route('admin.facilities.index') }}"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('admin.facilities.*') ? 'bg-white text-brand-primary shadow-sm font-semibold' : 'text-white/90 hover:bg-brand-primary-dark/40 hover:text-white' }}">
                            <i class="fa-solid fa-tree w-5 text-center {{ request()->routeIs('admin.facilities.*') ? 'text-brand-primary' : 'text-brand-tertiary' }}"></i>
                            <span>Fasilitas Park</span>
                        </a>

                        <!-- Kelola Staf -->
                        <a href="{{ route('admin.users.index') }}"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('admin.users.*') ? 'bg-white text-brand-primary shadow-sm font-semibold' : 'text-white/90 hover:bg-brand-primary-dark/40 hover:text-white' }}">
                            <i class="fa-solid fa-users-gear w-5 text-center {{ request()->routeIs('admin.users.*') ? 'text-brand-primary' : 'text-brand-tertiary' }}"></i>
                            <span>Kelola Akun Staf</span>
                        </a>

                        <!-- Laporan Keuangan -->
                        <a href="{{ route('admin.reports.index') }}"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('admin.reports.*') ? 'bg-white text-brand-primary shadow-sm font-semibold' : 'text-white/90 hover:bg-brand-primary-dark/40 hover:text-white' }}">
                            <i class="fa-solid fa-file-invoice-dollar w-5 text-center {{ request()->routeIs('admin.reports.*') ? 'text-brand-primary' : 'text-brand-tertiary' }}"></i>
                            <span>Laporan Keuangan</span>
                        </a>
                    </div>
                </div>
                @endif
            </nav>

            <!-- User Footer Card -->
            <div class="p-4 border-t border-brand-primary-dark/60 bg-brand-primary-dark/30">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-8 h-8 rounded-full bg-brand-tertiary text-brand-primary flex items-center justify-center font-bold text-xs shrink-0">
                            {{ substr(auth()->user()->name ?? 'U', 0, 1) }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-semibold text-white truncate">{{ auth()->user()->name }}</p>
                            <span class="inline-block text-[10px] px-1.5 py-0.5 rounded bg-brand-accent text-brand-ink font-semibold">
                                {{ auth()->user()->role->label() }}
                            </span>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" title="Keluar"
                                class="p-1.5 text-white/70 hover:text-white hover:bg-brand-primary-dark/50 rounded-lg transition-colors">
                            <i class="fa-solid fa-arrow-right-from-bracket"></i>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col min-w-0 overflow-y-auto">
            <!-- Top Navbar -->
            <header class="h-16 bg-white border-b border-brand-border flex items-center justify-between px-4 sm:px-6 lg:px-8 shrink-0">
                <div class="flex items-center gap-4">
                    <button @click="sidebarOpen = true" class="lg:hidden p-2 text-brand-ink hover:bg-gray-100 rounded-lg">
                        <i class="fa-solid fa-bars text-lg"></i>
                    </button>
                    <div>
                        <h1 class="font-heading font-bold text-lg sm:text-xl text-brand-ink leading-tight">
                            {{ $header ?? 'Panel Pengelola' }}
                        </h1>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <a href="{{ url('/') }}" target="_blank"
                       class="inline-flex items-center gap-2 px-3 py-1.5 text-xs font-medium text-brand-muted hover:text-brand-primary hover:bg-brand-tertiary rounded-lg border border-brand-border transition-colors">
                        <i class="fa-solid fa-globe"></i>
                        <span class="hidden sm:inline">Lihat Website</span>
                    </a>
                </div>
            </header>

            <!-- Page Body -->
            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                {{ $slot ?? '' }}
                @yield('content')
            </main>
        </div>
    </div>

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
                showClass: { popup: 'swal2-show' },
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

    <!-- SweetAlert Delete Confirmation Helper -->
    <script>
        function confirmDelete(formId, itemName) {
            Swal.fire({
                icon: 'warning',
                title: 'Hapus Data?',
                html: 'Data <strong>' + itemName + '</strong> akan dihapus secara permanen dan tidak bisa dikembalikan.',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6b7280',
                confirmButtonText: '<i class="fa-solid fa-trash-can me-1"></i> Ya, Hapus',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                focusCancel: true,
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(formId).submit();
                }
            });
        }
    </script>
    @stack('scripts')
</body>

</html>
