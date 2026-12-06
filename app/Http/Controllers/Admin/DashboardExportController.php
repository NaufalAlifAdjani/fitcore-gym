<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Services\AdminDashboardReportService;
use App\Support\CsvExportHelper;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DashboardExportController extends Controller
{
    private const IDR_FORMAT = '"Rp "#,##0';

    private const INT_FORMAT = '#,##0';

    /**
     * Export the Admin Dashboard performance report as a multi-sheet Excel (.xlsx) workbook.
     */
    public function __invoke(Request $request, AdminDashboardReportService $reportService): StreamedResponse
    {
        Gate::authorize('access-admin-dashboard');

        $range = $reportService->resolveDateRange($request);
        $startDate = $range['start'];
        $endDate = $range['end'];

        $verifiedPayments = $reportService->getVerifiedPayments($startDate, $endDate);
        $summary = $reportService->getSummaryMetrics(
            $startDate,
            $endDate,
            $range['period'],
            $range['hasExplicitStartDate'],
            $verifiedPayments
        );
        $packageBreakdown = $reportService->getPackageRevenueBreakdown($verifiedPayments);
        $trend = $reportService->getRevenueTrendRows(
            $startDate,
            $endDate,
            $range['period'],
            $range['label'],
            $verifiedPayments
        );
        $pendingPayments = $reportService->getPendingPayments($startDate, $endDate);
        $checkIns = $reportService->getCheckIns($startDate, $endDate);

        $membershipPayments = $verifiedPayments
            ->filter(fn (Payment $payment): bool => ! $reportService->isPtPayment($payment))
            ->values();
        $ptPayments = $verifiedPayments
            ->filter(fn (Payment $payment): bool => $reportService->isPtPayment($payment))
            ->values();

        $exportedAt = now();
        $exportedBy = $request->user()?->name ?? 'Administrator';

        $spreadsheet = new Spreadsheet;
        $spreadsheet->getProperties()
            ->setCreator(CsvExportHelper::sanitizeCell($exportedBy))
            ->setTitle('Laporan Performa & Pendapatan Dashboard Admin FitCore Gym')
            ->setSubject('Laporan Dashboard FitCore '.$range['label']);

        $this->buildSummarySheet($spreadsheet->getActiveSheet(), $range, $startDate, $endDate, $summary, $exportedAt, $exportedBy);
        $this->buildRevenueAndTrendSheet($this->createSheet($spreadsheet, 'Pendapatan & Tren'), $range, $summary, $membershipPayments->count(), $ptPayments->count(), $packageBreakdown, $trend);
        $this->buildMembershipTransactionsSheet($this->createSheet($spreadsheet, 'Transaksi Membership'), $range, $membershipPayments, $reportService);
        $this->buildPtTransactionsSheet($this->createSheet($spreadsheet, 'Transaksi Paket PT'), $range, $ptPayments, $reportService);
        $this->buildPendingPaymentsSheet($this->createSheet($spreadsheet, 'Menunggu Verifikasi'), $range, $pendingPayments, $reportService);
        $this->buildCheckInsSheet($this->createSheet($spreadsheet, 'Aktivitas Check-In'), $range, $checkIns);

        $spreadsheet->setActiveSheetIndex(0);

        $fileName = 'laporan-dashboard-fitcore-'.$startDate->format('Ymd').'-'.$endDate->format('Ymd').'.xlsx';

        return response()->streamDownload(function () use ($spreadsheet): void {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
            $spreadsheet->disconnectWorksheets();
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Cache-Control' => 'max-age=0',
        ]);
    }

    /**
     * Create and attach a new worksheet with Excel-safe title length (<= 31 chars).
     */
    private function createSheet(Spreadsheet $spreadsheet, string $title): Worksheet
    {
        $sheet = $spreadsheet->createSheet();
        $sheet->setTitle(mb_substr($title, 0, 31));

        return $sheet;
    }

    /**
     * Build Sheet 1: Ringkasan (metadata and headline KPI metrics).
     *
     * @param  array{start: Carbon, end: Carbon, period: string, label: string, hasExplicitStartDate: bool}  $range
     * @param  array<string, int|float>  $summary
     */
    private function buildSummarySheet(
        Worksheet $sheet,
        array $range,
        Carbon $startDate,
        Carbon $endDate,
        array $summary,
        Carbon $exportedAt,
        string $exportedBy
    ): void {
        $sheet->setTitle('Ringkasan');

        $this->applyBanner($sheet, 'LAPORAN PERFORMA & PENDAPATAN DASHBOARD ADMIN FITCORE GYM', 'Periode: '.$range['label'], 3);

        $this->writeRow($sheet, 4, ['Periode Filter', CsvExportHelper::sanitizeCell($range['label']), $startDate->format('d/m/Y').' - '.$endDate->format('d/m/Y')]);
        $this->writeRow($sheet, 5, ['Waktu Export', $exportedAt->format('d/m/Y H:i:s').' WIB', '']);
        $this->writeRow($sheet, 6, ['Diekspor Oleh', CsvExportHelper::sanitizeCell($exportedBy), '']);
        $this->applyDataBorders($sheet, 4, 6, 3);

        $this->applySectionHeading($sheet, 8, 'RINGKASAN METRIK UTAMA', 3);
        $this->writeTableHeader($sheet, 9, ['Metrik', 'Nilai (Angka / IDR)', 'Format Keterangan']);

        $metricsRows = [
            ['Total Member Aktif', (int) $summary['activeMembers'], $summary['activeMembers'].' Member', false],
            ['Total Trainer Aktif', (int) $summary['totalActiveTrainers'], $summary['totalActiveTrainers'].' Trainer', false],
            ['Total Check-in Periode', (int) $summary['totalCheckIns'], $summary['totalCheckIns'].' Presensi', false],
            ['Pendapatan Paket Membership (Terverifikasi)', (int) round($summary['membershipRevenue']), CsvExportHelper::formatIdr((float) $summary['membershipRevenue']), true],
            ['Pendapatan Paket Sesi PT Bruto (Terverifikasi)', (int) round($summary['ptRevenue']), CsvExportHelper::formatIdr((float) $summary['ptRevenue']), true],
            ['Total Pendapatan Bruto Terverifikasi', (int) round($summary['totalRevenue']), CsvExportHelper::formatIdr((float) $summary['totalRevenue']), true],
            ['Total Komisi Personal Trainer (70%)', (int) round($summary['totalTrainerCommission']), CsvExportHelper::formatIdr((float) $summary['totalTrainerCommission']), true],
            ['Total Porsi Gym dari Sesi PT (30%)', (int) round($summary['totalPtGymRevenue']), CsvExportHelper::formatIdr((float) $summary['totalPtGymRevenue']), true],
            ['Estimasi Pendapatan Bersih Gym', (int) round($summary['netGymRevenue']), CsvExportHelper::formatIdr((float) $summary['netGymRevenue']), true],
            ['Antrean Pembayaran Menunggu Verifikasi', (int) $summary['pendingVerificationsCount'], $summary['pendingVerificationsCount'].' Transaksi Pending', false],
        ];

        $row = 10;
        foreach ($metricsRows as [$label, $value, $formatted, $isCurrency]) {
            $this->writeRow(
                $sheet,
                $row,
                [$label, $value, $formatted],
                idrColumns: $isCurrency ? [2] : [],
                intColumns: $isCurrency ? [] : [2]
            );
            $row++;
        }

        $this->applyDataBorders($sheet, 10, $row - 1, 3);
        $this->autoSizeColumns($sheet, 3);
    }

    /**
     * Build Sheet 2: Pendapatan & Tren (composition, per-package breakdown, and period trend).
     *
     * @param  array{start: Carbon, end: Carbon, period: string, label: string, hasExplicitStartDate: bool}  $range
     * @param  array<string, int|float>  $summary
     * @param  array<int, array{category: string, package_name: string, transactions_count: int, gross_revenue: float, trainer_share: float, gym_share: float}>  $packageBreakdown
     * @param  array{title: string, rows: array<int, array{label: string, transactions_count: int, gross_revenue: float, trainer_share: float, gym_share: float}>}  $trend
     */
    private function buildRevenueAndTrendSheet(
        Worksheet $sheet,
        array $range,
        array $summary,
        int $membershipCount,
        int $ptCount,
        array $packageBreakdown,
        array $trend
    ): void {
        $this->applyBanner($sheet, 'RINGKASAN PENDAPATAN, KOMPOSISI & TREN PERIODE', 'Periode: '.$range['label'], 6);

        // Section 1: Komposisi Gym vs Personal Trainer
        $this->applySectionHeading($sheet, 4, 'KOMPOSISI PENDAPATAN (GYM VS PERSONAL TRAINER)', 6);
        $this->writeTableHeader($sheet, 5, [
            'Kategori',
            'Jumlah Transaksi',
            'Pendapatan Bruto (IDR)',
            'Komisi PT 70% (IDR)',
            'Porsi Gym (IDR)',
            'Persentase dari Total',
        ]);

        $totalRevenue = (float) $summary['totalRevenue'];
        $membershipPct = $totalRevenue > 0 ? round(((float) $summary['membershipRevenue'] / $totalRevenue) * 100, 1).'%' : '0%';
        $ptPct = $totalRevenue > 0 ? round(((float) $summary['ptRevenue'] / $totalRevenue) * 100, 1).'%' : '0%';

        $this->writeRow($sheet, 6, [
            'Paket Membership',
            $membershipCount,
            (int) round($summary['membershipRevenue']),
            0,
            (int) round($summary['membershipRevenue']),
            $membershipPct,
        ], idrColumns: [3, 4, 5], intColumns: [2]);

        $this->writeRow($sheet, 7, [
            'Paket Sesi PT',
            $ptCount,
            (int) round($summary['ptRevenue']),
            (int) round($summary['totalTrainerCommission']),
            (int) round($summary['totalPtGymRevenue']),
            $ptPct,
        ], idrColumns: [3, 4, 5], intColumns: [2]);

        $this->writeRow($sheet, 8, [
            'Total Keseluruhan',
            $membershipCount + $ptCount,
            (int) round($summary['totalRevenue']),
            (int) round($summary['totalTrainerCommission']),
            (int) round($summary['netGymRevenue']),
            $totalRevenue > 0 ? '100%' : '0%',
        ], idrColumns: [3, 4, 5], intColumns: [2]);
        $this->applyDataBorders($sheet, 6, 8, 6);
        $this->applyTotalRowStyle($sheet, 8, 6);

        // Section 2: Rincian Pendapatan per Paket
        $row = 10;
        $this->applySectionHeading($sheet, $row, 'RINCIAN PENDAPATAN PER PAKET (TERVERIFIKASI)', 6);
        $row++;
        $this->writeTableHeader($sheet, $row, [
            'Kategori',
            'Nama Paket',
            'Jumlah Transaksi',
            'Pendapatan Bruto (IDR)',
            'Komisi PT (IDR)',
            'Porsi Gym (IDR)',
        ]);
        $row++;

        $pkgStartRow = $row;
        if ($packageBreakdown === []) {
            $this->writeEmptyRow($sheet, $row, 6, 'Tidak ada pendapatan paket terverifikasi pada periode filter ini.');
            $row++;
        } else {
            foreach ($packageBreakdown as $item) {
                $this->writeRow($sheet, $row, [
                    $item['category'],
                    CsvExportHelper::sanitizeCell($item['package_name']),
                    (int) $item['transactions_count'],
                    (int) round($item['gross_revenue']),
                    (int) round($item['trainer_share']),
                    (int) round($item['gym_share']),
                ], idrColumns: [4, 5, 6], intColumns: [3]);
                $row++;
            }
            $this->applyDataBorders($sheet, $pkgStartRow, $row - 1, 6);
        }

        // Section 3: Tren Pendapatan sesuai Periode Filter
        $row += 1;
        $this->applySectionHeading($sheet, $row, mb_strtoupper($trend['title']), 6);
        $row++;
        $this->writeTableHeader($sheet, $row, [
            'No',
            'Interval / Periode',
            'Jumlah Transaksi',
            'Pendapatan Bruto (IDR)',
            'Komisi PT (IDR)',
            'Porsi Gym (IDR)',
        ]);
        $row++;

        $trendStartRow = $row;
        foreach ($trend['rows'] as $index => $trendRow) {
            $this->writeRow($sheet, $row, [
                $index + 1,
                CsvExportHelper::sanitizeCell($trendRow['label']),
                (int) $trendRow['transactions_count'],
                (int) round($trendRow['gross_revenue']),
                (int) round($trendRow['trainer_share']),
                (int) round($trendRow['gym_share']),
            ], idrColumns: [4, 5, 6], intColumns: [1, 3]);
            $row++;
        }
        $this->applyDataBorders($sheet, $trendStartRow, $row - 1, 6);

        $this->autoSizeColumns($sheet, 6);
    }

    /**
     * Build Sheet 3: Transaksi Membership (verified membership transactions).
     *
     * @param  array{start: Carbon, end: Carbon, period: string, label: string, hasExplicitStartDate: bool}  $range
     * @param  Collection<int, Payment>  $membershipPayments
     */
    private function buildMembershipTransactionsSheet(
        Worksheet $sheet,
        array $range,
        Collection $membershipPayments,
        AdminDashboardReportService $reportService
    ): void {
        $headers = [
            'No',
            'Invoice ID',
            'Tanggal Verifikasi',
            'Nama Member',
            'Email Member',
            'Nama Paket',
            'Nominal Transaksi (IDR)',
            'Bank Pengirim',
            'Bank Tujuan',
            'Diverifikasi Oleh',
        ];
        $colCount = count($headers);

        $this->applyBanner($sheet, 'RINCIAN TRANSAKSI MEMBERSHIP TERVERIFIKASI', 'Periode: '.$range['label'], $colCount);
        $this->writeTableHeader($sheet, 4, $headers);
        $sheet->freezePane('A5');

        $row = 5;
        if ($membershipPayments->isEmpty()) {
            $this->writeEmptyRow($sheet, $row, $colCount, 'Tidak ada transaksi membership terverifikasi pada periode filter ini.');
        } else {
            $totalAmount = 0;
            foreach ($membershipPayments as $index => $payment) {
                $split = $reportService->resolvePaymentRevenueSplit($payment);
                $amount = (int) round($split['amount']);
                $totalAmount += $amount;

                $effectiveDate = ($payment->verified_at ?? $payment->created_at)?->format('d/m/Y H:i') ?? '-';
                $bankSender = $payment->bank_sender ?: ($payment->bank?->name ?? '-');
                $bankDestination = $payment->bank_destination ?: 'FitCore Gym';

                $this->writeRow($sheet, $row, [
                    $index + 1,
                    CsvExportHelper::sanitizeCell((string) ($payment->invoice_id ?: 'INV-'.$payment->id)),
                    $effectiveDate,
                    CsvExportHelper::sanitizeCell((string) ($payment->member?->name ?? 'Member FitCore')),
                    CsvExportHelper::sanitizeCell((string) ($payment->member?->email ?? '-')),
                    CsvExportHelper::sanitizeCell((string) ($payment->membershipPackage?->name ?? 'Paket Membership')),
                    $amount,
                    CsvExportHelper::sanitizeCell((string) $bankSender),
                    CsvExportHelper::sanitizeCell((string) $bankDestination),
                    CsvExportHelper::sanitizeCell((string) ($payment->verifier?->name ?? 'Admin')),
                ], idrColumns: [7], intColumns: [1]);
                $row++;
            }

            $this->writeRow($sheet, $row, [
                '',
                '',
                '',
                '',
                '',
                'TOTAL',
                $totalAmount,
                '',
                '',
                '',
            ], idrColumns: [7]);
            $this->applyDataBorders($sheet, 5, $row, $colCount);
            $this->applyTotalRowStyle($sheet, $row, $colCount);
        }

        $this->autoSizeColumns($sheet, $colCount);
    }

    /**
     * Build Sheet 4: Transaksi Paket PT (verified PT session package transactions, without deprecated payout_status).
     *
     * @param  array{start: Carbon, end: Carbon, period: string, label: string, hasExplicitStartDate: bool}  $range
     * @param  Collection<int, Payment>  $ptPayments
     */
    private function buildPtTransactionsSheet(
        Worksheet $sheet,
        array $range,
        Collection $ptPayments,
        AdminDashboardReportService $reportService
    ): void {
        $headers = [
            'No',
            'Invoice ID',
            'Tanggal Verifikasi',
            'Nama Member',
            'Email Member',
            'Nama Paket PT',
            'Personal Trainer',
            'Nominal Transaksi (IDR)',
            'Komisi PT 70% (IDR)',
            'Porsi Gym 30% (IDR)',
            'Bank Pengirim',
            'Bank Tujuan',
            'Diverifikasi Oleh',
        ];
        $colCount = count($headers);

        $this->applyBanner($sheet, 'RINCIAN TRANSAKSI PAKET PERSONAL TRAINER TERVERIFIKASI', 'Periode: '.$range['label'], $colCount);
        $this->writeTableHeader($sheet, 4, $headers);
        $sheet->freezePane('A5');

        $row = 5;
        if ($ptPayments->isEmpty()) {
            $this->writeEmptyRow($sheet, $row, $colCount, 'Tidak ada transaksi paket PT terverifikasi pada periode filter ini.');
        } else {
            $totalAmount = 0;
            $totalTrainerShare = 0;
            $totalGymShare = 0;

            foreach ($ptPayments as $index => $payment) {
                $split = $reportService->resolvePaymentRevenueSplit($payment);
                $amount = (int) round($split['amount']);
                $trainerShare = (int) round($split['trainer_share']);
                $gymShare = (int) round($split['gym_share']);

                $totalAmount += $amount;
                $totalTrainerShare += $trainerShare;
                $totalGymShare += $gymShare;

                $effectiveDate = ($payment->verified_at ?? $payment->created_at)?->format('d/m/Y H:i') ?? '-';
                $bankSender = $payment->bank_sender ?: ($payment->bank?->name ?? '-');
                $bankDestination = $payment->bank_destination ?: 'FitCore Gym';

                $this->writeRow($sheet, $row, [
                    $index + 1,
                    CsvExportHelper::sanitizeCell((string) ($payment->invoice_id ?: 'INV-'.$payment->id)),
                    $effectiveDate,
                    CsvExportHelper::sanitizeCell((string) ($payment->member?->name ?? 'Member FitCore')),
                    CsvExportHelper::sanitizeCell((string) ($payment->member?->email ?? '-')),
                    CsvExportHelper::sanitizeCell((string) ($payment->ptPackage?->name ?? 'Paket Sesi PT')),
                    CsvExportHelper::sanitizeCell((string) ($payment->trainer?->name ?? '-')),
                    $amount,
                    $trainerShare,
                    $gymShare,
                    CsvExportHelper::sanitizeCell((string) $bankSender),
                    CsvExportHelper::sanitizeCell((string) $bankDestination),
                    CsvExportHelper::sanitizeCell((string) ($payment->verifier?->name ?? 'Admin')),
                ], idrColumns: [8, 9, 10], intColumns: [1]);
                $row++;
            }

            $this->writeRow($sheet, $row, [
                '',
                '',
                '',
                '',
                '',
                '',
                'TOTAL',
                $totalAmount,
                $totalTrainerShare,
                $totalGymShare,
                '',
                '',
                '',
            ], idrColumns: [8, 9, 10]);
            $this->applyDataBorders($sheet, 5, $row, $colCount);
            $this->applyTotalRowStyle($sheet, $row, $colCount);
        }

        $this->autoSizeColumns($sheet, $colCount);
    }

    /**
     * Build Sheet 5: Menunggu Verifikasi (pending payments within the active date range).
     *
     * @param  array{start: Carbon, end: Carbon, period: string, label: string, hasExplicitStartDate: bool}  $range
     * @param  Collection<int, Payment>  $pendingPayments
     */
    private function buildPendingPaymentsSheet(
        Worksheet $sheet,
        array $range,
        Collection $pendingPayments,
        AdminDashboardReportService $reportService
    ): void {
        $headers = [
            'No',
            'Invoice ID',
            'Tanggal Upload / Transfer',
            'Nama Member',
            'Email Member',
            'Kategori Paket',
            'Nama Paket',
            'Personal Trainer',
            'Nominal (IDR)',
            'Bank Pengirim',
            'Bank Tujuan',
            'Status',
        ];
        $colCount = count($headers);

        $this->applyBanner($sheet, 'ANTREAN PEMBAYARAN MENUNGGU VERIFIKASI', 'Periode: '.$range['label'], $colCount);
        $this->writeTableHeader($sheet, 4, $headers);
        $sheet->freezePane('A5');

        $row = 5;
        if ($pendingPayments->isEmpty()) {
            $this->writeEmptyRow($sheet, $row, $colCount, 'Tidak ada pembayaran menunggu verifikasi pada periode filter ini.');
        } else {
            $totalPendingAmount = 0;

            foreach ($pendingPayments as $index => $payment) {
                $isPt = $reportService->isPtPayment($payment);
                $packageName = $isPt
                    ? ($payment->ptPackage?->name ?? 'Paket Sesi PT')
                    : ($payment->membershipPackage?->name ?? 'Paket Membership');
                $amount = (int) round((float) $payment->amount);
                $totalPendingAmount += $amount;

                $effectiveDate = ($payment->transfer_date ?? $payment->created_at)?->format('d/m/Y H:i') ?? '-';
                $bankSender = $payment->bank_sender ?: ($payment->bank?->name ?? '-');
                $bankDestination = $payment->bank_destination ?: 'FitCore Gym';

                $this->writeRow($sheet, $row, [
                    $index + 1,
                    CsvExportHelper::sanitizeCell((string) ($payment->invoice_id ?: 'INV-'.$payment->id)),
                    $effectiveDate,
                    CsvExportHelper::sanitizeCell((string) ($payment->member?->name ?? 'Member FitCore')),
                    CsvExportHelper::sanitizeCell((string) ($payment->member?->email ?? '-')),
                    $isPt ? 'Sesi PT' : 'Membership',
                    CsvExportHelper::sanitizeCell($packageName),
                    CsvExportHelper::sanitizeCell($isPt ? ($payment->trainer?->name ?? '-') : '-'),
                    $amount,
                    CsvExportHelper::sanitizeCell((string) $bankSender),
                    CsvExportHelper::sanitizeCell((string) $bankDestination),
                    'PENDING',
                ], idrColumns: [9], intColumns: [1]);
                $row++;
            }

            $this->writeRow($sheet, $row, [
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                'TOTAL',
                $totalPendingAmount,
                '',
                '',
                '',
            ], idrColumns: [9]);
            $this->applyDataBorders($sheet, 5, $row, $colCount);
            $this->applyTotalRowStyle($sheet, $row, $colCount);
        }

        $this->autoSizeColumns($sheet, $colCount);
    }

    /**
     * Build Sheet 6: Aktivitas Check-In (member check-in activity within the active date range).
     *
     * @param  array{start: Carbon, end: Carbon, period: string, label: string, hasExplicitStartDate: bool}  $range
     */
    private function buildCheckInsSheet(
        Worksheet $sheet,
        array $range,
        Collection $checkIns
    ): void {
        $headers = [
            'No',
            'Waktu Check-In',
            'Kode Member',
            'Nama Member',
            'Email Member',
            'Paket Membership',
            'Metode Check-In',
            'Petugas Scan',
        ];
        $colCount = count($headers);

        $this->applyBanner($sheet, 'AKTIVITAS CHECK-IN MEMBER FITCORE GYM', 'Periode: '.$range['label'], $colCount);
        $this->writeTableHeader($sheet, 4, $headers);
        $sheet->freezePane('A5');

        $row = 5;
        if ($checkIns->isEmpty()) {
            $this->writeEmptyRow($sheet, $row, $colCount, 'Tidak ada aktivitas check-in pada periode filter ini.');
        } else {
            foreach ($checkIns as $index => $checkIn) {
                $checkedInAt = ($checkIn->checked_in_at ?? $checkIn->created_at)?->format('d/m/Y H:i') ?? '-';
                $memberCode = $checkIn->member?->memberProfile?->member_code ?? ('#FC-'.($checkIn->member_id ?? '-'));
                $methodLabel = strtoupper((string) ($checkIn->method ?? 'manual')) === 'QR' ? 'QR Code' : 'Manual';

                $this->writeRow($sheet, $row, [
                    $index + 1,
                    $checkedInAt,
                    CsvExportHelper::sanitizeCell((string) $memberCode),
                    CsvExportHelper::sanitizeCell((string) ($checkIn->member?->name ?? 'Member FitCore')),
                    CsvExportHelper::sanitizeCell((string) ($checkIn->member?->email ?? '-')),
                    CsvExportHelper::sanitizeCell((string) ($checkIn->membership?->package?->name ?? '-')),
                    $methodLabel,
                    CsvExportHelper::sanitizeCell((string) ($checkIn->checkedBy?->name ?? '-')),
                ], intColumns: [1]);
                $row++;
            }

            $this->applyDataBorders($sheet, 5, $row - 1, $colCount);
        }

        $this->autoSizeColumns($sheet, $colCount);
    }

    /**
     * Render title banner and period subtitle rows across target columns.
     */
    private function applyBanner(Worksheet $sheet, string $title, string $subtitle, int $colCount): void
    {
        $lastCol = Coordinate::stringFromColumnIndex($colCount);

        $sheet->mergeCells("A1:{$lastCol}1");
        $sheet->setCellValueExplicit('A1', $title, DataType::TYPE_STRING);
        $sheet->getStyle("A1:{$lastCol}1")->applyFromArray([
            'font' => ['bold' => true, 'size' => 13, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '16151A']],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER, 'horizontal' => Alignment::HORIZONTAL_LEFT],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(28);

        $sheet->mergeCells("A2:{$lastCol}2");
        $sheet->setCellValueExplicit('A2', CsvExportHelper::sanitizeCell($subtitle), DataType::TYPE_STRING);
        $sheet->getStyle("A2:{$lastCol}2")->applyFromArray([
            'font' => ['bold' => true, 'size' => 10, 'color' => ['rgb' => 'FF5722']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FFF3ED']],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER, 'horizontal' => Alignment::HORIZONTAL_LEFT],
        ]);
        $sheet->getRowDimension(2)->setRowHeight(20);
    }

    /**
     * Render a bold section heading above a sub-table.
     */
    private function applySectionHeading(Worksheet $sheet, int $row, string $heading, int $colCount): void
    {
        $lastCol = Coordinate::stringFromColumnIndex($colCount);
        $sheet->mergeCells("A{$row}:{$lastCol}{$row}");
        $sheet->setCellValueExplicit("A{$row}", CsvExportHelper::sanitizeCell($heading), DataType::TYPE_STRING);
        $sheet->getStyle("A{$row}:{$lastCol}{$row}")->applyFromArray([
            'font' => ['bold' => true, 'size' => 10, 'color' => ['rgb' => '16151A']],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getRowDimension($row)->setRowHeight(20);
    }

    /**
     * Write styled Blaze Orange table header row.
     *
     * @param  array<int, string>  $headers
     */
    private function writeTableHeader(Worksheet $sheet, int $row, array $headers): void
    {
        foreach ($headers as $index => $header) {
            $col = Coordinate::stringFromColumnIndex($index + 1);
            $sheet->setCellValueExplicit("{$col}{$row}", $header, DataType::TYPE_STRING);
        }

        $lastCol = Coordinate::stringFromColumnIndex(count($headers));
        $sheet->getStyle("A{$row}:{$lastCol}{$row}")->applyFromArray([
            'font' => ['bold' => true, 'size' => 10, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FF5722']],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER, 'horizontal' => Alignment::HORIZONTAL_LEFT],
            'borders' => [
                'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'E5E7EB']],
            ],
        ]);
        $sheet->getRowDimension($row)->setRowHeight(22);
    }

    /**
     * Write a data row with explicit string typing for text cells and numeric formatting for numbers/IDR.
     *
     * @param  array<int, int|float|string>  $values
     * @param  array<int, int>  $idrColumns
     * @param  array<int, int>  $intColumns
     */
    private function writeRow(
        Worksheet $sheet,
        int $row,
        array $values,
        array $idrColumns = [],
        array $intColumns = []
    ): void {
        foreach ($values as $zeroIndex => $value) {
            $colIndex = $zeroIndex + 1;
            $coord = Coordinate::stringFromColumnIndex($colIndex).$row;

            if (in_array($colIndex, $idrColumns, true)) {
                $sheet->setCellValueExplicit($coord, (int) $value, DataType::TYPE_NUMERIC);
                $sheet->getStyle($coord)->getNumberFormat()->setFormatCode(self::IDR_FORMAT);
                $sheet->getStyle($coord)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            } elseif (in_array($colIndex, $intColumns, true)) {
                $sheet->setCellValueExplicit($coord, (int) $value, DataType::TYPE_NUMERIC);
                $sheet->getStyle($coord)->getNumberFormat()->setFormatCode(self::INT_FORMAT);
                $sheet->getStyle($coord)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            } else {
                $sheet->setCellValueExplicit($coord, (string) $value, DataType::TYPE_STRING);
            }
        }
    }

    /**
     * Write a merged empty-state message across table columns.
     */
    private function writeEmptyRow(Worksheet $sheet, int $row, int $colCount, string $message): void
    {
        $lastCol = Coordinate::stringFromColumnIndex($colCount);
        $sheet->mergeCells("A{$row}:{$lastCol}{$row}");
        $sheet->setCellValueExplicit("A{$row}", $message, DataType::TYPE_STRING);
        $sheet->getStyle("A{$row}:{$lastCol}{$row}")->applyFromArray([
            'font' => ['italic' => true, 'color' => ['rgb' => '565A66']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'borders' => [
                'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'E5E7EB']],
            ],
        ]);
        $sheet->getRowDimension($row)->setRowHeight(22);
    }

    /**
     * Apply subtle gray borders across a data range.
     */
    private function applyDataBorders(Worksheet $sheet, int $startRow, int $endRow, int $colCount): void
    {
        if ($endRow < $startRow) {
            return;
        }

        $lastCol = Coordinate::stringFromColumnIndex($colCount);
        $sheet->getStyle("A{$startRow}:{$lastCol}{$endRow}")->applyFromArray([
            'borders' => [
                'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'E5E7EB']],
            ],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
        ]);
    }

    /**
     * Highlight a totals row with bold text and soft gray background.
     */
    private function applyTotalRowStyle(Worksheet $sheet, int $row, int $colCount): void
    {
        $lastCol = Coordinate::stringFromColumnIndex($colCount);
        $sheet->getStyle("A{$row}:{$lastCol}{$row}")->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => '16151A']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F6F6F7']],
        ]);
    }

    /**
     * Auto-size columns for clean readability in Excel viewers.
     */
    private function autoSizeColumns(Worksheet $sheet, int $colCount): void
    {
        for ($i = 1; $i <= $colCount; $i++) {
            $col = Coordinate::stringFromColumnIndex($i);
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
    }
}
