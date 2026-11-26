<x-guest-layout>
    <div class="mb-6">
        <h1 class="font-heading font-bold text-2xl text-brand-ink">Daftar Akun Baru</h1>
        <p class="text-sm text-brand-muted mt-1">Lengkapi data untuk kemudahan pemesanan tiket dan e-ticket otomatis.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <!-- Name -->
        <div>
            <label for="name" class="block text-sm font-medium text-brand-ink mb-1">Nama Lengkap</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                   placeholder="Contoh: Budi Santoso"
                   class="w-full rounded-xl border-brand-border text-brand-ink focus:border-brand-primary focus:ring-brand-primary text-sm px-3.5 py-2.5">
            <x-input-error :messages="$errors->get('name')" class="mt-1.5 text-xs text-brand-danger" />
        </div>

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-sm font-medium text-brand-ink mb-1">Alamat Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                   placeholder="nama@email.com"
                   class="w-full rounded-xl border-brand-border text-brand-ink focus:border-brand-primary focus:ring-brand-primary text-sm px-3.5 py-2.5">
            <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-xs text-brand-danger" />
        </div>

        <!-- Phone Number -->
        <div>
            <label for="phone" class="block text-sm font-medium text-brand-ink mb-1">Nomor WhatsApp / HP</label>
            <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" required autocomplete="tel"
                   placeholder="Contoh: 081234567890"
                   class="w-full rounded-xl border-brand-border text-brand-ink focus:border-brand-primary focus:ring-brand-primary text-sm px-3.5 py-2.5">
            <x-input-error :messages="$errors->get('phone')" class="mt-1.5 text-xs text-brand-danger" />
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-sm font-medium text-brand-ink mb-1">Kata Sandi</label>
            <input id="password" type="password" name="password" required autocomplete="new-password"
                   placeholder="Minimal 8 karakter"
                   class="w-full rounded-xl border-brand-border text-brand-ink focus:border-brand-primary focus:ring-brand-primary text-sm px-3.5 py-2.5">
            <x-input-error :messages="$errors->get('password')" class="mt-1.5 text-xs text-brand-danger" />
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-brand-ink mb-1">Konfirmasi Kata Sandi</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                   placeholder="Ulangi kata sandi"
                   class="w-full rounded-xl border-brand-border text-brand-ink focus:border-brand-primary focus:ring-brand-primary text-sm px-3.5 py-2.5">
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5 text-xs text-brand-danger" />
        </div>

        <div>
            <button type="submit"
                    class="w-full inline-flex items-center justify-center px-5 py-3 text-sm font-semibold text-white bg-brand-primary hover:bg-brand-primary-dark rounded-xl shadow-sm transition-colors focus:outline-none focus:ring-2 focus:ring-brand-primary focus:ring-offset-2">
                Daftar Akun
            </button>
        </div>
    </form>

    <div class="mt-6 pt-5 border-t border-brand-border text-center text-sm text-brand-muted">
        Sudah memiliki akun?
        <a href="{{ route('login') }}" class="font-medium text-brand-primary hover:text-brand-primary-dark transition-colors">
            Masuk di sini
        </a>
    </div>
</x-guest-layout>
