<div class="space-y-5">
    <!-- Nama Fasilitas -->
    <div>
        <label for="name" class="block text-sm font-medium text-brand-ink mb-1">
            Nama Fasilitas / Wahana <span class="text-brand-danger">*</span>
        </label>
        <input type="text" name="name" id="name" required
               value="{{ old('name', $facility->name ?? '') }}"
               placeholder="Contoh: Mini Zoo Interaktif / Rainbow Slide"
               class="w-full rounded-xl border-brand-border text-brand-ink focus:border-brand-primary focus:ring-brand-primary text-sm px-3.5 py-2.5">
        <x-input-error :messages="$errors->get('name')" class="mt-1.5 text-xs text-brand-danger" />
    </div>

    <!-- Urutan Tampil (sort_order) -->
    <div>
        <label for="sort_order" class="block text-sm font-medium text-brand-ink mb-1">
            Urutan Tampil di Beranda
        </label>
        <input type="number" name="sort_order" id="sort_order" min="0"
               value="{{ old('sort_order', $facility->sort_order ?? 0) }}"
               placeholder="1"
               class="w-full rounded-xl border-brand-border text-brand-ink focus:border-brand-primary focus:ring-brand-primary text-sm px-3.5 py-2.5">
        <p class="text-xs text-brand-muted mt-1">Angka lebih kecil akan tampil lebih awal di halaman utama.</p>
        <x-input-error :messages="$errors->get('sort_order')" class="mt-1.5 text-xs text-brand-danger" />
    </div>

    <!-- Deskripsi Fasilitas -->
    <div>
        <label for="description" class="block text-sm font-medium text-brand-ink mb-1">
            Deskripsi Fasilitas
        </label>
        <textarea name="description" id="description" rows="3"
                  placeholder="Ceritakan daya tarik dan keunggulan wahana/fasilitas ini untuk pengunjung..."
                  class="w-full rounded-xl border-brand-border text-brand-ink focus:border-brand-primary focus:ring-brand-primary text-sm px-3.5 py-2.5">{{ old('description', $facility->description ?? '') }}</textarea>
        <x-input-error :messages="$errors->get('description')" class="mt-1.5 text-xs text-brand-danger" />
    </div>

    <!-- Gambar Fasilitas -->
    <div>
        <label class="block text-sm font-medium text-brand-ink mb-1">
            Foto Fasilitas
        </label>
        @if(!empty($facility->image))
            <div class="mb-3 flex items-center gap-4">
                <img src="{{ asset($facility->image) }}" alt="Preview" class="w-24 h-24 object-cover rounded-xl border border-brand-border">
                <span class="text-xs text-brand-muted">Foto saat ini. Pilih file baru jika ingin mengganti.</span>
            </div>
        @endif
        <input type="file" name="image_file" id="image_file" accept="image/*"
               class="block w-full text-xs text-brand-muted file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-brand-tertiary file:text-brand-primary hover:file:bg-brand-secondary/20 file:transition-colors cursor-pointer border border-brand-border rounded-xl">
        <x-input-error :messages="$errors->get('image_file')" class="mt-1.5 text-xs text-brand-danger" />
    </div>

    <!-- Status Aktif -->
    <div class="pt-2">
        <label class="inline-flex items-center cursor-pointer">
            <input type="checkbox" name="is_active" value="1"
                   {{ old('is_active', $facility->is_active ?? true) ? 'checked' : '' }}
                   class="rounded border-brand-border text-brand-primary shadow-sm focus:ring-brand-primary w-4 h-4">
            <span class="ms-2.5 text-sm font-medium text-brand-ink">Fasilitas Aktif (Ditampilkan di halaman beranda pengunjung)</span>
        </label>
    </div>
</div>

<div class="mt-8 pt-5 border-t border-brand-border flex items-center justify-end gap-3">
    <a href="{{ route('admin.facilities.index') }}"
       class="px-4 py-2.5 text-sm font-medium text-brand-muted hover:text-brand-ink rounded-xl border border-brand-border hover:bg-gray-50 transition-colors">
        Batal
    </a>
    <button type="submit"
            class="px-5 py-2.5 text-sm font-semibold text-white bg-brand-primary hover:bg-brand-primary-dark rounded-xl shadow-sm transition-colors">
        Simpan Data Fasilitas
    </button>
</div>
