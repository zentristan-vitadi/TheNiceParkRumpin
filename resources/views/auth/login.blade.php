<x-guest-layout>
    <div class="mb-6">
        <h1 class="font-heading font-bold text-2xl text-brand-ink">Masuk ke Akun</h1>
        <p class="text-sm text-brand-muted mt-1">Gunakan akun Anda untuk memesan tiket dan memantau status kunjungan.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4 text-sm text-brand-primary" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-sm font-medium text-brand-ink mb-1">Alamat Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                   placeholder="nama@email.com"
                   class="w-full rounded-xl border-brand-border text-brand-ink focus:border-brand-primary focus:ring-brand-primary text-sm px-3.5 py-2.5">
            <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-xs text-brand-danger" />
        </div>

        <!-- Password -->
        <div>
            <div class="flex items-center justify-between mb-1">
                <label for="password" class="block text-sm font-medium text-brand-ink">Kata Sandi</label>
                @if (Route::has('password.request'))
                    <a class="text-xs text-brand-primary hover:text-brand-primary-dark font-medium transition-colors" href="{{ route('password.request') }}">
                        Lupa kata sandi?
                    </a>
                @endif
            </div>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                   placeholder="••••••••"
                   class="w-full rounded-xl border-brand-border text-brand-ink focus:border-brand-primary focus:ring-brand-primary text-sm px-3.5 py-2.5">
            <x-input-error :messages="$errors->get('password')" class="mt-1.5 text-xs text-brand-danger" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center">
            <input id="remember_me" type="checkbox" name="remember" class="rounded border-brand-border text-brand-primary shadow-sm focus:ring-brand-primary">
            <label for="remember_me" class="ms-2 text-sm text-brand-muted">Ingat saya di perangkat ini</label>
        </div>

        <div>
            <button type="submit"
                    class="w-full inline-flex items-center justify-center px-5 py-3 text-sm font-semibold text-white bg-brand-primary hover:bg-brand-primary-dark rounded-xl shadow-sm transition-colors focus:outline-none focus:ring-2 focus:ring-brand-primary focus:ring-offset-2">
                Masuk Sekarang
            </button>
        </div>
    </form>

    <div class="mt-6 pt-5 border-t border-brand-border text-center text-sm text-brand-muted">
        Belum memiliki akun?
        <a href="{{ route('register') }}" class="font-medium text-brand-primary hover:text-brand-primary-dark transition-colors">
            Daftar di sini
        </a>
    </div>
</x-guest-layout>
