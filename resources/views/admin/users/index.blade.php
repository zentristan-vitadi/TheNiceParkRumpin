<x-admin-layout>
    <x-slot name="header">
        Kelola Akun Staf
    </x-slot>

    <div class="bg-white rounded-2xl border border-brand-border shadow-soft-sm overflow-hidden">
        <!-- Header Actions -->
        <div class="px-6 py-4 border-b border-brand-border flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-heading font-semibold text-base text-brand-ink">Daftar Akun Staf & Admin</h2>
                <p class="text-xs text-brand-muted mt-0.5">Kelola akses staf operasional dan pengelola sistem.</p>
            </div>
            <a href="{{ route('admin.users.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 bg-brand-primary text-white text-xs font-semibold rounded-xl hover:bg-brand-primary-dark shadow-sm transition-colors self-start sm:self-auto">
                <i class="fa-solid fa-user-plus"></i>
                <span>Tambah Akun Staf</span>
            </a>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-brand-tertiary/50 text-xs font-semibold text-brand-muted uppercase border-b border-brand-border">
                        <th class="px-6 py-3.5">Nama & Email</th>
                        <th class="px-6 py-3.5">Nomor HP</th>
                        <th class="px-6 py-3.5">Peran</th>
                        <th class="px-6 py-3.5 text-center">Status</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-brand-border">
                    @forelse($users as $item)
                        <tr class="hover:bg-gray-50/80 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-brand-tertiary text-brand-primary flex items-center justify-center font-bold text-xs shrink-0">
                                        {{ substr($item->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="font-semibold text-brand-ink">
                                            {{ $item->name }}
                                            @if($item->id === auth()->id())
                                                <span class="ms-1.5 text-[10px] px-1.5 py-0.5 rounded bg-gray-100 text-brand-muted font-normal">(Anda)</span>
                                            @endif
                                        </p>
                                        <p class="text-xs text-brand-muted">{{ $item->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-brand-ink text-xs font-mono">
                                {{ $item->phone ?: '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-block text-xs px-2.5 py-0.5 rounded-full font-medium {{ $item->isAdmin() ? 'bg-brand-accent/30 text-brand-ink font-semibold' : 'bg-brand-tertiary text-brand-primary' }}">
                                    {{ $item->role->label() }}
                                </span>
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
                                    <a href="{{ route('admin.users.edit', $item) }}"
                                       class="p-2 text-brand-primary hover:bg-brand-tertiary rounded-lg transition-colors"
                                       title="Edit">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>

                                    @if($item->id !== auth()->id())
                                        <form method="POST" action="{{ route('admin.users.destroy', $item) }}"
                                              id="delete-user-{{ $item->id }}"
                                              class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                    onclick="confirmDelete('delete-user-{{ $item->id }}', '{{ addslashes($item->name) }}')"
                                                    class="p-2 text-brand-danger hover:bg-[#FBE9E7] rounded-lg transition-colors"
                                                    title="Hapus">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-sm text-brand-muted">
                                Belum ada staf terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
            <div class="px-6 py-4 border-t border-brand-border">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</x-admin-layout>
