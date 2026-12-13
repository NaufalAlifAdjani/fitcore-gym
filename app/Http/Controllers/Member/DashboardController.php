<?php

namespace App\Http\Controllers\Member;

use App\Enums\PtSessionStatus;
use App\Http\Controllers\Controller;
use App\Models\MemberPtQuota;
use App\Models\Membership;
use App\Models\PtSession;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman beranda member desktop.
     */
    public function index(Request $request): View
    {
        if ($request->user()->role !== 'member') {
            abort(403);
        }

        return view('member.dashboard', self::buildDashboardData($request->user()));
    }

    /**
     * Menyiapkan ringkasan keanggotaan, kuota PT, dan jadwal sesi terdekat untuk dashboard member.
     *
     * @return array{user: User, activeMembership: ?Membership, maxEndDate: ?string, quota: ?MemberPtQuota, upcomingSession: ?PtSession, currentTrainer: ?User}
     */
    public static function buildDashboardData(User $authUser): array
    {
        $today = now('Asia/Jakarta')->toDateString();

        $user = $authUser->load([
            'memberProfile',
            'memberships' => fn ($q) => $q->where('status', 'active')
                ->where('start_date', '<=', $today)
                ->where('end_date', '>=', $today)
                ->with('package')
                ->latest('end_date'),
        ]);

        $activeMembership = $user->memberships->first();
        $maxEndDate = $user->memberships()
            ->where('status', 'active')
            ->where('end_date', '>=', $today)
            ->max('end_date');

        $quota = MemberPtQuota::with('trainer.trainerProfile')
            ->where('member_id', $user->id)
            ->where('status', 'active')
            ->where('end_date', '>=', $today)
            ->where('remaining_sessions', '>', 0)
            ->orderBy('end_date', 'asc')
            ->first();

        $currentTrainer = $quota?->trainer ?? $user->getCurrentPtTrainer();

        $upcomingSession = PtSession::with('trainer.trainerProfile')
            ->where('member_id', $user->id)
            ->whereIn('status', [PtSessionStatus::Confirmed->value, PtSessionStatus::Pending->value])
            ->where('session_date', '>=', $today)
            ->orderBy('session_date', 'asc')
            ->orderBy('start_time', 'asc')
            ->first();

        return compact('user', 'activeMembership', 'maxEndDate', 'quota', 'upcomingSession', 'currentTrainer');
    }
}
