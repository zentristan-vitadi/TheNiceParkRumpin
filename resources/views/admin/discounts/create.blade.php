<x-admin-layout>
    <x-slot name="header">
        Tambah Promo Diskon Baru
    </x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-2xl border border-brand-border shadow-soft-sm p-6 sm:p-8">
            <div class="mb-6 pb-4 border-b border-brand-border">
                <h2 class="font-heading font-semibold text-lg text-brand-ink">Formulir Promo Diskon</h2>
                <p class="text-xs text-brand-muted mt-0.5">Atur skema diskon persentase, potongan rupiah langsung, atau promosi Beli X Gratis Y.</p>
            </div>

            <form method="POST" action="{{ route('admin.discounts.store') }}">
                @csrf
                @include('admin.discounts._form')
            </form>
        </div>
    </div>
</x-admin-layout>
