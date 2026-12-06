<?php

namespace App\Services;

use App\Models\CheckIn;
use App\Models\Membership;
use App\Models\Payment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;

class AdminDashboardReportService
{
    /**
     * Resolve the active date filter range, period identifier, and display label from request parameters.
     *
     * @return array{start: Carbon, end: Carbon, period: string, label: string, hasExplicitStartDate: bool}
     */
    public function resolveDateRange(Request $request): array
    {
        $now = now();
        $rangeInput = $request->query('range');
        $periodInput = $request->query('period');
        $period = (string) ($periodInput ?: $rangeInput ?: '');
        $startDateInput = $request->query('start_date');
        $endDateInput = $request->query('end_date');
        $hasExplicitStartDate = $request->filled('start_date');

        if ($startDateInput && $endDateInput) {
            try {
                $filterStartDate = Carbon::parse((string) $startDateInput)->startOfDay();
                $filterEndDate = Carbon::parse((string) $endDateInput)->endOfDay();

                if ($filterStartDate->greaterThan($filterEndDate)) {
                    [$filterStartDate, $filterEndDate] = [
                        $filterEndDate->copy()->startOfDay(),
                        $filterStartDate->copy()->endOfDay(),
                    ];
                }

                $filterPeriod = $period ?: 'custom';
            } catch (\Throwable) {
                $filterStartDate = $now->copy()->startOfMonth();
                $filterEndDate = $now->copy()->endOfMonth();
                $filterPeriod = 'this_month';
            }
        } elseif ($period !== '') {
            switch ($period) {
                case 'today':
                    $filterStartDate = $now->copy()->startOfDay();
                    $filterEndDate = $now->copy()->endOfDay();
                    $filterPeriod = 'today';
                    break;
                case '7_days':
                    $filterStartDate = $now->copy()->subDays(6)->startOfDay();
                    $filterEndDate = $now->copy()->endOfDay();
                    $filterPeriod = '7_days';
                    break;
                case '30_days':
                    $filterStartDate = $now->copy()->subDays(29)->startOfDay();
                    $filterEndDate = $now->copy()->endOfDay();
                    $filterPeriod = '30_days';
                    break;
                case 'this_year':
                    $filterStartDate = $now->copy()->startOfYear();
                    $filterEndDate = $now->copy()->endOfYear();
                    $filterPeriod = 'this_year';
                    break;
                case 'this_month':
                    $filterStartDate = $now->copy()->startOfMonth();
                    $filterEndDate = $now->copy()->endOfMonth();
                    $filterPeriod = 'this_month';
                    break;
                default:
                    if ($rangeInput) {
                        $filterStartDate = $now->copy()->subDays(6)->startOfDay();
                        $filterEndDate = $now->copy()->endOfDay();
                        $filterPeriod = '7_days';
                    } else {
                        $filterStartDate = $now->copy()->startOfMonth();
                        $filterEndDate = $now->copy()->endOfMonth();
                        $filterPeriod = 'this_month';
                    }
                    break;
            }
        } else {
            $filterStartDate = $now->copy()->startOfMonth();
            $filterEndDate = $now->copy()->endOfMonth();
            $filterPeriod = 'this_month';
        }

        $filterRangeLabel = $this->formatRangeLabel($filterStartDate, $filterEndDate);

        return [
            'start' => $filterStartDate,
            'end' => $filterEndDate,
            'period' => $filterPeriod,
            'label' => $filterRangeLabel,
            'hasExplicitStartDate' => $hasExplicitStartDate,
        ];
    }

    /**
     * Compute summary operational and financial metrics for the given period.
     *
     * @return array{
     *     activeMembers: int,
     *     totalActiveTrainers: int,
     *     membershipRevenue: float,
     *     ptRevenue: float,
     *     totalRevenue: float,
     *     totalTrainerCommission: float,
     *     totalPtGymRevenue: float,
     *     netGymRevenue: float,
     *     totalCheckIns: int,
     *     pendingVerificationsCount: int
     * }
     */
    public function getSummaryMetrics(
        Carbon $startDate,
        Carbon $endDate,
        string $period,
        bool $hasExplicitStartDate = false,
        ?Collection $verifiedPayments = null
    ): array {
        $activeMembers = Membership::query()
            ->where('status', 'active')
            ->when($hasExplicitStartDate || ($period !== '' && $period !== 'this_month'), function (Builder $q) use ($startDate, $endDate): void {
                $q->where(function (Builder $sub) use ($startDate, $endDate): void {
                    $sub->whereDate('start_date', '<=', $endDate->toDateString())
                        ->whereDate('end_date', '>=', $startDate->toDateString());
                });
            })
            ->count();

        $totalActiveTrainers = User::query()
            ->where('role', 'trainer')
            ->where('status', 'active')
            ->count();

        $payments = $verifiedPayments ?? $this->getVerifiedPayments($startDate, $endDate);

        $membershipRevenue = 0.0;
        $ptRevenue = 0.0;
        $totalTrainerCommission = 0.0;
        $totalPtGymRevenue = 0.0;

        foreach ($payments as $payment) {
            $split = $this->resolvePaymentRevenueSplit($payment);
            if ($split['is_pt']) {
                $ptRevenue += $split['amount'];
                $totalTrainerCommission += $split['trainer_share'];
                $totalPtGymRevenue += $split['gym_share'];
            } else {
                $membershipRevenue += $split['amount'];
            }
        }

        $totalRevenue = $membershipRevenue + $ptRevenue;
        $netGymRevenue = $membershipRevenue + $totalPtGymRevenue;

        $totalCheckIns = CheckIn::query()
            ->where(function (Builder $query) use ($startDate, $endDate): void {
                $query->whereBetween('checked_in_at', [$startDate, $endDate])
                    ->orWhere(function (Builder $q) use ($startDate, $endDate): void {
                        $q->whereNull('checked_in_at')
                            ->whereBetween('created_at', [$startDate, $endDate]);
                    });
            })
            ->count();

        $pendingVerificationsCount = Payment::query()
            ->where('status', 'pending')
            ->count();

        return [
            'activeMembers' => $activeMembers,
            'totalActiveTrainers' => $totalActiveTrainers,
            'membershipRevenue' => $membershipRevenue,
            'ptRevenue' => $ptRevenue,
            'totalRevenue' => $totalRevenue,
            'totalTrainerCommission' => $totalTrainerCommission,
            'totalPtGymRevenue' => $totalPtGymRevenue,
            'netGymRevenue' => $netGymRevenue,
            'totalCheckIns' => $totalCheckIns,
            'pendingVerificationsCount' => $pendingVerificationsCount,
        ];
    }

    /**
     * Retrieve verified payments within the specified date range with eager-loaded relations.
     *
     * @return Collection<int, Payment>
     */
    public function getVerifiedPayments(Carbon $startDate, Carbon $endDate): Collection
    {
        return Payment::query()
            ->with(['member', 'trainer', 'membershipPackage', 'ptPackage', 'bank', 'verifier'])
            ->where('status', 'verified')
            ->where(function (Builder $query) use ($startDate, $endDate): void {
                $query->whereBetween('verified_at', [$startDate, $endDate])
                    ->orWhere(function (Builder $q) use ($startDate, $endDate): void {
                        $q->whereNull('verified_at')
                            ->whereBetween('created_at', [$startDate, $endDate]);
                    });
            })
            ->orderByRaw('COALESCE(verified_at, created_at) DESC')
            ->latest('id')
            ->get();
    }

    /**
     * Retrieve pending payments within the specified date range with eager-loaded relations.
     *
     * @return Collection<int, Payment>
     */
    public function getPendingPayments(Carbon $startDate, Carbon $endDate): Collection
    {
        return Payment::query()
            ->with(['member', 'trainer', 'membershipPackage', 'ptPackage', 'bank'])
            ->where('status', 'pending')
            ->where(function (Builder $query) use ($startDate, $endDate): void {
                $query->whereBetween('transfer_date', [$startDate, $endDate])
                    ->orWhere(function (Builder $q) use ($startDate, $endDate): void {
                        $q->whereNull('transfer_date')
                            ->whereBetween('created_at', [$startDate, $endDate]);
                    });
            })
            ->orderByRaw('COALESCE(transfer_date, created_at) DESC')
            ->latest('id')
            ->get();
    }

    /**
     * Retrieve check-in activities within the specified date range with eager-loaded relations.
     *
     * @return Collection<int, CheckIn>
     */
    public function getCheckIns(Carbon $startDate, Carbon $endDate): Collection
    {
        return CheckIn::query()
            ->with(['member.memberProfile', 'membership.package', 'checkedBy'])
            ->where(function (Builder $query) use ($startDate, $endDate): void {
                $query->whereBetween('checked_in_at', [$startDate, $endDate])
                    ->orWhere(function (Builder $q) use ($startDate, $endDate): void {
                        $q->whereNull('checked_in_at')
                            ->whereBetween('created_at', [$startDate, $endDate]);
                    });
            })
            ->orderByRaw('COALESCE(checked_in_at, created_at) DESC')
            ->latest('id')
            ->get();
    }

    /**
     * Aggregate verified payments per package category and package name.
     *
     * @return array<int, array{category: string, package_name: string, transactions_count: int, gross_revenue: float, trainer_share: float, gym_share: float}>
     */
    public function getPackageRevenueBreakdown(Collection $verifiedPayments): array
    {
        $grouped = [];

        foreach ($verifiedPayments as $payment) {
            $isPt = $this->isPtPayment($payment);
            $category = $isPt ? 'Paket Sesi PT' : 'Paket Membership';
            $packageName = $isPt
                ? ($payment->ptPackage?->name ?? 'Paket Sesi PT')
                : ($payment->membershipPackage?->name ?? 'Paket Membership');

            $key = $category.'|'.$packageName;
            if (! isset($grouped[$key])) {
                $grouped[$key] = [
                    'category' => $category,
                    'package_name' => $packageName,
                    'transactions_count' => 0,
                    'gross_revenue' => 0.0,
                    'trainer_share' => 0.0,
                    'gym_share' => 0.0,
                ];
            }

            $split = $this->resolvePaymentRevenueSplit($payment);
            $grouped[$key]['transactions_count']++;
            $grouped[$key]['gross_revenue'] += $split['amount'];
            $grouped[$key]['trainer_share'] += $split['trainer_share'];
            $grouped[$key]['gym_share'] += $split['gym_share'];
        }

        usort($grouped, static fn (array $a, array $b): int => $b['gross_revenue'] <=> $a['gross_revenue']);

        return array_values($grouped);
    }

    /**
     * Build revenue trend rows (label, transactions count, and revenue totals) matching the active date range.
     *
     * @return array{title: string, rows: array<int, array{label: string, transactions_count: int, gross_revenue: float, trainer_share: float, gym_share: float}>}
     */
    public function getRevenueTrendRows(
        Carbon $startDate,
        Carbon $endDate,
        string $period,
        string $rangeLabel,
        ?Collection $verifiedPayments = null
    ): array {
        $intervals = $this->buildDateIntervals($startDate, $endDate);
        $chartTitle = $this->resolveChartTitle($startDate, $period, $rangeLabel);
        $payments = $this->resolvePaymentsForIntervals($intervals, $startDate, $endDate, $verifiedPayments);

        $rows = [];
        foreach ($intervals as $interval) {
            $matched = $payments->filter(function (Payment $payment) use ($interval): bool {
                $effectiveDate = $payment->verified_at
                    ? Carbon::parse($payment->verified_at)
                    : ($payment->created_at ? Carbon::parse($payment->created_at) : null);

                return $effectiveDate && $effectiveDate->between($interval['start'], $interval['end']);
            });

            $gross = 0.0;
            $trainerShare = 0.0;
            $gymShare = 0.0;
            foreach ($matched as $payment) {
                $split = $this->resolvePaymentRevenueSplit($payment);
                $gross += $split['amount'];
                $trainerShare += $split['trainer_share'];
                $gymShare += $split['gym_share'];
            }

            $rows[] = [
                'label' => $interval['label'],
                'transactions_count' => $matched->count(),
                'gross_revenue' => $gross,
                'trainer_share' => $trainerShare,
                'gym_share' => $gymShare,
            ];
        }

        return [
            'title' => $chartTitle,
            'rows' => $rows,
        ];
    }

    /**
     * Resolve revenue split (gross amount, trainer commission 70%, gym share) for a single verified payment.
     *
     * @return array{is_pt: bool, amount: float, trainer_share: float, gym_share: float}
     */
    public function resolvePaymentRevenueSplit(Payment $payment): array
    {
        $isPt = $this->isPtPayment($payment);
        $amount = (float) $payment->amount;

        if (! $isPt) {
            return [
                'is_pt' => false,
                'amount' => $amount,
                'trainer_share' => 0.0,
                'gym_share' => $amount,
            ];
        }

        $trainerShare = (float) $payment->trainer_revenue > 0
            ? (float) $payment->trainer_revenue
            : round($amount * 0.70, 2);
        $gymShare = (float) $payment->gym_revenue > 0
            ? (float) $payment->gym_revenue
            : round($amount - $trainerShare, 2);

        return [
            'is_pt' => true,
            'amount' => $amount,
            'trainer_share' => $trainerShare,
            'gym_share' => $gymShare,
        ];
    }

    /**
     * Build revenue chart labels, series data, and contextual title for the given date range.
     *
     * @return array{labels: array<int, string>, data: array<int, float>, title: string}
     */
    public function buildChartSeries(Carbon $startDate, Carbon $endDate, string $period, string $rangeLabel, ?Collection $verifiedPayments = null): array
    {
        $trend = $this->getRevenueTrendRows($startDate, $endDate, $period, $rangeLabel, $verifiedPayments);

        return [
            'labels' => array_column($trend['rows'], 'label'),
            'data' => array_column($trend['rows'], 'gross_revenue'),
            'title' => $trend['title'],
        ];
    }

    /**
     * Build ordered time intervals covering the active date range.
     *
     * @return array<int, array{label: string, start: Carbon, end: Carbon}>
     */
    private function buildDateIntervals(Carbon $startDate, Carbon $endDate): array
    {
        $intervals = [];

        if ($startDate->isSameDay($endDate)) {
            for ($h = 0; $h < 24; $h += 2) {
                $intervals[] = [
                    'label' => sprintf('%02d:00', $h),
                    'start' => $startDate->copy()->setTime($h, 0, 0),
                    'end' => $startDate->copy()->setTime($h + 1, 59, 59),
                ];
            }

            return $intervals;
        }

        $diffDays = $startDate->copy()->startOfDay()->diffInDays($endDate->copy()->startOfDay()) + 1;

        if ($diffDays <= 31) {
            $cursor = $startDate->copy()->startOfDay();
            $endCursor = $endDate->copy()->startOfDay();
            while ($cursor->lte($endCursor)) {
                $intervals[] = [
                    'label' => $cursor->format('d M'),
                    'start' => $cursor->copy()->startOfDay(),
                    'end' => $cursor->copy()->endOfDay(),
                ];
                $cursor->addDay();
            }

            return $intervals;
        }

        if ($diffDays <= 366) {
            $cursor = $startDate->copy()->startOfMonth();
            $endCursor = $endDate->copy()->startOfMonth();
            while ($cursor->lte($endCursor)) {
                $intervals[] = [
                    'label' => $cursor->translatedFormat('M') ?: $cursor->format('M'),
                    'start' => $cursor->copy()->startOfMonth(),
                    'end' => $cursor->copy()->endOfMonth(),
                ];
                $cursor->addMonth();
            }

            return $intervals;
        }

        $cursor = $startDate->copy()->startOfYear();
        $endCursor = $endDate->copy()->startOfYear();
        while ($cursor->lte($endCursor)) {
            $intervals[] = [
                'label' => (string) $cursor->year,
                'start' => $cursor->copy()->startOfYear(),
                'end' => $cursor->copy()->endOfYear(),
            ];
            $cursor->addYear();
        }

        return $intervals;
    }

    /**
     * Resolve chart heading matching the selected period filter.
     */
    private function resolveChartTitle(Carbon $startDate, string $period, string $rangeLabel): string
    {
        if ($period === '7_days') {
            return 'Pendapatan 7 Hari Terakhir';
        }
        if ($period === '30_days') {
            return 'Pendapatan 30 Hari Terakhir';
        }
        if ($period === 'this_year') {
            return 'Pendapatan Tahun Ini';
        }
        if ($period === 'today') {
            return 'Pendapatan Hari Ini ('.$startDate->translatedFormat('d M Y').')';
        }
        if ($period === 'this_month') {
            return 'Pendapatan Bulan Ini ('.$startDate->translatedFormat('F Y').')';
        }

        return 'Pendapatan Periode '.$rangeLabel;
    }

    /**
     * Fetch verified payments covering full interval bounds, reusing already loaded payments when bounds match.
     *
     * @param  array<int, array{label: string, start: Carbon, end: Carbon}>  $intervals
     * @return Collection<int, Payment>
     */
    private function resolvePaymentsForIntervals(array $intervals, Carbon $startDate, Carbon $endDate, ?Collection $verifiedPayments): Collection
    {
        $chartStartDate = $intervals[0]['start'];
        $chartEndDate = end($intervals)['end'];

        if ($verifiedPayments !== null && $chartStartDate->equalTo($startDate) && $chartEndDate->equalTo($endDate)) {
            return $verifiedPayments;
        }

        return $this->getVerifiedPayments($chartStartDate, $chartEndDate);
    }

    /**
     * Determine whether a payment belongs to a Personal Trainer session package.
     */
    public function isPtPayment(Payment $payment): bool
    {
        return $payment->package_type === 'pt_session'
            || $payment->payment_type === 'pt_package'
            || $payment->pt_package_id !== null;
    }

    /**
     * Format currency to compact Rupiah string or standard IDR representation.
     */
    public function formatCompactRupiah(float $amount): string
    {
        if ($amount >= 1_000_000_000) {
            return 'Rp '.number_format($amount / 1_000_000_000, 1, ',', '.').'M';
        }

        if ($amount >= 1_000_000) {
            return 'Rp '.number_format($amount / 1_000_000, 1, ',', '.').' Jt';
        }

        return 'Rp '.number_format($amount, 0, ',', '.');
    }

    /**
     * Format date range label in Indonesian locale style.
     */
    private function formatRangeLabel(Carbon $startDate, Carbon $endDate): string
    {
        if ($startDate->isSameDay($endDate)) {
            return 'Hari Ini ('.$startDate->translatedFormat('d M Y').')';
        }

        if ($startDate->isSameMonth($endDate) && $startDate->year === $endDate->year) {
            return $startDate->translatedFormat('d').' - '.$endDate->translatedFormat('d M Y');
        }

        return $startDate->translatedFormat('d M Y').' - '.$endDate->translatedFormat('d M Y');
    }
}

