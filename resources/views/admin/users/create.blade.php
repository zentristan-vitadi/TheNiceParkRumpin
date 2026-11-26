<x-admin-layout>
    <x-slot name="header">
        Tambah Akun Staf Baru
    </x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-2xl border border-brand-border shadow-soft-sm p-6 sm:p-8">
            <div class="mb-6 pb-4 border-b border-brand-border">
                <h2 class="font-heading font-semibold text-lg text-brand-ink">Formulir Akun Staf</h2>
                <p class="text-xs text-brand-muted mt-0.5">Akun baru akan diberikan hak akses peran Staf Operasional untuk mengelola tiket dan memeriksa pengunjung di pintu masuk.</p>
            </div>

            <form method="POST" action="{{ route('admin.users.store') }}">
                @csrf
                @include('admin.users._form')
            </form>
        </div>
    </div>
</x-admin-layout>
