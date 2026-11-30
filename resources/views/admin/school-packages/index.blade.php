<x-admin-layout>
    <x-slot name="header">
        Kelola Paket Kunjungan Sekolah
    </x-slot>

    <div class="bg-white rounded-2xl border border-brand-border shadow-soft-sm overflow-hidden">
        <!-- Header Actions -->
        <div class="px-6 py-4 border-b border-brand-border flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-heading font-semibold text-base text-brand-ink">Daftar Paket Sekolah</h2>
                <p class="text-xs text-brand-muted mt-0.5">Kelola paket rombongan sekolah, harga per peserta, minimal kuota, dan fasilitas paket.</p>
            </div>
            <a href="{{ route('admin.school-packages.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 bg-brand-primary text-white text-xs font-semibold rounded-xl hover:bg-brand-primary-dark shadow-sm transition-colors self-start sm:self-auto">
                <i class="fa-solid fa-plus"></i>
                <span>Tambah Paket Baru</span>
            </a>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-brand-tertiary/50 text-xs font-semibold text-brand-muted uppercase border-b border-brand-border">
                        <th class="px-6 py-3.5">Paket</th>
                        <th class="px-6 py-3.5">Tarif per Orang</th>
                        <th class="px-6 py-3.5">Min. Peserta</th>
                        <th class="px-6 py-3.5">Fasilitas Termasuk</th>
                        <th class="px-6 py-3.5 text-center">Status</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-brand-border">
                    @forelse($packages as $pkg)
                        <tr class="hover:bg-gray-50/80 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    @if($pkg->image)
                                        <img src="{{ asset($pkg->image) }}" alt="{{ $pkg->name }}" class="w-12 h-12 object-cover rounded-xl border border-brand-border shrink-0">
                                    @else
                                        <div class="w-12 h-12 rounded-xl bg-brand-tertiary text-brand-primary flex items-center justify-center font-bold text-sm shrink-0">
                                            <i class="fa-solid fa-school"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <p class="font-semibold text-brand-ink">{{ $pkg->name }}</p>
                                        <p class="text-xs text-brand-muted line-clamp-1 max-w-xs">{{ $pkg->description ?: '-' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 font-heading font-bold text-brand-primary whitespace-nowrap">
                                Rp {{ number_format($pkg->price_per_person, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-brand-ink whitespace-nowrap font-medium">
                                {{ $pkg->min_participants }} orang
                            </td>
                            <td class="px-6 py-4 text-xs text-brand-muted">
                                @if(!empty($pkg->inclusions) && is_array($pkg->inclusions))
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-gray-100 text-brand-ink font-medium">
                                        {{ count($pkg->inclusions) }} fasilitas
                                    </span>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center whitespace-nowrap">
                                @if($pkg->is_active)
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
                                    <a href="{{ route('admin.school-packages.edit', $pkg) }}"
                                       class="p-2 text-brand-primary hover:bg-brand-tertiary rounded-lg transition-colors"
                                       title="Edit">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>

                                    <form method="POST" action="{{ route('admin.school-packages.destroy', $pkg) }}"
                                          id="delete-package-{{ $pkg->id }}"
                                          class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button"
                                                onclick="confirmDelete('delete-package-{{ $pkg->id }}', '{{ addslashes($pkg->name) }}')"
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
                            <td colspan="6" class="px-6 py-10 text-center text-sm text-brand-muted">
                                Belum ada paket sekolah. Silakan tambahkan paket baru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($packages->hasPages())
            <div class="px-6 py-4 border-t border-brand-border">
                {{ $packages->links() }}
            </div>
        @endif
    </div>
</x-admin-layout>
