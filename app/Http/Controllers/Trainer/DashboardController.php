<?php

namespace App\Http\Controllers\Trainer;

use App\Enums\PtSessionStatus;
use App\Http\Controllers\Controller;
use App\Models\MemberPtQuota;
use App\Models\PtSession;
use App\Models\User;
use App\Services\ProfilePhotoService;
use App\Services\PtSessionService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        protected PtSessionService $ptSessionService
    ) {}

    /**
     * Display the trainer dashboard.
     */
    public function index(Request $request): View
    {
        return view('trainer.dashboard', $this->buildDashboardData($request->user()));
    }

    /**
     * Display the mobile trainer dashboard.
     */
    public function mobileDashboard(Request $request): View
    {
        return view('mobile.trainer.dashboard', $this->buildDashboardData($request->user()));
    }

    /**
     * Susun data operasional dashboard desktop & mobile secara konsisten.
     *
     * @return array<string, mixed>
     */
    private function buildDashboardData(User $trainer): array
    {
        $this->ptSessionService->completePastConfirmedSessions($trainer->id);

        $trainerProfile = $trainer->trainerProfile;
        $now = Carbon::now('Asia/Jakarta');
        $startOfMonth = $now->copy()->startOfMonth()->toDateString();
        $endOfMonth = $now->copy()->endOfMonth()->toDateString();
        $today = $now->toDateString();

        // 1. Sesi Hari Ini
        $todaySessions = $trainer->trainerSessions()
            ->whereDate('session_date', $today)
            ->whereNotIn('status', [PtSessionStatus::Cancelled->value])
            ->with(['member.memberProfile', 'quota.ptPackage', 'memberPtQuota.ptPackage'])
            ->orderBy('start_time', 'asc')
            ->get();
        $todaySessionsCount = $todaySessions->count();

        // 2. Sesi Selesai (Murni akumulasi tanpa target)
        $monthlyCompletedQuery = $trainer->trainerSessions()
            ->whereIn('status', [PtSessionStatus::Completed->value, PtSessionStatus::Done->value])
            ->whereBetween('session_date', [$startOfMonth, $endOfMonth]);

        $completedSessionsMonth = (clone $monthlyCompletedQuery)->count();

        $totalCompletedSessions = $trainer->trainerSessions()
            ->whereIn('status', [PtSessionStatus::Completed->value, PtSessionStatus::Done->value])
            ->count();

        // 3. Estimasi Komisi (Berdasarkan tarif pelatih atau nilai trainer_earnings per sesi)
        $commissionRate = $trainerProfile?->commission_rate
            ?? (int) config('pt_booking.default_commission_rate', 60000);

        $estimatedCommission = (int) (clone $monthlyCompletedQuery)
            ->get(['id', 'trainer_earnings'])
            ->sum(fn (PtSession $session) => $session->trainer_earnings ?: $commissionRate);

        // 4. Total Member Aktif (Murni akumulasi tanpa target)
        $activeMembersCount = $trainer->trainerSessions()
            ->whereNotIn('status', [PtSessionStatus::Cancelled->value])
            ->distinct('member_id')
            ->count('member_id');

        // 5. Permintaan Booking Baru (Pending yang butuh konfirmasi trainer)
        $pendingBaseQuery = $trainer->trainerSessions()
            ->where('status', PtSessionStatus::Pending->value)
            ->whereDate('session_date', '>=', $today);

        $pendingSessionsCount = (clone $pendingBaseQuery)->count();

        $pendingSessions = (clone $pendingBaseQuery)
            ->with(['member.memberProfile', 'quota.ptPackage', 'memberPtQuota.ptPackage'])
            ->orderBy('session_date', 'asc')
            ->orderBy('start_time', 'asc')
            ->take(5)
            ->get();

        // 6. Peringatan Sisa Kuota Klien (Member bimbingan aktif dengan kuota tersisa <= 2 sesi)
        $lowQuotaClients = MemberPtQuota::query()
            ->whereHas('sessions', function ($query) use ($trainer) {
                $query->where('trainer_id', $trainer->id);
            })
            ->where('status', 'active')
            ->where('end_date', '>=', $today)
            ->where('remaining_sessions', '<=', 2)
            ->with(['member.memberProfile', 'ptPackage'])
            ->distinct()
            ->take(5)
            ->get();

        $currentMonthLabel = $now->copy()->locale('id')->translatedFormat('F Y');

        return [
            'trainer' => $trainer,
            'trainerProfile' => $trainerProfile,
            'todaySessions' => $todaySessions,
            'todaySessionsCount' => $todaySessionsCount,
            'completedSessions' => $completedSessionsMonth,
            'totalCompletedSessions' => $totalCompletedSessions,
            'commissionRate' => $commissionRate,
            'estimatedCommission' => $estimatedCommission,
            'activeMembersCount' => $activeMembersCount,
            'pendingSessions' => $pendingSessions,
            'pendingSessionsCount' => $pendingSessionsCount,
            'lowQuotaClients' => $lowQuotaClients,
            'currentMonthLabel' => $currentMonthLabel,
        ];
    }

    /**
     * Konfirmasi permintaan sesi dari dashboard.
     */
    public function confirmSession(Request $request, PtSession $ptSession): RedirectResponse
    {
        $trainer = $request->user();

        if ($ptSession->trainer_id !== $trainer->id) {
            abort(403, 'Anda tidak memiliki hak untuk mengonfirmasi sesi ini.');
        }

        $isMobile = $request->is('m/*') || str_contains($request->header('referer', ''), '/m/');

        if ($ptSession->status === PtSessionStatus::Pending) {
            $this->ptSessionService->confirm($ptSession, $trainer);

            return $isMobile
                ? redirect()->back()->with('success', 'Sesi latihan berhasil diterima dan dikonfirmasi.')
                : redirect()->route('trainer.dashboard')->with('success', 'Sesi latihan berhasil diterima dan dikonfirmasi.');
        }

        return $isMobile
            ? redirect()->back()->with('info', 'Status sesi latihan sudah tidak dalam posisi menunggu.')
            : redirect()->route('trainer.dashboard')->with('info', 'Status sesi latihan sudah tidak dalam posisi menunggu.');
    }

    /**
     * Tolak permintaan sesi dari dashboard dan kembalikan kuota member.
     */
    public function rejectSession(Request $request, PtSession $ptSession): RedirectResponse
    {
        $trainer = $request->user();

        if ($ptSession->trainer_id !== $trainer->id) {
            abort(403, 'Anda tidak memiliki hak untuk menolak sesi ini.');
        }

        $validated = $request->validate([
            'reason' => ['nullable', 'string', 'max:500'],
        ]);

        $reason = trim((string) ($validated['reason'] ?? ''));
        $isMobile = $request->is('m/*') || str_contains($request->header('referer', ''), '/m/');

        if ($ptSession->status === PtSessionStatus::Pending) {
            $this->ptSessionService->cancel(
                $ptSession,
                $reason !== '' ? $reason : 'Sesi ditolak oleh pelatih',
                $trainer,
                enforceDeadline: false
            );

            return $isMobile
                ? redirect()->back()->with('success', 'Permintaan sesi ditolak dan kuota sesi telah dikembalikan ke member.')
                : redirect()->route('trainer.dashboard')->with('success', 'Permintaan sesi ditolak dan kuota sesi telah dikembalikan ke member.');
        }

        return $isMobile
            ? redirect()->back()->with('info', 'Status sesi latihan sudah tidak dalam posisi menunggu.')
            : redirect()->route('trainer.dashboard')->with('info', 'Status sesi latihan sudah tidak dalam posisi menunggu.');
    }

    /**
     * Display a specific session detail on mobile.
     */
    public function mobileSessionShow(Request $request, PtSession $ptSession): View
    {
        $trainer = $request->user();

        if ($ptSession->trainer_id !== $trainer->id && $trainer->role !== 'admin') {
            abort(403, 'Akses ditolak.');
        }

        $ptSession->load(['member.memberProfile', 'trainer', 'quota.ptPackage', 'memberPtQuota.ptPackage']);

        return view('mobile.trainer.sessions.show', [
            'trainer' => $trainer,
            'ptSession' => $ptSession,
        ]);
    }

    /**
     * Display trainer profile on mobile.
     */
    public function mobileProfileIndex(Request $request): View
    {
        $trainer = $request->user()->load('trainerProfile');
        $this->ptSessionService->completePastConfirmedSessions($trainer->id);

        $profile = $trainer->trainerProfile;

        $completedQuery = $trainer->trainerSessions()
            ->whereIn('status', [PtSessionStatus::Completed->value, PtSessionStatus::Done->value]);

        $completedSessions = (clone $completedQuery)->count();

        $activeMembersCount = $trainer->trainerSessions()
            ->whereNotIn('status', [PtSessionStatus::Cancelled->value])
            ->distinct('member_id')
            ->count('member_id');

        $commissionRate = $profile?->commission_rate
            ?? (int) config('pt_booking.default_commission_rate', 60000);

        $estimatedCommission = (int) (clone $completedQuery)
            ->get(['id', 'trainer_earnings'])
            ->sum(fn (PtSession $session) => $session->trainer_earnings ?: $commissionRate);

        return view('mobile.trainer.profile.index', [
            'trainer' => $trainer,
            'profile' => $profile,
            'completedSessions' => $completedSessions,
            'activeMembersCount' => $activeMembersCount,
            'commissionRate' => $commissionRate,
            'estimatedCommission' => $estimatedCommission,
            'uploadLimits' => ProfilePhotoService::getUploadLimits(),
        ]);
    }
}
