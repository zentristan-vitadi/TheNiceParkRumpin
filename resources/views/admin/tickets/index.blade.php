<x-admin-layout>
    <x-slot name="header">
        Kelola Tiket Umum
    </x-slot>

    <div class="bg-white rounded-2xl border border-brand-border shadow-soft-sm overflow-hidden">
        <!-- Header Actions -->
        <div class="px-6 py-4 border-b border-brand-border flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-heading font-semibold text-base text-brand-ink">Daftar Tiket Umum</h2>
                <p class="text-xs text-brand-muted mt-0.5">Kelola jenis tiket harian, harga, dan ketentuan kunjungan umum.</p>
            </div>
            <a href="{{ route('admin.tickets.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 bg-brand-primary text-white text-xs font-semibold rounded-xl hover:bg-brand-primary-dark shadow-sm transition-colors self-start sm:self-auto">
                <i class="fa-solid fa-plus"></i>
                <span>Tambah Tiket Baru</span>
            </a>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-brand-tertiary/50 text-xs font-semibold text-brand-muted uppercase border-b border-brand-border">
                        <th class="px-6 py-3.5">Nama Tiket</th>
                        <th class="px-6 py-3.5">Harga</th>
                        <th class="px-6 py-3.5">Deskripsi</th>
                        <th class="px-6 py-3.5 text-center">Status</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-brand-border">
                    @forelse($tickets as $item)
                        <tr class="hover:bg-gray-50/80 transition-colors">
                            <td class="px-6 py-4 font-semibold text-brand-ink">
                                {{ $item->name }}
                            </td>
                            <td class="px-6 py-4 font-heading font-bold text-brand-primary">
                                Rp {{ number_format($item->price, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-xs text-brand-muted max-w-xs truncate" title="{{ $item->description }}">
                                {{ $item->description ?: '-' }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($item->is_active)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-brand-tertiary text-brand-primary">
                                        <span class="w-1.5 h-1.5 rounded-full bg-brand-secondary"></span>
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-gray-100 text-brand-muted">
                                        <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span>
                                        Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.tickets.edit', $item) }}"
                                       class="p-2 text-brand-primary hover:bg-brand-tertiary rounded-lg transition-colors"
                                       title="Edit">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>

                                    <form method="POST" action="{{ route('admin.tickets.destroy', $item) }}"
                                          id="delete-ticket-{{ $item->id }}"
                                          class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button"
                                                onclick="confirmDelete('delete-ticket-{{ $item->id }}', '{{ addslashes($item->name) }}')"
                                                class="p-2 text-brand-danger hover:bg-[#FBE9E7] rounded-lg transition-colors"
                                                title="Hapus">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-sm text-brand-muted">
                                Belum ada data tiket. Silakan tambahkan jenis tiket baru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($tickets->hasPages())
            <div class="px-6 py-4 border-t border-brand-border">
                {{ $tickets->links() }}
            </div>
        @endif
    </div>
</x-admin-layout>
