<x-admin-layout>
    <x-slot name="header">
        Kelola Fasilitas Park
    </x-slot>

    <div class="bg-white rounded-2xl border border-brand-border shadow-soft-sm overflow-hidden">
        <!-- Header Actions -->
        <div class="px-6 py-4 border-b border-brand-border flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-heading font-semibold text-base text-brand-ink">Daftar Fasilitas & Wahana</h2>
                <p class="text-xs text-brand-muted mt-0.5">Fasilitas aktif akan ditampilkan di bagian wahana & fasilitas pada halaman utama.</p>
            </div>
            <a href="{{ route('admin.facilities.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 bg-brand-primary text-white text-xs font-semibold rounded-xl hover:bg-brand-primary-dark shadow-sm transition-colors self-start sm:self-auto">
                <i class="fa-solid fa-plus"></i>
                <span>Tambah Fasilitas Baru</span>
            </a>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-brand-tertiary/50 text-xs font-semibold text-brand-muted uppercase border-b border-brand-border">
                        <th class="px-6 py-3.5 text-center w-16">Urutan</th>
                        <th class="px-6 py-3.5">Fasilitas</th>
                        <th class="px-6 py-3.5">Deskripsi</th>
                        <th class="px-6 py-3.5 text-center">Status</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-brand-border">
                    @forelse($facilities as $item)
                        <tr class="hover:bg-gray-50/80 transition-colors">
                            <td class="px-6 py-4 text-center font-bold text-brand-muted">
                                #{{ $item->sort_order }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    @if($item->image)
                                        <img src="{{ asset($item->image) }}" alt="{{ $item->name }}" class="w-12 h-12 object-cover rounded-xl border border-brand-border shrink-0">
                                    @else
                                        <div class="w-12 h-12 rounded-xl bg-brand-tertiary text-brand-primary flex items-center justify-center font-bold text-sm shrink-0">
                                            <i class="fa-solid fa-tree"></i>
                                        </div>
                                    @endif
                                    <span class="font-semibold text-brand-ink">{{ $item->name }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-xs text-brand-muted max-w-sm truncate" title="{{ $item->description }}">
                                {{ $item->description ?: '-' }}
                            </td>
                            <td class="px-6 py-4 text-center whitespace-nowrap">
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
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.facilities.edit', $item) }}"
                                       class="p-2 text-brand-primary hover:bg-brand-tertiary rounded-lg transition-colors"
                                       title="Edit">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>

                                    <form method="POST" action="{{ route('admin.facilities.destroy', $item) }}"
                                          id="delete-facility-{{ $item->id }}"
                                          class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button"
                                                onclick="confirmDelete('delete-facility-{{ $item->id }}', '{{ addslashes($item->name) }}')"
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
                                Belum ada data fasilitas. Silakan tambahkan fasilitas baru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($facilities->hasPages())
            <div class="px-6 py-4 border-t border-brand-border">
                {{ $facilities->links() }}
            </div>
        @endif
    </div>
</x-admin-layout>
