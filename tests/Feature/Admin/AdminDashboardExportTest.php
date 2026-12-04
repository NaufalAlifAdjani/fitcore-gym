<?php

namespace Tests\Feature\Admin;

use App\Models\Bank;
use App\Models\CheckIn;
use App\Models\Membership;
use App\Models\MembershipPackage;
use App\Models\Payment;
use App\Models\PtPackage;
use App\Models\User;
use App\Support\CsvExportHelper;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_download_dashboard_report_csv_with_summary_and_verified_transactions(): void
    {
        $admin = User::factory()->create(['name' => 'Admin FitCore', 'role' => 'admin']);
        $member = User::factory()->create(['name' => 'Budi Santoso', 'email' => 'budi@fitcore.test', 'role' => 'member']);
        $trainer = User::factory()->create(['name' => 'Coach Rama', 'role' => 'trainer', 'status' => 'active']);

        $bank = Bank::create([
            'name' => 'BCA',
            'account_number' => '1234567890',
            'account_holder' => 'FitCore Gym',
            'status' => 'active',
        ]);

        $membershipPackage = MembershipPackage::create([
            'name' => 'Gold Membership',
            'tier' => 'Premium',
            'price' => 500000,
            'duration_in_days' => 30,
            'facilities' => ['Gym access'],
            'is_active' => true,
        ]);

        $ptPackage = PtPackage::factory()->create([
            'name' => 'Pro PT 8 Sesi',
            'pt_session_count' => 8,
            'price' => 1000000,
        ]);

        $membership = Membership::create([
            'member_id' => $member->id,
            'membership_package_id' => $membershipPackage->id,
            'start_date' => today(),
            'end_date' => today()->addDays(30),
            'status' => 'active',
        ]);

        CheckIn::create([
            'member_id' => $member->id,
            'membership_id' => $membership->id,
            'checked_in_at' => now(),
            'method' => 'manual',
        ]);

        // Verified membership payment
        Payment::create([
            'invoice_id' => 'INV-MBR-101',
            'member_id' => $member->id,
            'bank_id' => $bank->id,
            'package_id' => $membershipPackage->id,
            'package_type' => 'membership',
            'payment_type' => 'membership',
            'amount' => 500000,
            'bank_sender' => 'BCA',
            'bank_destination' => 'BCA FitCore',
            'status' => 'verified',
            'verified_by' => $admin->id,
            'verified_at' => now(),
        ]);

        // Verified PT package payment (auto splits 70% trainer = 700000, 30% gym = 300000)
        Payment::create([
            'invoice_id' => 'INV-PT-202',
            'member_id' => $member->id,
            'trainer_id' => $trainer->id,
            'bank_id' => $bank->id,
            'pt_package_id' => $ptPackage->id,
            'package_id' => $ptPackage->id,
            'package_type' => 'pt_session',
            'payment_type' => 'pt_package',
            'amount' => 1000000,
            'bank_sender' => 'Mandiri',
            'bank_destination' => 'BCA FitCore',
            'status' => 'verified',
            'payout_status' => 'pending',
            'verified_by' => $admin->id,
            'verified_at' => now(),
        ]);

        // Pending payment (must NOT appear in verified transactions section)
        Payment::create([
            'invoice_id' => 'INV-PENDING-303',
            'member_id' => $member->id,
            'bank_id' => $bank->id,
            'package_id' => $membershipPackage->id,
            'package_type' => 'membership',
            'payment_type' => 'membership',
            'amount' => 250000,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard.export'));

        $response->assertOk();
        $this->assertStringContainsString('text/csv', (string) $response->headers->get('content-type'));
        $this->assertStringContainsString('laporan-dashboard-fitcore-', (string) $response->headers->get('content-disposition'));

        $content = $response->streamedContent();
        $rows = $this->parseCsvRows($content);

        $this->assertContains(['LAPORAN PERFORMA & PENDAPATAN DASHBOARD ADMIN FITCORE GYM'], $rows);
        $this->assertContains(['Diekspor Oleh', 'Admin FitCore'], $rows);
        $this->assertContains(['Total Member Aktif', '1', '1 Member'], $rows);
        $this->assertContains(['Total Trainer Aktif', '1', '1 Trainer'], $rows);
        $this->assertContains(['Total Check-in Periode', '1', '1 Presensi'], $rows);
        $this->assertContains(['Total Pendapatan Bruto Terverifikasi', '1500000', 'Rp 1.500.000'], $rows);
        $this->assertContains(['Total Komisi Personal Trainer (70%)', '700000', 'Rp 700.000'], $rows);
        $this->assertContains(['Total Porsi Gym dari Sesi PT (30%)', '300000', 'Rp 300.000'], $rows);
        $this->assertContains(['Estimasi Pendapatan Bersih Gym', '800000', 'Rp 800.000'], $rows);
        $this->assertContains(['Antrean Pembayaran Menunggu Verifikasi', '1', '1 Transaksi Pending'], $rows);

        // Verified transactions included
        $this->assertStringContainsString('INV-MBR-101', $content);
        $this->assertStringContainsString('Gold Membership', $content);
        $this->assertStringContainsString('INV-PT-202', $content);
        $this->assertStringContainsString('Pro PT 8 Sesi', $content);
        $this->assertStringContainsString('Coach Rama', $content);

        // Pending transaction excluded from verified rows
        $this->assertStringNotContainsString('INV-PENDING-303', $content);
    }

    public function test_dashboard_export_respects_date_filter_parameters(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $member = User::factory()->create(['name' => 'Sari Dewi', 'role' => 'member']);
        $bank = Bank::create([
            'name' => 'BNI',
            'account_number' => '9876543210',
            'account_holder' => 'FitCore Gym',
            'status' => 'active',
        ]);

        $twoMonthsAgo = now()->subMonths(2);

        Payment::create([
            'invoice_id' => 'INV-OLD-404',
            'member_id' => $member->id,
            'bank_id' => $bank->id,
            'package_type' => 'membership',
            'payment_type' => 'membership',
            'amount' => 450000,
            'status' => 'verified',
            'verified_at' => $twoMonthsAgo,
            'created_at' => $twoMonthsAgo,
        ]);

        Payment::create([
            'invoice_id' => 'INV-NOW-505',
            'member_id' => $member->id,
            'bank_id' => $bank->id,
            'package_type' => 'membership',
            'payment_type' => 'membership',
            'amount' => 600000,
            'status' => 'verified',
            'verified_at' => now(),
            'created_at' => now(),
        ]);

        $start = $twoMonthsAgo->copy()->startOfMonth()->toDateString();
        $end = $twoMonthsAgo->copy()->endOfMonth()->toDateString();

        $response = $this->actingAs($admin)->get(route('admin.dashboard.export', [
            'period' => 'custom',
            'start_date' => $start,
            'end_date' => $end,
        ]));

        $response->assertOk();
        $content = $response->streamedContent();
        $rows = $this->parseCsvRows($content);

        $this->assertStringContainsString('INV-OLD-404', $content);
        $this->assertContains(['Total Pendapatan Bruto Terverifikasi', '450000', 'Rp 450.000'], $rows);
        $this->assertStringNotContainsString('INV-NOW-505', $content);
    }

    public function test_dashboard_page_renders_export_button_with_active_filters(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $start = now()->subDays(6)->toDateString();
        $end = now()->toDateString();

        $response = $this->actingAs($admin)->get(route('admin.dashboard', [
            'period' => '7_days',
            'start_date' => $start,
            'end_date' => $end,
        ]));

        $response->assertOk()
            ->assertSee('Unduh Laporan (CSV)')
            ->assertSee(route('admin.dashboard.export', [
                'period' => '7_days',
                'start_date' => $start,
                'end_date' => $end,
            ]));
    }

    public function test_non_admin_cannot_export_dashboard_report(): void
    {
        $member = User::factory()->create(['role' => 'member']);
        $trainer = User::factory()->create(['role' => 'trainer']);

        $this->actingAs($member)
            ->get(route('admin.dashboard.export'))
            ->assertForbidden();

        $this->actingAs($trainer)
            ->get(route('admin.dashboard.export'))
            ->assertForbidden();
    }

    public function test_guest_cannot_export_dashboard_report(): void
    {
        $this->get(route('admin.dashboard.export'))
            ->assertRedirect(route('login'));
    }

    public function test_dashboard_export_neutralizes_whitespace_and_control_char_csv_formulas(): void
    {
        $admin = User::factory()->create([
            'name' => "\t=CMD('calc')",
            'role' => 'admin',
        ]);
        $member = User::factory()->create([
            'name' => ' =HYPERLINK("https://evil.test")',
            'email' => 'safe.member@fitcore.test',
            'role' => 'member',
        ]);
        $bank = Bank::create([
            'name' => 'BCA',
            'account_number' => '1234567890',
            'account_holder' => 'FitCore Gym',
            'status' => 'active',
        ]);
        $package = MembershipPackage::create([
            'name' => 'Basic',
            'tier' => 'Standard',
            'price' => 150000,
            'duration_in_days' => 30,
            'facilities' => ['Gym access'],
            'is_active' => true,
        ]);

        Payment::create([
            'member_id' => $member->id,
            'membership_package_id' => $package->id,
            'bank_id' => $bank->id,
            'invoice_id' => '-1+1',
            'payment_type' => 'membership',
            'amount' => 150000,
            'status' => 'verified',
            'bank_sender' => "\r+SUM(1,2)",
            'verified_at' => now(),
            'created_at' => now(),
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard.export'));
        $response->assertOk();

        $content = $response->streamedContent();
        $this->assertStringContainsString("'\t=CMD('calc')", $content);
        $this->assertStringContainsString("' =HYPERLINK(", $content);
        $this->assertStringContainsString("'-1+1", $content);
        $this->assertStringContainsString("'\r+SUM(1,2)", $content);
        $this->assertSame('-', CsvExportHelper::sanitizeCell('-'));
        $this->assertSame("'\n=1+1", CsvExportHelper::sanitizeCell("\n=1+1"));
    }

    /**
     * Parse raw UTF-8 CSV content (stripping BOM) into array rows.
     *
     * @return array<int, array<int, string|null>>
     */
    private function parseCsvRows(string $content): array
    {
        $clean = ltrim($content, "\xEF\xBB\xBF");
        $lines = preg_split("/\r\n|\n|\r/", trim($clean)) ?: [];

        return array_map(static fn (string $line): array => str_getcsv($line), $lines);
    }
}
