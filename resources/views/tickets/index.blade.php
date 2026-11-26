<x-app-layout>
    <x-slot name="title">
        Pilihan Tiket & Paket Kunjungan - The Nice Park Rumpin
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-16">
        <!-- Page Header -->
        <div class="text-center max-w-3xl mx-auto mb-14">
            <span class="inline-block text-xs font-semibold uppercase tracking-wider text-brand-primary bg-brand-tertiary px-3.5 py-1.5 rounded-full mb-3">
                Katalog Tiket & Paket
            </span>
            <h1 class="font-heading font-extrabold text-3xl sm:text-5xl text-brand-dark tracking-tight">
                Pilih Jalur Kunjungan Anda
            </h1>
            <p class="text-brand-muted text-base sm:text-lg mt-4 leading-relaxed">
                Kami menyediakan dua jalur pemesanan: tiket harian perorangan/keluarga dan paket khusus rombongan sekolah.
            </p>
        </div>

        <!-- Section 1: Tiket Umum -->
        <div id="general-tickets" class="mb-20">
            <div class="flex items-center gap-3 mb-8 pb-4 border-b border-brand-border">
                <div class="w-10 h-10 rounded-xl bg-brand-tertiary text-brand-primary flex items-center justify-center font-bold text-lg">
                    <i class="fa-solid fa-ticket"></i>
                </div>
                <div>
                    <h2 class="font-heading font-bold text-2xl text-brand-dark">Jalur Tiket Umum</h2>
                    <p class="text-xs text-brand-muted">Pemesanan online instan untuk kunjungan individu, pasangan, atau keluarga.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
                @forelse($tickets as $ticket)
                    <div class="bg-white rounded-3xl border border-brand-border p-7 shadow-soft-sm hover:shadow-soft hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-4">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-brand-tertiary text-brand-primary">
                                    Tiket Reguler
                                </span>
                            </div>

                            <h3 class="font-heading font-bold text-xl text-brand-dark mb-2">
                                {{ $ticket->name }}
                            </h3>

                            <p class="text-xs text-brand-muted leading-relaxed line-clamp-3 mb-6">
                                {{ $ticket->description ?: 'Tiket masuk terusan ke seluruh wahana permainan terbuka dan area mini zoo.' }}
                            </p>

                            <div class="border-y border-brand-border py-4 mb-6">
                                <span class="text-xs text-brand-muted block mb-0.5">Harga per orang</span>
                                <div class="flex items-baseline gap-1">
                                    <span class="text-sm font-semibold text-brand-dark">Rp</span>
                                    <span class="text-3xl font-heading font-bold text-brand-primary">
                                        {{ number_format($ticket->price, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <a href="{{ route('tickets.show', $ticket) }}"
                               class="w-full inline-flex items-center justify-center gap-2 py-3 px-4 rounded-xl font-semibold text-sm text-brand-primary bg-brand-tertiary hover:bg-brand-secondary/20 transition-colors">
                                <span>Rincian & Ketentuan</span>
                                <i class="fa-solid fa-arrow-right text-xs"></i>
                            </a>

                            <a href="{{ route('orders.create', ['ticket_id' => $ticket->id]) }}"
                               class="w-full inline-flex items-center justify-center py-3 px-4 rounded-xl font-semibold text-sm text-brand-ink bg-brand-accent hover:bg-brand-accent-dark transition-colors shadow-sm">
                                Pesan Tiket Ini
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full p-8 text-center bg-brand-offwhite rounded-2xl border border-brand-border text-brand-muted">
                        Tiket umum belum tersedia saat ini.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Section 2: Paket Rombongan Sekolah -->
        <div id="school-packages" class="mb-10">
            <div class="flex items-center gap-3 mb-8 pb-4 border-b border-brand-border">
                <div class="w-10 h-10 rounded-xl bg-brand-primary text-white flex items-center justify-center font-bold text-lg">
                    <i class="fa-solid fa-school"></i>
                </div>
                <div>
                    <h2 class="font-heading font-bold text-2xl text-brand-dark">Jalur Paket Kunjungan Sekolah</h2>
                    <p class="text-xs text-brand-muted">Studi wisata edukatif untuk TK, SD, SMP, & SMA dengan fasilitas lengkap terpadu.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                @forelse($schoolPackages as $pkg)
                    <div class="bg-white rounded-3xl border border-brand-border overflow-hidden shadow-soft-sm hover:shadow-soft transition-all duration-300 flex flex-col md:flex-row">
                        <!-- Image -->
                        <div class="md:w-5/12 relative aspect-[4/3] md:aspect-auto">
                            <img src="{{ asset($pkg->image ?? 'assets/mini_zoo-nicepark.webp') }}"
                                 alt="{{ $pkg->name }}"
                                 class="w-full h-full object-cover">
                        </div>

                        <!-- Content -->
                        <div class="p-6 md:p-7 md:w-7/12 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center gap-2 mb-2">
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-brand-tertiary text-brand-primary">
                                        Min. {{ $pkg->min_participants }} peserta
                                    </span>
                                </div>

                                <h3 class="font-heading font-bold text-lg text-brand-dark mb-2">
                                    {{ $pkg->name }}
                                </h3>

                                <p class="text-xs text-brand-muted line-clamp-2 leading-relaxed mb-4">
                                    {{ $pkg->description }}
                                </p>

                                <!-- Inclusions preview -->
                                @if(!empty($pkg->inclusions) && is_array($pkg->inclusions))
                                    <ul class="text-xs text-brand-muted space-y-1 mb-5">
                                        @foreach(array_slice($pkg->inclusions, 0, 3) as $inc)
                                            <li class="flex items-center gap-2">
                                                <i class="fa-solid fa-check text-brand-secondary text-[11px]"></i>
                                                <span class="truncate">{{ $inc }}</span>
                                            </li>
                                        @endforeach
                                        @if(count($pkg->inclusions) > 3)
                                            <li class="text-[11px] text-brand-primary font-medium">+ {{ count($pkg->inclusions) - 3 }} fasilitas lainnya</li>
                                        @endif
                                    </ul>
                                @endif

                                <div class="mb-5">
                                    <span class="text-xs text-brand-muted block">Tarif rombongan</span>
                                    <div class="flex items-baseline gap-1">
                                        <span class="text-sm font-semibold text-brand-dark">Rp</span>
                                        <span class="text-2xl font-heading font-bold text-brand-primary">
                                            {{ number_format($pkg->price_per_person, 0, ',', '.') }}
                                        </span>
                                        <span class="text-xs text-brand-muted">/ peserta</span>
                                    </div>
                                </div>
                            </div>

                            <a href="{{ route('school-packages.show', $pkg) }}"
                               class="w-full inline-flex items-center justify-center gap-2 py-3 px-4 rounded-xl font-semibold text-sm text-white bg-brand-primary hover:bg-brand-primary-dark transition-colors shadow-sm">
                                <span>Lihat Rincian & Ajukan</span>
                                <i class="fa-solid fa-arrow-right text-xs"></i>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full p-8 text-center bg-brand-offwhite rounded-2xl border border-brand-border text-brand-muted">
                        Paket kunjungan sekolah belum tersedia saat ini.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
