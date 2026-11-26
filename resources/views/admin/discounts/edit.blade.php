<x-admin-layout>
    <x-slot name="header">
        Edit Promo: {{ $discount->name }}
    </x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-2xl border border-brand-border shadow-soft-sm p-6 sm:p-8">
            <div class="mb-6 pb-4 border-b border-brand-border">
                <h2 class="font-heading font-semibold text-lg text-brand-ink">Perbarui Data Promo</h2>
                <p class="text-xs text-brand-muted mt-0.5">Ubah nama promo, besaran nilai potongan, periode berlaku, atau status aktif promo.</p>
            </div>

            <form method="POST" action="{{ route('admin.discounts.update', $discount) }}">
                @csrf
                @method('PUT')
                @include('admin.discounts._form')
            </form>
        </div>
    </div>
</x-admin-layout>
