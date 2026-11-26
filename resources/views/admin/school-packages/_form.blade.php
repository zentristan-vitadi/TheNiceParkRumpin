<div class="space-y-5">
    <!-- Nama Paket -->
    <div>
        <label for="name" class="block text-sm font-medium text-brand-ink mb-1">
            Nama Paket Kunjungan <span class="text-brand-danger">*</span>
        </label>
        <input type="text" name="name" id="name" required
               value="{{ old('name', $schoolPackage->name ?? '') }}"
               placeholder="Contoh: Paket Edukasi Mini Zoo (TK & SD)"
               class="w-full rounded-xl border-brand-border text-brand-ink focus:border-brand-primary focus:ring-brand-primary text-sm px-3.5 py-2.5">
        <x-input-error :messages="$errors->get('name')" class="mt-1.5 text-xs text-brand-danger" />
    </div>

    <!-- Grid: Harga per peserta & Minimal peserta -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <!-- Harga per Peserta -->
        <div>
            <label for="price_per_person" class="block text-sm font-medium text-brand-ink mb-1">
                Harga per Peserta (Rp) <span class="text-brand-danger">*</span>
            </label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-brand-muted text-sm font-medium">Rp</span>
                <input type="number" name="price_per_person" id="price_per_person" required min="0" step="1000"
                       value="{{ old('price_per_person', isset($schoolPackage->price_per_person) ? (int)$schoolPackage->price_per_person : '') }}"
                       placeholder="45000"
                       class="w-full pl-11 rounded-xl border-brand-border text-brand-ink focus:border-brand-primary focus:ring-brand-primary text-sm px-3.5 py-2.5">
            </div>
            <x-input-error :messages="$errors->get('price_per_person')" class="mt-1.5 text-xs text-brand-danger" />
        </div>

        <!-- Minimal Peserta -->
        <div>
            <label for="min_participants" class="block text-sm font-medium text-brand-ink mb-1">
                Minimal Peserta (Orang) <span class="text-brand-danger">*</span>
            </label>
            <input type="number" name="min_participants" id="min_participants" required min="1"
                   value="{{ old('min_participants', $schoolPackage->min_participants ?? 20) }}"
                   placeholder="20"
                   class="w-full rounded-xl border-brand-border text-brand-ink focus:border-brand-primary focus:ring-brand-primary text-sm px-3.5 py-2.5">
            <x-input-error :messages="$errors->get('min_participants')" class="mt-1.5 text-xs text-brand-danger" />
        </div>
    </div>

    <!-- Deskripsi Paket -->
    <div>
        <label for="description" class="block text-sm font-medium text-brand-ink mb-1">
            Deskripsi Paket
        </label>
        <textarea name="description" id="description" rows="3"
                  placeholder="Jelaskan ringkasan aktivitas, tujuan kunjungan, dan jenjang sekolah yang cocok..."
                  class="w-full rounded-xl border-brand-border text-brand-ink focus:border-brand-primary focus:ring-brand-primary text-sm px-3.5 py-2.5">{{ old('description', $schoolPackage->description ?? '') }}</textarea>
        <x-input-error :messages="$errors->get('description')" class="mt-1.5 text-xs text-brand-danger" />
    </div>

    <!-- Daftar Fasilitas Termasuk (Inclusions) -->
    <div>
        <label for="inclusions_text" class="block text-sm font-medium text-brand-ink mb-1">
            Fasilitas / Hal yang Termasuk (1 baris per poin)
        </label>
        @php
            $inclusionsText = old('inclusions_text');
            if ($inclusionsText === null && isset($schoolPackage->inclusions) && is_array($schoolPackage->inclusions)) {
                $inclusionsText = implode("\n", $schoolPackage->inclusions);
            }
        @endphp
        <textarea name="inclusions_text" id="inclusions_text" rows="4"
                  placeholder="Contoh:&#10;Tiket masuk taman & mini zoo&#10;Pemandu edukasi khusus rombongan&#10;Paket pakan satwa per peserta&#10;Akses Kids Playground bebas"
                  class="w-full rounded-xl border-brand-border text-brand-ink focus:border-brand-primary focus:ring-brand-primary text-sm px-3.5 py-2.5">{{ $inclusionsText }}</textarea>
        <p class="text-xs text-brand-muted mt-1">Tekan enter untuk memisahkan setiap fasilitas/keuntungan yang didapat rombongan.</p>
        <x-input-error :messages="$errors->get('inclusions')" class="mt-1.5 text-xs text-brand-danger" />
    </div>

    <!-- Gambar Paket -->
    <div>
        <label class="block text-sm font-medium text-brand-ink mb-1">
            Foto / Banner Paket
        </label>
        @if(!empty($schoolPackage->image))
            <div class="mb-3 flex items-center gap-4">
                <img src="{{ asset($schoolPackage->image) }}" alt="Preview" class="w-24 h-24 object-cover rounded-xl border border-brand-border">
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
                   {{ old('is_active', $schoolPackage->is_active ?? true) ? 'checked' : '' }}
                   class="rounded border-brand-border text-brand-primary shadow-sm focus:ring-brand-primary w-4 h-4">
            <span class="ms-2.5 text-sm font-medium text-brand-ink">Paket Aktif (Tampil di katalog dan dapat diajukan sekolah)</span>
        </label>
    </div>
</div>

<div class="mt-8 pt-5 border-t border-brand-border flex items-center justify-end gap-3">
    <a href="{{ route('admin.school-packages.index') }}"
       class="px-4 py-2.5 text-sm font-medium text-brand-muted hover:text-brand-ink rounded-xl border border-brand-border hover:bg-gray-50 transition-colors">
        Batal
    </a>
    <button type="submit"
            class="px-5 py-2.5 text-sm font-semibold text-white bg-brand-primary hover:bg-brand-primary-dark rounded-xl shadow-sm transition-colors">
        Simpan Data Paket
    </button>
</div>
