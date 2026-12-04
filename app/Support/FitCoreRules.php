<?php

namespace App\Support;

final class FitCoreRules
{
    /*1. Menghitung pembagian bagi hasil transaksi FitCore.*/
    public static function calculateRevenueSplit(int $amount, string $packageType): array
    {
        // Decision 1 (D1): Validasi nominal negatif/nol
        if ($amount <= 0) {
            throw new \InvalidArgumentException('Nominal pembayaran tidak valid');
        }

        // Decision 2 (D2): Transaksi paket PT (70% Pelatih, 30% Gym)
        if ($packageType === 'pt_session') {
            return [
                'trainer_revenue' => (int) round($amount * 0.70),
                'gym_revenue'     => (int) round($amount * 0.30),
            ];
        }

        // Decision 3 (D3): Transaksi paket Membership (100% Gym)
        if ($packageType === 'membership') {
            return [
                'trainer_revenue' => 0,
                'gym_revenue'     => $amount,
            ];
        }

        throw new \InvalidArgumentException('Tipe paket tidak valid');
    }

    /* 2. Validasi batas maksimal 3 reservasi sesi aktif (WBS 4.4.2) */
    public static function validateBookingQuota(int $activeSessionsCount): bool
    {
        // Decision 1 (D1): Batas maksimal 3 sesi aktif
        if ($activeSessionsCount >= 3) {
            throw new \Exception('Batas maksimal 3 reservasi aktif telah tercapai');
        }
        return true;
    }

    /*3. Validasi aturan pembatalan sesi latihan PT (WBS 4.5.1 / BR-02).*/
    public static function validateCancellation(string $status, int $hoursNotice): bool
    {
        // Decision 1 (D1): Sesi berstatus processing tidak dapat dibatalkan
        if ($status === 'processing') {
            throw new \Exception('Sesi sedang diproses dan tidak dapat dibatalkan');
        }

        // Decision 2 (D2): Pembatalan minimal H-12 jam sebelum jadwal
        if ($hoursNotice < 12) {
            throw new \Exception('Pembatalan sesi minimal dilakukan 12 jam sebelum jadwal');
        }
        return true;
    }

    /*4. Validasi ketersediaan jadwal shift pelatih gym 24 jam (WBS 4.3.1).*/
    public static function isWithinTrainerShift(string $shift, int $hour): bool
    {
        if ($shift === 'pagi') {
            return ($hour >= 6 && $hour <= 13);
        }

        if ($shift === 'sore') {
            return ($hour >= 14 && $hour <= 21);
        }

        if ($shift === 'fleksibel') {
            return ($hour >= 0 && $hour <= 23);
        }
        return false;
    }
}