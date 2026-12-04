<?php

namespace Tests\Unit;

use App\Support\FitCoreRules;
use PHPUnit\Framework\TestCase;

final class FitCoreBusinessRulesTest extends TestCase
{
    /** TC01: Bagi hasil paket PT (70% Pelatih, 30% Gym) */
    public function test_tc01_bagi_hasil_transaksi_paket_pt_70_persen_trainer(): void
    {
        $result = FitCoreRules::calculateRevenueSplit(600000, 'pt_session');

        $this->assertSame(420000, $result['trainer_revenue']);
        $this->assertSame(180000, $result['gym_revenue']);
    }

    /** TC02: Bagi hasil paket membership (100% Gym, 0% Pelatih) */
    public function test_tc02_bagi_hasil_transaksi_membership_100_persen_gym(): void
    {
        $result = FitCoreRules::calculateRevenueSplit(350000, 'membership');

        $this->assertSame(0, $result['trainer_revenue']);
        $this->assertSame(350000, $result['gym_revenue']);
    }

    /** TC03: Nominal negatif melempar InvalidArgumentException */
    public function test_tc03_nominal_pembayaran_negatif_melempar_exception(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Nominal pembayaran tidak valid');

        FitCoreRules::calculateRevenueSplit(-50000, 'membership');
    }

    /** TC04: Booking sesi ke-4 ditolak jika sudah ada 3 sesi aktif */
    public function test_tc04_booking_keempat_ditolak_jika_ada_tiga_sesi_aktif(): void
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Batas maksimal 3 reservasi aktif telah tercapai');

        FitCoreRules::validateBookingQuota(3);
    }

    /** TC05: Booking diizinkan jika sesi aktif kurang dari 3 */
    public function test_tc05_booking_diizinkan_jika_sesi_aktif_kurang_dari_tiga(): void
    {
        $this->assertTrue(FitCoreRules::validateBookingQuota(2));
    }

    /** TC06: Sesi berstatus PROCESSING ditolak dari pembatalan */
    public function test_tc06_pembatalan_ditolak_jika_status_sesi_processing(): void
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Sesi sedang diproses dan tidak dapat dibatalkan');

        FitCoreRules::validateCancellation('processing', 24);
    }

    /** TC07: Pembatalan kurang dari 12 jam (H-12) ditolak */
    public function test_tc07_pembatalan_ditolak_jika_kurang_dari_h_minus_12_jam(): void
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Pembatalan sesi minimal dilakukan 12 jam sebelum jadwal');

        FitCoreRules::validateCancellation('confirmed', 6);
    }

    /** TC08: Pembatalan memenuhi syarat diizinkan */
    public function test_tc08_pembatalan_diizinkan_jika_memenuhi_syarat(): void
    {
        $this->assertTrue(FitCoreRules::validateCancellation('confirmed', 24));
    }

    /** TC09: Shift pagi jam 09:00 valid, jam 16:00 invalid */
    public function test_tc09_shift_pagi_validasi_jam_kerja(): void
    {
        $this->assertTrue(FitCoreRules::isWithinTrainerShift('pagi', 9));
        $this->assertFalse(FitCoreRules::isWithinTrainerShift('pagi', 16));
    }
}