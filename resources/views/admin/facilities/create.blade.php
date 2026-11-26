<x-admin-layout>
    <x-slot name="header">
        Tambah Fasilitas Baru
    </x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-2xl border border-brand-border shadow-soft-sm p-6 sm:p-8">
            <div class="mb-6 pb-4 border-b border-brand-border">
                <h2 class="font-heading font-semibold text-lg text-brand-ink">Formulir Tambah Fasilitas</h2>
                <p class="text-xs text-brand-muted mt-0.5">Lengkapi data nama wahana/fasilitas, foto, dan urutan tampil pada halaman beranda.</p>
            </div>

            <form method="POST" action="{{ route('admin.facilities.store') }}" enctype="multipart/form-data">
                @csrf
                @include('admin.facilities._form')
            </form>
        </div>
    </div>
</x-admin-layout>
