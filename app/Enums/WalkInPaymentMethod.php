<?php

declare(strict_types=1);

namespace App\Enums;

enum WalkInPaymentMethod: string
{
    case Cash = 'cash';
    case Qris = 'qris';
    case Transfer = 'transfer';

    /**
     * Label Bahasa Indonesia untuk tampilan UI & laporan.
     */
    public function label(): string
    {
        return match ($this) {
            self::Cash => 'Tunai',
            self::Qris => 'QRIS',
            self::Transfer => 'Transfer Bank',
        };
    }

    /**
     * Daftar seluruh nilai enum untuk validasi.
     *
     * @return array<int, string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
