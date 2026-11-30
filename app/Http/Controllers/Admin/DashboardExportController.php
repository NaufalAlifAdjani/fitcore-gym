<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AdminDashboardReportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DashboardExportController extends Controller
{
    /**
     * Export the Admin Dashboard performance summary and filtered verified transactions as CSV.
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

        $exportedAt = now();
        $exportedBy = $request->user()?->name ?? 'Administrator';
        $fileName = 'laporan-dashboard-fitcore-'.$startDate->format('Ymd').'-'.$endDate->format('Ymd').'.csv';

        return response()->streamDownload(function () use (
            $range,
            $startDate,
            $endDate,
            $summary,
            $verifiedPayments,
            $exportedAt,
            $exportedBy,
            $reportService
        ): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            // UTF-8 BOM agar Excel membuka karakter UTF-8 dengan benar
            fwrite($handle, "\xEF\xBB\xBF");

            // 1. Metadata Laporan
            fputcsv($handle, ['LAPORAN PERFORMA & PENDAPATAN DASHBOARD ADMIN FITCORE GYM']);
            fputcsv($handle, ['Periode Filter', $range['label'], $startDate->format('d/m/Y').' - '.$endDate->format('d/m/Y')]);
            fputcsv($handle, ['Waktu Export', $exportedAt->format('d/m/Y H:i:s').' WIB']);
            fputcsv($handle, ['Diekspor Oleh', $this->sanitizeCsvCell($exportedBy)]);
            fputcsv($handle, []);

            // 2. Ringkasan Metrik Utama
            fputcsv($handle, ['RINGKASAN METRIK UTAMA']);
            fputcsv($handle, ['Metrik', 'Nilai (Angka/IDR)', 'Format Keterangan']);
            fputcsv($handle, ['Total Member Aktif', (string) $summary['activeMembers'], $summary['activeMembers'].' Member']);
            fputcsv($handle, ['Total Trainer Aktif', (string) $summary['totalActiveTrainers'], $summary['totalActiveTrainers'].' Trainer']);
            fputcsv($handle, ['Total Check-in Periode', (string) $summary['totalCheckIns'], $summary['totalCheckIns'].' Presensi']);
            fputcsv($handle, ['Pendapatan Paket Membership (Terverifikasi)', (string) (int) round($summary['membershipRevenue']), $this->formatIdr($summary['membershipRevenue'])]);
            fputcsv($handle, ['Pendapatan Paket Sesi PT Bruto (Terverifikasi)', (string) (int) round($summary['ptRevenue']), $this->formatIdr($summary['ptRevenue'])]);
            fputcsv($handle, ['Total Pendapatan Bruto Terverifikasi', (string) (int) round($summary['totalRevenue']), $this->formatIdr($summary['totalRevenue'])]);
            fputcsv($handle, ['Total Komisi Personal Trainer (70%)', (string) (int) round($summary['totalTrainerCommission']), $this->formatIdr($summary['totalTrainerCommission'])]);
            fputcsv($handle, ['Total Porsi Gym dari Sesi PT (30%)', (string) (int) round($summary['totalPtGymRevenue']), $this->formatIdr($summary['totalPtGymRevenue'])]);
            fputcsv($handle, ['Estimasi Pendapatan Bersih Gym', (string) (int) round($summary['netGymRevenue']), $this->formatIdr($summary['netGymRevenue'])]);
            fputcsv($handle, ['Antrean Pembayaran Menunggu Verifikasi', (string) $summary['pendingVerificationsCount'], $summary['pendingVerificationsCount'].' Transaksi Pending']);
            fputcsv($handle, []);

            // 3. Rincian Transaksi Terverifikasi pada Periode Filter
            fputcsv($handle, ['RINCIAN TRANSAKSI TERVERIFIKASI']);
            fputcsv($handle, [
                'No',
                'Invoice ID',
                'Tanggal Verifikasi',
                'Nama Member',
                'Email Member',
                'Kategori Paket',
                'Nama Paket',
                'Personal Trainer',
                'Nominal Transaksi (IDR)',
                'Komisi PT (IDR)',
                'Porsi Gym (IDR)',
                'Status Pencairan Komisi',
                'Bank Pengirim',
                'Bank Tujuan',
                'Diverifikasi Oleh',
            ]);

            if ($verifiedPayments->isEmpty()) {
                fputcsv($handle, ['Tidak ada transaksi terverifikasi pada periode filter ini.']);
            } else {
                foreach ($verifiedPayments as $index => $payment) {
                    $isPt = $reportService->isPtPayment($payment);
                    $amount = (float) $payment->amount;
                    $trainerShare = 0.0;
                    $gymShare = $amount;
                    $payoutStatusLabel = '-';

                    if ($isPt) {
                        $trainerShare = (float) $payment->trainer_revenue > 0
                            ? (float) $payment->trainer_revenue
                            : round($amount * 0.70, 2);
                        $gymShare = (float) $payment->gym_revenue > 0
                            ? (float) $payment->gym_revenue
                            : round($amount - $trainerShare, 2);
                        $payoutStatusLabel = $payment->payout_status === 'paid'
                            ? 'Sudah Dicairkan'
                            : 'Menunggu Pencairan';
                    }

                    $packageName = $isPt
                        ? ($payment->ptPackage?->name ?? 'Paket Sesi PT')
                        : ($payment->membershipPackage?->name ?? 'Paket Membership');

                    $effectiveDate = ($payment->verified_at ?? $payment->created_at)?->format('d/m/Y H:i') ?? '-';
                    $bankSender = $payment->bank_sender ?: ($payment->bank?->name ?? '-');
                    $bankDestination = $payment->bank_destination ?: 'FitCore Gym';

                    fputcsv($handle, [
                        (string) ($index + 1),
                        $this->sanitizeCsvCell((string) ($payment->invoice_id ?: 'INV-'.$payment->id)),
                        $effectiveDate,
                        $this->sanitizeCsvCell((string) ($payment->member?->name ?? 'Member FitCore')),
                        $this->sanitizeCsvCell((string) ($payment->member?->email ?? '-')),
                        $isPt ? 'Sesi PT' : 'Membership',
                        $this->sanitizeCsvCell($packageName),
                        $this->sanitizeCsvCell($isPt ? ($payment->trainer?->name ?? '-') : '-'),
                        (string) (int) round($amount),
                        (string) (int) round($trainerShare),
                        (string) (int) round($gymShare),
                        $payoutStatusLabel,
                        $this->sanitizeCsvCell((string) $bankSender),
                        $this->sanitizeCsvCell((string) $bankDestination),
                        $this->sanitizeCsvCell((string) ($payment->verifier?->name ?? 'Admin')),
                    ]);
                }
            }

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Format numeric value to Rupiah display string.
     */
    private function formatIdr(float $amount): string
    {
        return 'Rp '.number_format($amount, 0, ',', '.');
    }

    /**
     * Neutralize spreadsheet formula prefixes on user-supplied text cells.
     */
    private function sanitizeCsvCell(string $value): string
    {
        if ($value !== '' && in_array($value[0], ['=', '+', '@'], true)) {
            return "'".$value;
        }

        if (strlen($value) > 1 && $value[0] === '-') {
            return "'".$value;
        }

        return $value;
    }
}

