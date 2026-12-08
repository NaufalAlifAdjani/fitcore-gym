<?php

namespace App\Services;

use App\Models\CheckIn;
use App\Models\Membership;
use App\Models\Payment;
use App\Models\User;
use App\Models\WalkInVisit;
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
     *     walkInRevenue: float,
     *     walkInCount: int,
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
        ?Collection $verifiedPayments = null,
        ?Collection $walkInVisits = null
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
            if ($this->isPtPayment($payment)) {
                $amount = (float) $payment->amount;
                $trainerShare = (float) $payment->trainer_revenue > 0
                    ? (float) $payment->trainer_revenue
                    : round($amount * 0.70, 2);
                $gymShare = (float) $payment->gym_revenue > 0
                    ? (float) $payment->gym_revenue
                    : round($amount - $trainerShare, 2);

                $ptRevenue += $amount;
                $totalTrainerCommission += $trainerShare;
                $totalPtGymRevenue += $gymShare;
            } else {
                $membershipRevenue += (float) $payment->amount;
            }
        }

        $walkIns = $walkInVisits ?? $this->getWalkInVisits($startDate, $endDate);
        $walkInRevenue = (float) $walkIns->sum('amount');
        $walkInCount = $walkIns->count();

        $totalRevenue = $membershipRevenue + $ptRevenue + $walkInRevenue;
        $netGymRevenue = $membershipRevenue + $totalPtGymRevenue + $walkInRevenue;

        $memberCheckIns = CheckIn::query()
            ->where(function (Builder $query): void {
                $query->whereNull('visitor_type')
                    ->orWhere('visitor_type', '!=', 'trainer');
            })
            ->where(function (Builder $query) use ($startDate, $endDate): void {
                $query->whereBetween('checked_in_at', [$startDate, $endDate])
                    ->orWhere(function (Builder $q) use ($startDate, $endDate): void {
                        $q->whereNull('checked_in_at')
                            ->whereBetween('created_at', [$startDate, $endDate]);
                    });
            })
            ->count();

        $totalCheckIns = $memberCheckIns + $walkInCount;

        $pendingVerificationsCount = Payment::query()
            ->where('status', 'pending')
            ->count();

        return [
            'activeMembers' => $activeMembers,
            'totalActiveTrainers' => $totalActiveTrainers,
            'membershipRevenue' => $membershipRevenue,
            'ptRevenue' => $ptRevenue,
            'walkInRevenue' => $walkInRevenue,
            'walkInCount' => $walkInCount,
            'totalRevenue' => $totalRevenue,
            'totalTrainerCommission' => $totalTrainerCommission,
            'totalPtGymRevenue' => $totalPtGymRevenue,
            'netGymRevenue' => $netGymRevenue,
            'totalCheckIns' => $totalCheckIns,
            'pendingVerificationsCount' => $pendingVerificationsCount,
        ];
    }

    /**
     * Retrieve walk-in visits within the specified date range.
     *
     * @return Collection<int, WalkInVisit>
     */
    public function getWalkInVisits(Carbon $startDate, Carbon $endDate): Collection
    {
        return WalkInVisit::query()
            ->with('recordedBy:id,name')
            ->whereBetween('checked_in_at', [$startDate, $endDate])
            ->latest('checked_in_at')
            ->get();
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
     * Build revenue chart labels, series data, and contextual title for the given date range.
     *
     * @return array{labels: array<int, string>, data: array<int, float>, title: string}
     */
    public function buildChartSeries(Carbon $startDate, Carbon $endDate, string $period, string $rangeLabel, ?Collection $verifiedPayments = null): array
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
        } else {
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
            } elseif ($diffDays <= 366) {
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
            } else {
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
            }
        }

        if ($period === '7_days') {
            $chartTitle = 'Pendapatan 7 Hari Terakhir';
        } elseif ($period === '30_days') {
            $chartTitle = 'Pendapatan 30 Hari Terakhir';
        } elseif ($period === 'this_year') {
            $chartTitle = 'Pendapatan Tahun Ini';
        } elseif ($period === 'today') {
            $chartTitle = 'Pendapatan Hari Ini ('.$startDate->translatedFormat('d M Y').')';
        } elseif ($period === 'this_month') {
            $chartTitle = 'Pendapatan Bulan Ini ('.$startDate->translatedFormat('F Y').')';
        } else {
            $chartTitle = 'Pendapatan Periode '.$rangeLabel;
        }

        $chartStartDate = $intervals[0]['start'];
        $chartEndDate = end($intervals)['end'];

        $payments = ($verifiedPayments !== null && $chartStartDate->equalTo($startDate) && $chartEndDate->equalTo($endDate))
            ? $verifiedPayments
            : $this->getVerifiedPayments($chartStartDate, $chartEndDate);

        $walkIns = $this->getWalkInVisits($chartStartDate, $chartEndDate);

        $chartLabels = [];
        $chartData = [];

        foreach ($intervals as $interval) {
            $chartLabels[] = $interval['label'];
            $paymentSum = (float) $payments->filter(function (Payment $payment) use ($interval): bool {
                $effectiveDate = $payment->verified_at
                    ? Carbon::parse($payment->verified_at)
                    : ($payment->created_at ? Carbon::parse($payment->created_at) : null);

                return $effectiveDate && $effectiveDate->between($interval['start'], $interval['end']);
            })->sum('amount');

            $walkInSum = (float) $walkIns->filter(function (WalkInVisit $visit) use ($interval): bool {
                return $visit->checked_in_at && $visit->checked_in_at->between($interval['start'], $interval['end']);
            })->sum('amount');

            $chartData[] = $paymentSum + $walkInSum;
        }

        return [
            'labels' => $chartLabels,
            'data' => $chartData,
            'title' => $chartTitle,
        ];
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
