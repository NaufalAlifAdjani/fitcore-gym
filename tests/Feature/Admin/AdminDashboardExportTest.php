<?php

namespace Tests\Feature\Admin;

use App\Models\Bank;
use App\Models\CheckIn;
use App\Models\MemberProfile;
use App\Models\Membership;
use App\Models\MembershipPackage;
use App\Models\Payment;
use App\Models\PtPackage;
use App\Models\User;
use App\Support\CsvExportHelper;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use Tests\TestCase;

class AdminDashboardExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_download_multi_sheet_dashboard_excel_workbook(): void
    {
        $admin = User::factory()->create(['name' => 'Admin FitCore', 'role' => 'admin']);
        $member = User::factory()->create(['name' => 'Budi Santoso', 'email' => 'budi@fitcore.test', 'role' => 'member']);
        MemberProfile::create(['user_id' => $member->id, 'member_code' => '#FC-2026']);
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
            'check_in_date' => today()->toDateString(),
            'method' => 'qr',
            'checked_by' => $admin->id,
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
            'verified_by' => $admin->id,
            'verified_at' => now(),
        ]);

        // Pending payment in period
        Payment::create([
            'invoice_id' => 'INV-PENDING-303',
            'member_id' => $member->id,
            'bank_id' => $bank->id,
            'package_id' => $membershipPackage->id,
            'package_type' => 'membership',
            'payment_type' => 'membership',
            'amount' => 250000,
            'bank_sender' => 'BRI',
            'status' => 'pending',
            'transfer_date' => now(),
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard.export'));

        $response->assertOk();
        $this->assertStringContainsString(
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            (string) $response->headers->get('content-type')
        );
        $disposition = (string) $response->headers->get('content-disposition');
        $this->assertStringContainsString('laporan-dashboard-fitcore-', $disposition);
        $this->assertStringContainsString('.xlsx', $disposition);

        $spreadsheet = $this->loadSpreadsheet($response->streamedContent());
        $sheetNames = $spreadsheet->getSheetNames();

        $this->assertSame([
            'Ringkasan',
            'Pendapatan & Tren',
            'Transaksi Membership',
            'Transaksi Paket PT',
            'Menunggu Verifikasi',
            'Aktivitas Check-In',
        ], $sheetNames);

        foreach ($sheetNames as $name) {
            $this->assertLessThanOrEqual(31, mb_strlen($name));
        }

        // Sheet 1: Ringkasan
        $summarySheet = $spreadsheet->getSheetByName('Ringkasan');
        $summaryRawText = $this->flattenSheetText($summarySheet?->toArray(null, true, false) ?? []);
        $this->assertStringContainsString('LAPORAN PERFORMA & PENDAPATAN DASHBOARD ADMIN FITCORE GYM', $summaryRawText);
        $this->assertStringContainsString('Admin FitCore', $summaryRawText);
        $this->assertStringContainsString('1500000', $summaryRawText);
        $this->assertStringContainsString('Rp 1.500.000', $summaryRawText);
        $this->assertStringContainsString('700000', $summaryRawText);
        $this->assertStringContainsString('300000', $summaryRawText);
        $this->assertStringContainsString('800000', $summaryRawText);

        // Sheet 2: Pendapatan & Tren
        $trendText = $this->flattenSheetText($spreadsheet->getSheetByName('Pendapatan & Tren')?->toArray(null, true, false) ?? []);
        $this->assertStringContainsString('KOMPOSISI PENDAPATAN (GYM VS PERSONAL TRAINER)', $trendText);
        $this->assertStringContainsString('Gold Membership', $trendText);
        $this->assertStringContainsString('Pro PT 8 Sesi', $trendText);

        // Sheet 3: Transaksi Membership
        $membershipText = $this->flattenSheetText($spreadsheet->getSheetByName('Transaksi Membership')?->toArray(null, true, false) ?? []);
        $this->assertStringContainsString('INV-MBR-101', $membershipText);
        $this->assertStringContainsString('Gold Membership', $membershipText);
        $this->assertStringNotContainsString('INV-PT-202', $membershipText);
        $this->assertStringNotContainsString('INV-PENDING-303', $membershipText);

        // Sheet 4: Transaksi Paket PT (must NOT include deprecated payout_status column)
        $ptRows = $spreadsheet->getSheetByName('Transaksi Paket PT')?->toArray(null, true, false) ?? [];
        $ptText = $this->flattenSheetText($ptRows);
        $this->assertStringContainsString('INV-PT-202', $ptText);
        $this->assertStringContainsString('Pro PT 8 Sesi', $ptText);
        $this->assertStringContainsString('Coach Rama', $ptText);
        $this->assertStringNotContainsString('Status Pencairan Komisi', $ptText);
        $this->assertStringNotContainsString('INV-MBR-101', $ptText);

        // Sheet 5: Menunggu Verifikasi
        $pendingText = $this->flattenSheetText($spreadsheet->getSheetByName('Menunggu Verifikasi')?->toArray(null, true, false) ?? []);
        $this->assertStringContainsString('INV-PENDING-303', $pendingText);
        $this->assertStringNotContainsString('INV-MBR-101', $pendingText);

        // Sheet 6: Aktivitas Check-In
        $checkInText = $this->flattenSheetText($spreadsheet->getSheetByName('Aktivitas Check-In')?->toArray(null, true, false) ?? []);
        $this->assertStringContainsString('#FC-2026', $checkInText);
        $this->assertStringContainsString('Budi Santoso', $checkInText);
        $this->assertStringContainsString('QR Code', $checkInText);
        $this->assertStringContainsString('Admin FitCore', $checkInText);
    }

    public function test_dashboard_export_respects_date_filter_parameters_across_sheets(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $member = User::factory()->create(['name' => 'Sari Dewi', 'role' => 'member']);
        $bank = Bank::create([
            'name' => 'BNI',
            'account_number' => '9876543210',
            'account_holder' => 'FitCore Gym',
            'status' => 'active',
        ]);
        $package = MembershipPackage::create([
            'name' => 'Silver Membership',
            'tier' => 'Standard',
            'price' => 450000,
            'duration_in_days' => 30,
            'facilities' => ['Gym access'],
            'is_active' => true,
        ]);

        $twoMonthsAgo = now()->subMonths(2);

        $membership = Membership::create([
            'member_id' => $member->id,
            'membership_package_id' => $package->id,
            'start_date' => $twoMonthsAgo->toDateString(),
            'end_date' => $twoMonthsAgo->copy()->addDays(30)->toDateString(),
            'status' => 'expired',
        ]);

        Payment::create([
            'invoice_id' => 'INV-OLD-404',
            'member_id' => $member->id,
            'bank_id' => $bank->id,
            'package_id' => $package->id,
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
            'package_id' => $package->id,
            'package_type' => 'membership',
            'payment_type' => 'membership',
            'amount' => 600000,
            'status' => 'verified',
            'verified_at' => now(),
            'created_at' => now(),
        ]);

        Payment::create([
            'invoice_id' => 'INV-OLD-PEND',
            'member_id' => $member->id,
            'bank_id' => $bank->id,
            'package_id' => $package->id,
            'package_type' => 'membership',
            'payment_type' => 'membership',
            'amount' => 350000,
            'status' => 'pending',
            'transfer_date' => $twoMonthsAgo,
            'created_at' => $twoMonthsAgo,
        ]);

        Payment::create([
            'invoice_id' => 'INV-NOW-PEND',
            'member_id' => $member->id,
            'bank_id' => $bank->id,
            'package_id' => $package->id,
            'package_type' => 'membership',
            'payment_type' => 'membership',
            'amount' => 350000,
            'status' => 'pending',
            'transfer_date' => now(),
            'created_at' => now(),
        ]);

        CheckIn::create([
            'member_id' => $member->id,
            'membership_id' => $membership->id,
            'checked_in_at' => $twoMonthsAgo,
            'check_in_date' => $twoMonthsAgo->toDateString(),
            'method' => 'manual',
        ]);

        $start = $twoMonthsAgo->copy()->startOfMonth()->toDateString();
        $end = $twoMonthsAgo->copy()->endOfMonth()->toDateString();

        $response = $this->actingAs($admin)->get(route('admin.dashboard.export', [
            'period' => 'custom',
            'start_date' => $start,
            'end_date' => $end,
        ]));

        $response->assertOk();
        $spreadsheet = $this->loadSpreadsheet($response->streamedContent());

        $summaryText = $this->flattenSheetText($spreadsheet->getSheetByName('Ringkasan')?->toArray(null, true, false) ?? []);
        $this->assertStringContainsString('450000', $summaryText);

        $membershipText = $this->flattenSheetText($spreadsheet->getSheetByName('Transaksi Membership')?->toArray(null, true, false) ?? []);
        $this->assertStringContainsString('INV-OLD-404', $membershipText);
        $this->assertStringNotContainsString('INV-NOW-505', $membershipText);

        $pendingText = $this->flattenSheetText($spreadsheet->getSheetByName('Menunggu Verifikasi')?->toArray(null, true, false) ?? []);
        $this->assertStringContainsString('INV-OLD-PEND', $pendingText);
        $this->assertStringNotContainsString('INV-NOW-PEND', $pendingText);

        $checkInText = $this->flattenSheetText($spreadsheet->getSheetByName('Aktivitas Check-In')?->toArray(null, true, false) ?? []);
        $this->assertStringContainsString('Sari Dewi', $checkInText);
    }

    public function test_dashboard_page_renders_excel_export_button_with_active_filters(): void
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
            ->assertSee('Unduh Laporan (Excel)')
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

    public function test_dashboard_excel_export_neutralizes_whitespace_and_control_char_formulas(): void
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
            'package_id' => $package->id,
            'bank_id' => $bank->id,
            'invoice_id' => '-1+1',
            'payment_type' => 'membership',
            'package_type' => 'membership',
            'amount' => 150000,
            'status' => 'verified',
            'bank_sender' => "\r+SUM(1,2)",
            'verified_at' => now(),
            'created_at' => now(),
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard.export'));
        $response->assertOk();

        $spreadsheet = $this->loadSpreadsheet($response->streamedContent());

        $summarySheet = $spreadsheet->getSheetByName('Ringkasan');
        $this->assertNotNull($summarySheet);
        $this->assertSame("'\t=CMD('calc')", $summarySheet->getCell('B6')->getValue());
        $this->assertSame(DataType::TYPE_STRING, $summarySheet->getCell('B6')->getDataType());

        $membershipSheet = $spreadsheet->getSheetByName('Transaksi Membership');
        $this->assertNotNull($membershipSheet);
        $this->assertSame("'-1+1", $membershipSheet->getCell('B5')->getValue());
        $this->assertSame(DataType::TYPE_STRING, $membershipSheet->getCell('B5')->getDataType());
        $this->assertSame("' =HYPERLINK(\"https://evil.test\")", $membershipSheet->getCell('D5')->getValue());
        $this->assertSame(DataType::TYPE_STRING, $membershipSheet->getCell('D5')->getDataType());
        // XML parser normalizes bare CR (\r) to LF (\n) when reading .xlsx back
        $this->assertSame("'\n+SUM(1,2)", $membershipSheet->getCell('H5')->getValue());
        $this->assertSame(DataType::TYPE_STRING, $membershipSheet->getCell('H5')->getDataType());
        $this->assertSame("'\r+SUM(1,2)", CsvExportHelper::sanitizeCell("\r+SUM(1,2)"));
        $this->assertSame('-', CsvExportHelper::sanitizeCell('-'));
        $this->assertSame("'\n=1+1", CsvExportHelper::sanitizeCell("\n=1+1"));
    }

    /**
     * Load streamed .xlsx binary content into a PhpSpreadsheet instance.
     */
    private function loadSpreadsheet(string $binary): Spreadsheet
    {
        $tmpPath = tempnam(sys_get_temp_dir(), 'fitcore_xlsx_');
        file_put_contents($tmpPath, $binary);

        try {
            return IOFactory::load($tmpPath);
        } finally {
            @unlink($tmpPath);
        }
    }

    /**
     * Flatten worksheet cells into a searchable string for assertions.
     *
     * @param  array<int, array<int, mixed>>  $rows
     */
    private function flattenSheetText(array $rows): string
    {
        $parts = [];
        foreach ($rows as $row) {
            foreach ($row as $cell) {
                if ($cell !== null && $cell !== '') {
                    $parts[] = (string) $cell;
                }
            }
        }

        return implode(' | ', $parts);
    }
}
