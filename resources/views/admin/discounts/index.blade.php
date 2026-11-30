<x-admin-layout>
    <x-slot name="header">
        Kelola Diskon & Promo
    </x-slot>

    <div class="bg-white rounded-2xl border border-brand-border shadow-soft-sm overflow-hidden">
        <!-- Header Actions -->
        <div class="px-6 py-4 border-b border-brand-border flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-heading font-semibold text-base text-brand-ink">Daftar Promo Diskon</h2>
                <p class="text-xs text-brand-muted mt-0.5">Diskon diterapkan otomatis pada pesanan tiket umum jika memenuhi syarat periode dan kuota.</p>
            </div>
            <a href="{{ route('admin.discounts.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 bg-brand-primary text-white text-xs font-semibold rounded-xl hover:bg-brand-primary-dark shadow-sm transition-colors self-start sm:self-auto">
                <i class="fa-solid fa-plus"></i>
                <span>Tambah Promo Baru</span>
            </a>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-brand-tertiary/50 text-xs font-semibold text-brand-muted uppercase border-b border-brand-border">
                        <th class="px-6 py-3.5">Nama Promo</th>
                        <th class="px-6 py-3.5">Tipe & Nilai</th>
                        <th class="px-6 py-3.5">Berlaku Untuk</th>
                        <th class="px-6 py-3.5">Periode Berlaku</th>
                        <th class="px-6 py-3.5 text-center">Status</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-brand-border">
                    @forelse($discounts as $d)
                        <tr class="hover:bg-gray-50/80 transition-colors">
                            <td class="px-6 py-4 font-semibold text-brand-ink">
                                {{ $d->name }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($d->type === App\Enums\DiscountType::Percent)
                                    <span class="font-bold text-brand-primary font-heading">{{ (int)$d->value }}%</span>
                                    <span class="text-xs text-brand-muted block">Potongan Persen</span>
                                @elseif($d->type === App\Enums\DiscountType::Fixed)
                                    <span class="font-bold text-brand-primary font-heading">Rp {{ number_format($d->value, 0, ',', '.') }}</span>
                                    <span class="text-xs text-brand-muted block">Potongan Tetap</span>
                                @elseif($d->type === App\Enums\DiscountType::BuyXGetY)
                                    <span class="font-bold text-brand-primary font-heading">Beli {{ $d->buy_qty }} Gratis {{ $d->free_qty }}</span>
                                    <span class="text-xs text-brand-muted block">Kelipatan</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-xs text-brand-ink">
                                @if($d->ticket)
                                    <span class="font-medium text-brand-ink">{{ $d->ticket->name }}</span>
                                @else
                                    <span class="px-2 py-0.5 rounded bg-brand-tertiary text-brand-primary font-medium">Semua Tiket</span>
                                @endif
                                @if($d->min_qty)
                                    <span class="block text-[11px] text-brand-muted mt-0.5">Min. {{ $d->min_qty }} tiket</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-xs text-brand-muted whitespace-nowrap">
                                <div>{{ $d->start_date->format('d M Y') }}</div>
                                <div class="text-[11px]">s/d {{ $d->end_date->format('d M Y') }}</div>
                            </td>
                            <td class="px-6 py-4 text-center whitespace-nowrap">
                                @if($d->is_active)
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
                                    <a href="{{ route('admin.discounts.edit', $d) }}"
                                       class="p-2 text-brand-primary hover:bg-brand-tertiary rounded-lg transition-colors"
                                       title="Edit">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>

                                    <form method="POST" action="{{ route('admin.discounts.destroy', $d) }}"
                                          id="delete-discount-{{ $d->id }}"
                                          class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button"
                                                onclick="confirmDelete('delete-discount-{{ $d->id }}', '{{ addslashes($d->name) }}')"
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
                                Belum ada promo diskon yang dibuat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($discounts->hasPages())
            <div class="px-6 py-4 border-t border-brand-border">
                {{ $discounts->links() }}
            </div>
        @endif
    </div>
</x-admin-layout>
