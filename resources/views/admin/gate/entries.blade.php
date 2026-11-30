<x-admin-layout>
    <x-slot name="header">
        Daftar Masuk Gerbang
    </x-slot>

    <div class="space-y-6">
        <div class="bg-white rounded-2xl border border-brand-border p-5 shadow-soft-sm flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h2 class="font-heading font-bold text-lg text-brand-ink">
                    Tiket Masuk, {{ $date->translatedFormat('d M Y') }}
                </h2>
                <p class="text-xs text-brand-muted mt-0.5">
                    Daftar pesanan yang sudah diverifikasi di gerbang masuk.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <form method="GET" class="flex flex-wrap items-center gap-2">
                    <input type="date"
                           name="date"
                           value="{{ $date->toDateString() }}"
                           class="h-10 px-3 text-xs rounded-lg border border-brand-border focus:border-brand-primary focus:ring-brand-primary">
                    <input type="text"
                           name="q"
                           value="{{ request('q') }}"
                           placeholder="Cari kode booking..."
                           class="h-10 px-3 text-xs rounded-lg border border-brand-border focus:border-brand-primary focus:ring-brand-primary font-mono uppercase">
                    <button type="submit"
                            class="h-10 px-4 bg-white border border-brand-border hover:border-brand-primary hover:bg-brand-tertiary text-brand-ink text-xs font-semibold rounded-lg transition-colors">
                        Terapkan
                    </button>
                </form>

                <a href="{{ route('admin.gate.index') }}"
                   class="h-10 inline-flex items-center gap-2 px-4 bg-brand-primary hover:bg-brand-primary-dark text-white text-xs font-semibold rounded-lg transition-colors">
                    <i class="fa-solid fa-qrcode"></i>
                    <span>Buka Pemindai</span>
                </a>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-brand-border shadow-soft-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-brand-tertiary/50 text-xs font-semibold text-brand-muted uppercase border-b border-brand-border">
                            <th class="px-6 py-3.5">Waktu Masuk</th>
                            <th class="px-6 py-3.5">Kode Booking</th>
                            <th class="px-6 py-3.5">Jenis</th>
                            <th class="px-6 py-3.5">Sekolah</th>
                            <th class="px-6 py-3.5 text-center">Pengunjung</th>
                            <th class="px-6 py-3.5">Petugas</th>
                            @if(auth()->user()->isAdmin())
                                <th class="px-6 py-3.5 text-right">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-brand-border">
                        @forelse($orders as $order)
                            <tr class="hover:bg-gray-50/80 transition-colors">
                                <td class="px-6 py-4 font-mono text-xs font-semibold text-brand-ink whitespace-nowrap">
                                    {{ $order->used_at->format('H.i') }} WIB
                                </td>
                                <td class="px-6 py-4 font-mono text-xs font-bold text-brand-primary whitespace-nowrap">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="hover:underline">
                                        {{ $order->booking_code }}
                                    </a>
                                </td>
                                <td class="px-6 py-4 text-xs text-brand-ink whitespace-nowrap">
                                    {{ $order->type === 'school' ? 'Paket sekolah' : 'Tiket umum' }}
                                </td>
                                <td class="px-6 py-4 text-xs text-brand-ink">
                                    {{ $order->schoolRequest?->school_name ?? '-' }}
                                </td>
                                <td class="px-6 py-4 text-center font-semibold text-brand-ink">
                                    {{ $order->visitor_count }}
                                </td>
                                <td class="px-6 py-4 text-xs text-brand-muted whitespace-nowrap">
                                    {{ $order->usedBy?->name ?? '-' }}
                                </td>
                                @if(auth()->user()->isAdmin())
                                    <td class="px-6 py-4 text-right whitespace-nowrap">
                                        <form id="cancel-entry-{{ $order->id }}"
                                              method="POST"
                                              action="{{ route('admin.gate.entries.cancel', $order) }}"
                                              class="inline">
                                            @csrf
                                            <input type="hidden" name="note" id="cancel-note-{{ $order->id }}">
                                            <button type="button"
                                                    onclick="confirmCancelEntry('{{ $order->id }}', '{{ $order->booking_code }}')"
                                                    class="px-3 py-1.5 text-xs font-semibold text-brand-danger bg-[#FBE9E7] hover:bg-rose-100 rounded-lg transition-colors">
                                                Batalkan
                                            </button>
                                        </form>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ auth()->user()->isAdmin() ? 7 : 6 }}" class="px-6 py-10 text-center text-sm text-brand-muted">
                                    Belum ada tiket yang masuk pada tanggal ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($orders->hasPages())
                <div class="px-6 py-4 border-t border-brand-border">
                    {{ $orders->links() }}
                </div>
            @endif
        </div>
    </div>

    @if(auth()->user()->isAdmin())
        @push('scripts')
            <script>
                function confirmCancelEntry(orderId, bookingCode) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Batalkan Status Masuk?',
                        html: 'Masukkan alasan pembatalan untuk kode <strong>' + bookingCode + '</strong>:',
                        input: 'text',
                        inputPlaceholder: 'Contoh: Salah pindai tiket',
                        showCancelButton: true,
                        confirmButtonColor: '#B3261E',
                        cancelButtonColor: '#6b7280',
                        confirmButtonText: 'Ya, Batalkan',
                        cancelButtonText: 'Tutup',
                        reverseButtons: true,
                        inputValidator: (value) => {
                            if (!value || value.trim().length < 5) {
                                return 'Alasan pembatalan minimal 5 karakter.';
                            }
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            document.getElementById('cancel-note-' + orderId).value = result.value.trim();
                            document.getElementById('cancel-entry-' + orderId).submit();
                        }
                    });
                }
            </script>
        @endpush
    @endif
</x-admin-layout>
