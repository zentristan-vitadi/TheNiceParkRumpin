<?php

namespace App\Enums;

enum SchoolRequestStatus: string
{
    case Pending = 'menunggu';
    case Approved = 'disetujui';
    case Rejected = 'ditolak';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Menunggu Persetujuan',
            self::Approved => 'Disetujui',
            self::Rejected => 'Ditolak',
        };
    }

    /**
     * @return array{bg: string, text: string}
     */
    public function badgeClasses(): array
    {
        return match ($this) {
            self::Pending => ['bg' => 'bg-[#FFF6D6]', 'text' => 'text-[#7A5C00]'],
            self::Approved => ['bg' => 'bg-brand-tertiary', 'text' => 'text-brand-primary'],
            self::Rejected => ['bg' => 'bg-[#FBE9E7]', 'text' => 'text-brand-danger'],
        };
    }
}
