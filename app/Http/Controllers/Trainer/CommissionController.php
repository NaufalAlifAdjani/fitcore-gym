<?php

namespace App\Http\Controllers\Trainer;

use App\Enums\PtSessionStatus;
use App\Http\Controllers\Controller;
use App\Models\PtSession;
use App\Services\PtSessionService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CommissionController extends Controller
{
    /**
     * Menampilkan riwayat pendapatan dan komisi bagi Personal Trainer yang login.
     */
    public function index(Request $request): View
    {
        $trainer = $request->user();
        app(PtSessionService::class)->completePastConfirmedSessions($trainer->id);

        $trainerProfile = $trainer->trainerProfile;

        $rawMonth = (string) $request->input('month', Carbon::now('Asia/Jakarta')->format('Y-m'));
        $selectedMonth = preg_match('/^\d{4}-\d{2}$/', $rawMonth)
            ? $rawMonth
            : Carbon::now('Asia/Jakarta')->format('Y-m');
        $monthAnchor = Carbon::createFromFormat('Y-m-d', $selectedMonth.'-01', 'Asia/Jakarta');
        $startOfMonth = $monthAnchor->copy()->startOfMonth()->toDateString();
        $endOfMonth = $monthAnchor->copy()->endOfMonth()->toDateString();

        $defaultRate = (int) config('pt_booking.default_commission_rate', 60000);
        $currentRate = $trainerProfile?->commission_rate ?? $defaultRate;

        // Query sesi selesai untuk pelatih
        $baseSessionsQuery = PtSession::where('trainer_id', $trainer->id)
            ->whereIn('status', [PtSessionStatus::Completed->value, PtSessionStatus::Done->value])
            ->with(['member.memberProfile', 'quota.ptPackage', 'memberPtQuota.ptPackage']);

        // Riwayat sesi untuk bulan terpilih
        $monthlySessions = (clone $baseSessionsQuery)
            ->whereBetween('session_date', [$startOfMonth, $endOfMonth])
            ->orderBy('session_date', 'desc')
            ->orderBy('start_time', 'desc')
            ->paginate(15)
            ->withQueryString();

        // Metrik Bulan Terpilih
        $monthCount = (clone $baseSessionsQuery)
            ->whereBetween('session_date', [$startOfMonth, $endOfMonth])
            ->count();

        $monthEarnings = (clone $baseSessionsQuery)
            ->whereBetween('session_date', [$startOfMonth, $endOfMonth])
            ->get()
            ->sum(fn ($s) => $s->trainer_earnings ?: $currentRate);

        // Metrik Sepanjang Waktu
        $allTimeCount = (clone $baseSessionsQuery)->count();
        $allTimeEarnings = (clone $baseSessionsQuery)
            ->get()
            ->sum(fn ($s) => $s->trainer_earnings ?: $currentRate);

        $view = ($request->is('m/*') || $request->is('m') || $request->routeIs('mobile.*'))
            ? 'mobile.trainer.commissions.index'
            : 'trainer.commissions.index';

        return view($view, [
            'trainer' => $trainer,
            'trainerProfile' => $trainerProfile,
            'currentRate' => $currentRate,
            'selectedMonth' => $selectedMonth,
            'monthlySessions' => $monthlySessions,
            'monthCount' => $monthCount,
            'monthEarnings' => $monthEarnings,
            'allTimeCount' => $allTimeCount,
            'allTimeEarnings' => $allTimeEarnings,
        ]);
    }
}
