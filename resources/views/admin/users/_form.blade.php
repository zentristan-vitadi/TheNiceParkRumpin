<div class="space-y-5">
    <!-- Nama Staf -->
    <div>
        <label for="name" class="block text-sm font-medium text-brand-ink mb-1">
            Nama Lengkap Staf <span class="text-brand-danger">*</span>
        </label>
        <input type="text" name="name" id="name" required
               value="{{ old('name', $user->name ?? '') }}"
               placeholder="Contoh: Rian Pratama"
               class="w-full rounded-xl border-brand-border text-brand-ink focus:border-brand-primary focus:ring-brand-primary text-sm px-3.5 py-2.5">
        <x-input-error :messages="$errors->get('name')" class="mt-1.5 text-xs text-brand-danger" />
    </div>

    <!-- Email -->
    <div>
        <label for="email" class="block text-sm font-medium text-brand-ink mb-1">
            Alamat Email <span class="text-brand-danger">*</span>
        </label>
        <input type="email" name="email" id="email" required
               value="{{ old('email', $user->email ?? '') }}"
               placeholder="staf@niceparkrumpin.com"
               class="w-full rounded-xl border-brand-border text-brand-ink focus:border-brand-primary focus:ring-brand-primary text-sm px-3.5 py-2.5">
        <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-xs text-brand-danger" />
    </div>

    <!-- Nomor HP -->
    <div>
        <label for="phone" class="block text-sm font-medium text-brand-ink mb-1">
            Nomor WhatsApp / HP <span class="text-brand-danger">*</span>
        </label>
        <input type="tel" name="phone" id="phone" required
               value="{{ old('phone', $user->phone ?? '') }}"
               placeholder="081234567890"
               class="w-full rounded-xl border-brand-border text-brand-ink focus:border-brand-primary focus:ring-brand-primary text-sm px-3.5 py-2.5">
        <x-input-error :messages="$errors->get('phone')" class="mt-1.5 text-xs text-brand-danger" />
    </div>

    <!-- Password -->
    <div>
        <label for="password" class="block text-sm font-medium text-brand-ink mb-1">
            Kata Sandi {{ isset($user->id) ? '(Kosongkan bila tidak ingin mengubah)' : '*' }}
        </label>
        <input type="password" name="password" id="password" {{ !isset($user->id) ? 'required' : '' }}
               placeholder="Minimal 8 karakter"
               class="w-full rounded-xl border-brand-border text-brand-ink focus:border-brand-primary focus:ring-brand-primary text-sm px-3.5 py-2.5">
        <x-input-error :messages="$errors->get('password')" class="mt-1.5 text-xs text-brand-danger" />
    </div>

    <!-- Status Aktif -->
    <div class="pt-2">
        <label class="inline-flex items-center cursor-pointer">
            <input type="checkbox" name="is_active" value="1"
                   {{ old('is_active', $user->is_active ?? true) ? 'checked' : '' }}
                   class="rounded border-brand-border text-brand-primary shadow-sm focus:ring-brand-primary w-4 h-4">
            <span class="ms-2.5 text-sm font-medium text-brand-ink">Akun Aktif (Dapat masuk ke panel pengelola)</span>
        </label>
        <p class="text-xs text-brand-muted mt-0.5 ms-6">Akun yang dinonaktifkan akan langsung ditolak saat mencoba masuk ke sistem.</p>
    </div>
</div>

<div class="mt-8 pt-5 border-t border-brand-border flex items-center justify-end gap-3">
    <a href="{{ route('admin.users.index') }}"
       class="px-4 py-2.5 text-sm font-medium text-brand-muted hover:text-brand-ink rounded-xl border border-brand-border hover:bg-gray-50 transition-colors">
        Batal
    </a>
    <button type="submit"
            class="px-5 py-2.5 text-sm font-semibold text-white bg-brand-primary hover:bg-brand-primary-dark rounded-xl shadow-sm transition-colors">
        Simpan Akun Staf
    </button>
</div>
