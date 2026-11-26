@props([
    'status' => null,
])

@php
    $statusValue = is_object($status) && enum_exists(get_class($status)) ? $status->value : (string) $status;

    $config = match ($statusValue) {
        'menunggu', 'menunggu_pembayaran', 'pending' => [
            'label' => $statusValue === 'menunggu' ? 'Menunggu Persetujuan' : 'Menunggu Pembayaran',
            'bg' => 'bg-[#FFF6D6]',
            'text' => 'text-[#7A5C00]',
            'dot' => 'bg-[#D4A300]',
        ],
        'disetujui', 'lunas', 'settlement', 'capture' => [
            'label' => $statusValue === 'disetujui' ? 'Disetujui' : 'Lunas',
            'bg' => 'bg-brand-tertiary',
            'text' => 'text-brand-primary',
            'dot' => 'bg-brand-secondary',
        ],
        'ditolak', 'dibatalkan', 'cancel', 'deny' => [
            'label' => $statusValue === 'ditolak' ? 'Ditolak' : 'Dibatalkan',
            'bg' => 'bg-[#FBE9E7]',
            'text' => 'text-brand-danger',
            'dot' => 'bg-brand-danger',
        ],
        'kedaluwarsa', 'expire' => [
            'label' => 'Kedaluwarsa',
            'bg' => 'bg-[#EEF1EF]',
            'text' => 'text-brand-muted',
            'dot' => 'bg-[#8F9B93]',
        ],
        'used', 'sudah_digunakan' => [
            'label' => 'Sudah Digunakan',
            'bg' => 'bg-[#EEF1EF]',
            'text' => 'text-brand-muted',
            'dot' => 'bg-[#8F9B93]',
        ],
        default => [
            'label' => ucfirst($statusValue ?: '-'),
            'bg' => 'bg-gray-100',
            'text' => 'text-gray-700',
            'dot' => 'bg-gray-400',
        ],
    };
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium ' . $config['bg'] . ' ' . $config['text']]) }}>
    <span class="w-1.5 h-1.5 rounded-full {{ $config['dot'] }}"></span>
    <span>{{ $config['label'] }}</span>
</span>
