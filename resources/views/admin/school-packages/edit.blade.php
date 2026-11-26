<x-admin-layout>
    <x-slot name="header">
        Edit Paket: {{ $schoolPackage->name }}
    </x-slot>

    <div class="max-w-3xl mx-auto">
        <div class="bg-white rounded-2xl border border-brand-border shadow-soft-sm p-6 sm:p-8">
            <div class="mb-6 pb-4 border-b border-brand-border">
                <h2 class="font-heading font-semibold text-lg text-brand-ink">Perbarui Data Paket Sekolah</h2>
                <p class="text-xs text-brand-muted mt-0.5">Ubah nama, penyesuaian harga per orang, minimal peserta, atau daftar fasilitas yang termasuk.</p>
            </div>

            <form method="POST" action="{{ route('admin.school-packages.update', $schoolPackage) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('admin.school-packages._form')
            </form>
        </div>
    </div>
</x-admin-layout>
