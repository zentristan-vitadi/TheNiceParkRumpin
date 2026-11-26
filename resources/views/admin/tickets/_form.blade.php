<div class="space-y-5">
    <!-- Nama Tiket -->
    <div>
        <label for="name" class="block text-sm font-medium text-brand-ink mb-1">
            Nama Jenis Tiket <span class="text-brand-danger">*</span>
        </label>
        <input type="text" name="name" id="name" required
               value="{{ old('name', $ticket->name ?? '') }}"
               placeholder="Contoh: Tiket Dewasa / Tiket Anak"
               class="w-full rounded-xl border-brand-border text-brand-ink focus:border-brand-primary focus:ring-brand-primary text-sm px-3.5 py-2.5">
        <x-input-error :messages="$errors->get('name')" class="mt-1.5 text-xs text-brand-danger" />
    </div>

    <!-- Harga Tiket -->
    <div>
        <label for="price" class="block text-sm font-medium text-brand-ink mb-1">
            Harga Tiket (Rp) <span class="text-brand-danger">*</span>
        </label>
        <div class="relative">
            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-brand-muted text-sm font-medium">Rp</span>
            <input type="number" name="price" id="price" required min="0" step="1000"
                   value="{{ old('price', isset($ticket->price) ? (int)$ticket->price : '') }}"
                   placeholder="30000"
                   class="w-full pl-11 rounded-xl border-brand-border text-brand-ink focus:border-brand-primary focus:ring-brand-primary text-sm px-3.5 py-2.5">
        </div>
        <x-input-error :messages="$errors->get('price')" class="mt-1.5 text-xs text-brand-danger" />
    </div>

    <!-- Deskripsi & Ketentuan -->
    <div>
        <label for="description" class="block text-sm font-medium text-brand-ink mb-1">
            Deskripsi & Ketentuan Tiket
        </label>
        <textarea name="description" id="description" rows="3"
                  placeholder="Informasi cakupan akses tiket, batasan usia, atau fasilitas yang didapat..."
                  class="w-full rounded-xl border-brand-border text-brand-ink focus:border-brand-primary focus:ring-brand-primary text-sm px-3.5 py-2.5">{{ old('description', $ticket->description ?? '') }}</textarea>
        <x-input-error :messages="$errors->get('description')" class="mt-1.5 text-xs text-brand-danger" />
    </div>

    <!-- Status Aktif -->
    <div class="pt-2">
        <label class="inline-flex items-center cursor-pointer">
            <input type="checkbox" name="is_active" value="1"
                   {{ old('is_active', $ticket->is_active ?? true) ? 'checked' : '' }}
                   class="rounded border-brand-border text-brand-primary shadow-sm focus:ring-brand-primary w-4 h-4">
            <span class="ms-2.5 text-sm font-medium text-brand-ink">Tiket Aktif (Dapat dibeli oleh pengunjung)</span>
        </label>
        <p class="text-xs text-brand-muted mt-0.5 ms-6">Jika dinonaktifkan, tiket tidak akan muncul di katalog publik namun data pesanan lama tetap aman.</p>
    </div>
</div>

<div class="mt-8 pt-5 border-t border-brand-border flex items-center justify-end gap-3">
    <a href="{{ route('admin.tickets.index') }}"
       class="px-4 py-2.5 text-sm font-medium text-brand-muted hover:text-brand-ink rounded-xl border border-brand-border hover:bg-gray-50 transition-colors">
        Batal
    </a>
    <button type="submit"
            class="px-5 py-2.5 text-sm font-semibold text-white bg-brand-primary hover:bg-brand-primary-dark rounded-xl shadow-sm transition-colors">
        Simpan Data Tiket
    </button>
</div>
