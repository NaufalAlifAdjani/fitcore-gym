<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Services\AdminDashboardReportService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    /**
     * Display the main Admin Dashboard with dynamic metrics, revenue chart, and recent activities.
     */
    public function index(Request $request, AdminDashboardReportService $reportService): View
    {
        $range = $reportService->resolveDateRange($request);
        $filterStartDate = $range['start'];
        $filterEndDate = $range['end'];
        $filterPeriod = $range['period'];
        $filterRangeLabel = $range['label'];

        $verifiedPayments = $reportService->getVerifiedPayments($filterStartDate, $filterEndDate);
        $summary = $reportService->getSummaryMetrics(
            $filterStartDate,
            $filterEndDate,
            $filterPeriod,
            $range['hasExplicitStartDate'],
            $verifiedPayments
        );

        $chart = $reportService->buildChartSeries(
            $filterStartDate,
            $filterEndDate,
            $filterPeriod,
            $filterRangeLabel,
            $verifiedPayments
        );

        $activeMembers = $summary['activeMembers'];
        $totalActiveMembers = number_format($activeMembers, 0, ',', '.');

        $membershipRevenue = $summary['membershipRevenue'];
        $formattedMembershipRevenue = $reportService->formatCompactRupiah($membershipRevenue);

        $ptRevenue = $summary['ptRevenue'];
        $formattedPtRevenue = $reportService->formatCompactRupiah($ptRevenue);

        $walkInRevenue = $summary['walkInRevenue'];
        $formattedWalkInRevenue = $reportService->formatCompactRupiah($walkInRevenue);
        $walkInCount = $summary['walkInCount'];

        $totalRevenue = $summary['totalRevenue'];
        $formattedRevenue = $reportService->formatCompactRupiah($totalRevenue);

        $totalCheckIns = $summary['totalCheckIns'];
        $formattedTotalCheckIns = number_format($totalCheckIns, 0, ',', '.');
        $todayCheckIns = $totalCheckIns;
        $formattedTodayCheckIns = $formattedTotalCheckIns;

        // Antrean pembayaran menunggu verifikasi (paginate 5)
        $pendingPayments = Payment::query()
            ->with(['member', 'membershipPackage', 'ptPackage', 'bank'])
            ->where('status', 'pending')
            ->latest()
            ->paginate(5);

        $recentActivities = $pendingPayments;
        $pendingVerificationsCount = $summary['pendingVerificationsCount'];
        $pendingPaymentsCount = $pendingVerificationsCount;

        $dateRangeText = now()->startOfMonth()->format('j F').' - '.now()->endOfMonth()->format('j F Y');

        return view('admin.dashboard.admin_dashboard', [
            'activeMembers' => $activeMembers,
            'totalActiveMembers' => $totalActiveMembers,
            'membershipRevenue' => $membershipRevenue,
            'formattedMembershipRevenue' => $formattedMembershipRevenue,
            'ptRevenue' => $ptRevenue,
            'formattedPtRevenue' => $formattedPtRevenue,
            'walkInRevenue' => $walkInRevenue,
            'formattedWalkInRevenue' => $formattedWalkInRevenue,
            'walkInCount' => $walkInCount,
            'totalRevenue' => $totalRevenue,
            'formattedRevenue' => $formattedRevenue,
            'totalCheckIns' => $totalCheckIns,
            'formattedTotalCheckIns' => $formattedTotalCheckIns,
            'todayCheckIns' => $todayCheckIns,
            'formattedTodayCheckIns' => $formattedTodayCheckIns,
            'filterStartDate' => $filterStartDate->format('Y-m-d'),
            'filterEndDate' => $filterEndDate->format('Y-m-d'),
            'filterPeriod' => $filterPeriod,
            'filterRangeLabel' => $filterRangeLabel,
            'chartLabels' => $chart['labels'],
            'chartData' => $chart['data'],
            'chartTitle' => $chart['title'],
            'currentRange' => $filterPeriod,
            'pendingPayments' => $pendingPayments,
            'recentActivities' => $recentActivities,
            'pendingVerificationsCount' => $pendingVerificationsCount,
            'pendingPaymentsCount' => $pendingPaymentsCount,
            'dateRangeText' => $dateRangeText,
        ]);
    }
}
