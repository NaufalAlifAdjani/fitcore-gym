<?php

declare(strict_types=1);

namespace App\Support;

class PhoneNumberHelper
{
    /**
     * Menormalisasi nomor telepon Indonesia menjadi format 628... untuk disimpan ke database.
     *
     * - Diawali 0 -> ganti 0 di depan dengan 62 (0821... -> 62821...)
     * - Diawali 8 -> tambahkan 62 di depan (821... -> 62821...)
     * - Sudah diawali 62 -> biarkan (62821... -> 62821...)
     */
    public static function normalize(?string $phone): ?string
    {
        if ($phone === null) {
            return null;
        }

        $trimmed = trim($phone);

        if ($trimmed === '') {
            return null;
        }

        $digits = preg_replace('/[^0-9]/', '', $trimmed);

        if ($digits === null || $digits === '') {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            return '62'.substr($digits, 1);
        }

        if (str_starts_with($digits, '8')) {
            return '62'.$digits;
        }

        return $digits;
    }
}
