<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\CheckIn;
use App\Models\User;
use App\Models\VerificationLog;
use App\Models\WalkInVisit;
use App\Support\CsvExportHelper;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminActivityLogController extends Controller
{
    /**
     * Display daily admin duty summary and unified activity log timeline (Owner-only).
     */
    public function index(Request $request): View
    {
        $selectedDate = $this->resolveSelectedDate($request);

        $staffUsers = User::query()
            ->whereIn('role', ['owner', 'admin'])
            ->orderByRaw("CASE WHEN role = 'admin' THEN 0 ELSE 1 END")
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'role', 'status']);

        // ── Daily Duty & Cashier Handover Summary per Staff for $selectedDate ──
        $dayLogs = AdminActivityLog::query()
            ->whereDate('activity_date', $selectedDate)
            ->orderBy('logged_at')
            ->get();

        $dayCheckIns = CheckIn::query()
            ->whereDate('check_in_date', $selectedDate)
            ->get(['checked_by', 'visitor_type']);

        $dayWalkIns = WalkInVisit::query()
            ->whereDate('visit_date', $selectedDate)
            ->get(['recorded_by', 'amount', 'payment_method']);

        $dayVerifications = VerificationLog::query()
            ->whereDate('created_at', $selectedDate)
            ->get(['admin_id', 'action']);

        $dailySummaries = $staffUsers->map(function (User $staff) use ($dayLogs, $dayCheckIns, $dayWalkIns, $dayVerifications): array {
            $staffLogs = $dayLogs->where('user_id', $staff->id);
            $firstLogin = $staffLogs->where('action', 'login')->first()?->logged_at;
            $lastLogout = $staffLogs->where('action', 'logout')->last()?->logged_at;
            $lastActivity = $staffLogs->last()?->logged_at;

            $staffCheckIns = $dayCheckIns->where('checked_by', $staff->id);
            $staffWalkIns = $dayWalkIns->where('recorded_by', $staff->id);
            $staffVerifications = $dayVerifications->where('admin_id', $staff->id);

            $walkInCash = (int) $staffWalkIns->filter(fn (WalkInVisit $v): bool => $v->payment_method?->value === 'cash')->sum('amount');
            $walkInNonCash = (int) $staffWalkIns->filter(fn (WalkInVisit $v): bool => $v->payment_method?->value !== 'cash')->sum('amount');

            $totalActions = $staffLogs->count();
            $isOnDuty = $firstLogin !== null && ($lastLogout === null || $firstLogin->greaterThan($lastLogout));

            return [
                'user' => $staff,
                'first_login' => $firstLogin,
                'last_logout' => $lastLogout,
                'last_activity' => $lastActivity,
                'is_on_duty' => $isOnDuty,
                'checkin_count' => $staffCheckIns->count(),
                'payment_approved_count' => $staffVerifications->where('action', 'approved')->count(),
                'payment_rejected_count' => $staffVerifications->where('action', 'rejected')->count(),
                'walk_in_count' => $staffWalkIns->count(),
                'walk_in_cash' => $walkInCash,
                'walk_in_non_cash' => $walkInNonCash,
                'walk_in_total' => $walkInCash + $walkInNonCash,
                'total_actions' => $totalActions,
            ];
        })->filter(function (array $row): bool {
            return $row['total_actions'] > 0
                || $row['checkin_count'] > 0
                || $row['walk_in_count'] > 0
                || ($row['payment_approved_count'] + $row['payment_rejected_count']) > 0;
        })->values();

        // ── Top Metrics for Selected Date ────────────────────────────────────
        $onDutyCount = $dailySummaries->where('is_on_duty', true)->count();
        $totalDayLogs = $dayLogs->count();
        $totalDayWalkInCash = (int) $dailySummaries->sum('walk_in_cash');
        $totalDayVerifications = $dayVerifications->count();

        // ── Filtered Timeline Query ──────────────────────────────────────────
        $logs = $this->buildFilteredQuery($request, $selectedDate)
            ->with('actor:id,name,email,role')
            ->latest('logged_at')
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.activity-logs.index', compact(
            'selectedDate',
            'staffUsers',
            'dailySummaries',
            'onDutyCount',
            'totalDayLogs',
            'totalDayWalkInCash',
            'totalDayVerifications',
            'logs',
        ));
    }

    /**
     * Export filtered admin activity logs as CSV.
     */
    public function export(Request $request): StreamedResponse
    {
        $selectedDate = $this->resolveSelectedDate($request);

        $logs = $this->buildFilteredQuery($request, $selectedDate)
            ->with('actor:id,name,email,role')
            ->latest('logged_at')
            ->get();

        $fileName = 'log-aktivitas-admin-'.$selectedDate.'.csv';

        return CsvExportHelper::streamDownload($fileName, function ($handle) use ($logs): void {
            fputcsv($handle, [
                'Tanggal',
                'Waktu (WIB)',
                'Nama Petugas',
                'Role',
                'Kategori',
                'Aksi',
                'Deskripsi',
                'IP Address',
            ]);

            foreach ($logs as $log) {
                fputcsv($handle, [
                    $log->activity_date?->format('d/m/Y') ?? '-',
                    $log->logged_at?->timezone('Asia/Jakarta')->format('H:i:s') ?? '-',
                    CsvExportHelper::sanitizeCell($log->actor?->name ?? 'Akun Terhapus'),
                    strtoupper((string) $log->actor_role),
                    CsvExportHelper::sanitizeCell($log->categoryLabel()),
                    CsvExportHelper::sanitizeCell($log->actionLabel()),
                    CsvExportHelper::sanitizeCell($log->description),
                    CsvExportHelper::sanitizeCell($log->ip_address ?? '-'),
                ]);
            }
        });
    }

    private function resolveSelectedDate(Request $request): string
    {
        if ($request->filled('date')) {
            try {
                return Carbon::parse($request->string('date')->toString())->toDateString();
            } catch (\Throwable) {
                // Fallback to today
            }
        }

        return now('Asia/Jakarta')->toDateString();
    }

    /**
     * @return Builder<AdminActivityLog>
     */
    private function buildFilteredQuery(Request $request, string $selectedDate): Builder
    {
        $query = AdminActivityLog::query();

        if ($request->input('scope') !== 'all') {
            $query->whereDate('activity_date', $selectedDate);
        }

        if ($request->filled('admin_id')) {
            $query->where('user_id', (int) $request->input('admin_id'));
        }

        if ($request->filled('category') && in_array($request->string('category')->toString(), ['auth', 'checkin', 'walk_in', 'payment', 'member'], true)) {
            $query->where('category', $request->string('category')->toString());
        }

        if ($request->filled('search')) {
            $search = mb_strtolower(trim($request->string('search')->toString()));
            $query->where(function (Builder $q) use ($search): void {
                $q->whereRaw('LOWER(description) LIKE ?', ["%{$search}%"])
                    ->orWhereHas('actor', fn (Builder $aq) => $aq->whereRaw('LOWER(name) LIKE ?', ["%{$search}%"]));
            });
        }

        return $query;
    }
}
