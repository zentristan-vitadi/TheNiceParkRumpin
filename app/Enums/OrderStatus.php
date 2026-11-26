<?php

namespace App\Enums;

enum OrderStatus: string
{
    case PendingPayment = 'menunggu_pembayaran';
    case Paid = 'lunas';
    case Expired = 'kedaluwarsa';
    case Cancelled = 'dibatalkan';

    public function label(): string
    {
        return match ($this) {
            self::PendingPayment => 'Menunggu Pembayaran',
            self::Paid => 'Lunas',
            self::Expired => 'Kedaluwarsa',
            self::Cancelled => 'Dibatalkan',
        };
    }

    /**
     * @return array{bg: string, text: string}
     */
    public function badgeClasses(): array
    {
        return match ($this) {
            self::PendingPayment => ['bg' => 'bg-[#FFF6D6]', 'text' => 'text-[#7A5C00]'],
            self::Paid => ['bg' => 'bg-brand-tertiary', 'text' => 'text-brand-primary'],
            self::Expired => ['bg' => 'bg-[#EEF1EF]', 'text' => 'text-brand-muted'],
            self::Cancelled => ['bg' => 'bg-[#FBE9E7]', 'text' => 'text-brand-danger'],
        };
    }
}
