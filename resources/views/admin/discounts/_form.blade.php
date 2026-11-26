<div class="space-y-5" x-data="{ discountType: '{{ old('type', $discount->type?->value ?? 'percent') }}' }">
    <!-- Nama Promo -->
    <div>
        <label for="name" class="block text-sm font-medium text-brand-ink mb-1">
            Nama Promo / Diskon <span class="text-brand-danger">*</span>
        </label>
        <input type="text" name="name" id="name" required
               value="{{ old('name', $discount->name ?? '') }}"
               placeholder="Contoh: Promo Libur Sekolah 10% / Beli 4 Gratis 1"
               class="w-full rounded-xl border-brand-border text-brand-ink focus:border-brand-primary focus:ring-brand-primary text-sm px-3.5 py-2.5">
        <x-input-error :messages="$errors->get('name')" class="mt-1.5 text-xs text-brand-danger" />
    </div>

    <!-- Tipe Diskon & Target Tiket -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <!-- Tipe Diskon -->
        <div>
            <label for="type" class="block text-sm font-medium text-brand-ink mb-1">
                Tipe Diskon <span class="text-brand-danger">*</span>
            </label>
            <select name="type" id="type" x-model="discountType" required
                    class="w-full rounded-xl border-brand-border text-brand-ink focus:border-brand-primary focus:ring-brand-primary text-sm px-3.5 py-2.5">
                <option value="percent">Persentase (%)</option>
                <option value="fixed">Nominal Potongan (Rp)</option>
                <option value="buy_x_get_y">Beli X Gratis Y</option>
            </select>
            <x-input-error :messages="$errors->get('type')" class="mt-1.5 text-xs text-brand-danger" />
        </div>

        <!-- Target Tiket -->
        <div>
            <label for="ticket_id" class="block text-sm font-medium text-brand-ink mb-1">
                Berlaku Untuk Tiket
            </label>
            <select name="ticket_id" id="ticket_id"
                    class="w-full rounded-xl border-brand-border text-brand-ink focus:border-brand-primary focus:ring-brand-primary text-sm px-3.5 py-2.5">
                <option value="">Semua Jenis Tiket Umum</option>
                @foreach($tickets as $t)
                    <option value="{{ $t->id }}" {{ old('ticket_id', $discount->ticket_id ?? '') == $t->id ? 'selected' : '' }}>
                        {{ $t->name }} (Rp {{ number_format($t->price, 0, ',', '.') }})
                    </option>
                @endforeach
            </select>
            <p class="text-xs text-brand-muted mt-1">Kosongkan jika berlaku untuk semua jenis tiket umum.</p>
            <x-input-error :messages="$errors->get('ticket_id')" class="mt-1.5 text-xs text-brand-danger" />
        </div>
    </div>

    <!-- Bidang Bersyarat: Persentase (%) -->
    <div x-show="discountType === 'percent'">
        <label for="value_percent" class="block text-sm font-medium text-brand-ink mb-1">
            Besaran Persentase Diskon (%) <span class="text-brand-danger">*</span>
        </label>
        <div class="relative max-w-xs">
            <input type="number" name="value" id="value_percent" min="1" max="100" step="1"
                   :disabled="discountType !== 'percent'"
                   value="{{ old('value', isset($discount->value) && $discount->type?->value === 'percent' ? (int)$discount->value : '') }}"
                   placeholder="10"
                   class="w-full pr-10 rounded-xl border-brand-border text-brand-ink focus:border-brand-primary focus:ring-brand-primary text-sm px-3.5 py-2.5">
            <span class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none text-brand-muted text-sm font-medium">%</span>
        </div>
        <x-input-error :messages="$errors->get('value')" class="mt-1.5 text-xs text-brand-danger" />
    </div>

    <!-- Bidang Bersyarat: Nominal Tetap (Rp) -->
    <div x-show="discountType === 'fixed'" x-cloak>
        <label for="value_fixed" class="block text-sm font-medium text-brand-ink mb-1">
            Nominal Potongan Harga (Rp) <span class="text-brand-danger">*</span>
        </label>
        <div class="relative max-w-xs">
            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-brand-muted text-sm font-medium">Rp</span>
            <input type="number" name="value" id="value_fixed" min="1000" step="1000"
                   :disabled="discountType !== 'fixed'"
                   value="{{ old('value', isset($discount->value) && $discount->type?->value === 'fixed' ? (int)$discount->value : '') }}"
                   placeholder="10000"
                   class="w-full pl-11 rounded-xl border-brand-border text-brand-ink focus:border-brand-primary focus:ring-brand-primary text-sm px-3.5 py-2.5">
        </div>
        <x-input-error :messages="$errors->get('value')" class="mt-1.5 text-xs text-brand-danger" />
    </div>

    <!-- Bidang Bersyarat: Beli X Gratis Y -->
    <div x-show="discountType === 'buy_x_get_y'" x-cloak class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="buy_qty" class="block text-sm font-medium text-brand-ink mb-1">
                Beli Tiket Sebanyak (X) <span class="text-brand-danger">*</span>
            </label>
            <input type="number" name="buy_qty" id="buy_qty" min="1"
                   :disabled="discountType !== 'buy_x_get_y'"
                   value="{{ old('buy_qty', $discount->buy_qty ?? 4) }}"
                   placeholder="4"
                   class="w-full rounded-xl border-brand-border text-brand-ink focus:border-brand-primary focus:ring-brand-primary text-sm px-3.5 py-2.5">
            <x-input-error :messages="$errors->get('buy_qty')" class="mt-1.5 text-xs text-brand-danger" />
        </div>

        <div>
            <label for="free_qty" class="block text-sm font-medium text-brand-ink mb-1">
                Gratis Tiket Sebanyak (Y) <span class="text-brand-danger">*</span>
            </label>
            <input type="number" name="free_qty" id="free_qty" min="1"
                   :disabled="discountType !== 'buy_x_get_y'"
                   value="{{ old('free_qty', $discount->free_qty ?? 1) }}"
                   placeholder="1"
                   class="w-full rounded-xl border-brand-border text-brand-ink focus:border-brand-primary focus:ring-brand-primary text-sm px-3.5 py-2.5">
            <x-input-error :messages="$errors->get('free_qty')" class="mt-1.5 text-xs text-brand-danger" />
        </div>
    </div>

    <!-- Syarat Minimal Tiket (Optional) -->
    <div x-show="discountType !== 'buy_x_get_y'">
        <label for="min_qty" class="block text-sm font-medium text-brand-ink mb-1">
            Syarat Minimal Pembelian Tiket (Opsional)
        </label>
        <input type="number" name="min_qty" id="min_qty" min="1"
               value="{{ old('min_qty', $discount->min_qty ?? '') }}"
               placeholder="Contoh: 3 (hanya berlaku jika beli minimal 3 tiket)"
               class="w-full max-w-xs rounded-xl border-brand-border text-brand-ink focus:border-brand-primary focus:ring-brand-primary text-sm px-3.5 py-2.5">
        <p class="text-xs text-brand-muted mt-1">Kosongkan jika diskon dapat langsung dinikmati tanpa batas minimal tiket.</p>
        <x-input-error :messages="$errors->get('min_qty')" class="mt-1.5 text-xs text-brand-danger" />
    </div>

    <!-- Periode Berlaku -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="start_date" class="block text-sm font-medium text-brand-ink mb-1">
                Tanggal Mulai Berlaku <span class="text-brand-danger">*</span>
            </label>
            <input type="date" name="start_date" id="start_date" required
                   value="{{ old('start_date', isset($discount->start_date) ? $discount->start_date->format('Y-m-d') : date('Y-m-d')) }}"
                   class="w-full rounded-xl border-brand-border text-brand-ink focus:border-brand-primary focus:ring-brand-primary text-sm px-3.5 py-2.5">
            <x-input-error :messages="$errors->get('start_date')" class="mt-1.5 text-xs text-brand-danger" />
        </div>

        <div>
            <label for="end_date" class="block text-sm font-medium text-brand-ink mb-1">
                Tanggal Selesai Berlaku <span class="text-brand-danger">*</span>
            </label>
            <input type="date" name="end_date" id="end_date" required
                   value="{{ old('end_date', isset($discount->end_date) ? $discount->end_date->format('Y-m-d') : date('Y-m-d', strtotime('+30 days'))) }}"
                   class="w-full rounded-xl border-brand-border text-brand-ink focus:border-brand-primary focus:ring-brand-primary text-sm px-3.5 py-2.5">
            <x-input-error :messages="$errors->get('end_date')" class="mt-1.5 text-xs text-brand-danger" />
        </div>
    </div>

    <!-- Status Aktif -->
    <div class="pt-2">
        <label class="inline-flex items-center cursor-pointer">
            <input type="checkbox" name="is_active" value="1"
                   {{ old('is_active', $discount->is_active ?? true) ? 'checked' : '' }}
                   class="rounded border-brand-border text-brand-primary shadow-sm focus:ring-brand-primary w-4 h-4">
            <span class="ms-2.5 text-sm font-medium text-brand-ink">Promo Aktif (Akan diterapkan otomatis pada transaksi yang memenuhi syarat)</span>
        </label>
    </div>
</div>

<div class="mt-8 pt-5 border-t border-brand-border flex items-center justify-end gap-3">
    <a href="{{ route('admin.discounts.index') }}"
       class="px-4 py-2.5 text-sm font-medium text-brand-muted hover:text-brand-ink rounded-xl border border-brand-border hover:bg-gray-50 transition-colors">
        Batal
    </a>
    <button type="submit"
            class="px-5 py-2.5 text-sm font-semibold text-white bg-brand-primary hover:bg-brand-primary-dark rounded-xl shadow-sm transition-colors">
        Simpan Promo Diskon
    </button>
</div>
