<?php

namespace App\Http\Controllers;

use App\Enums\PtSessionStatus;
use App\Exceptions\PtBookingException;
use App\Http\Requests\StorePtSessionRequest;
use App\Http\Requests\UpdatePtSessionRequest;
use App\Models\MemberPtQuota;
use App\Models\Membership;
use App\Models\PtSession;
use App\Models\Setting;
use App\Models\User;
use App\Services\PtSessionService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PtSessionController extends Controller
{
    public function __construct(
        protected PtSessionService $ptSessionService
    ) {}

    /**
     * Menampilkan daftar riwayat dan jadwal sesi PT pengguna.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $this->ptSessionService->cancelExpiredPendingSessions($user->id);
        $this->ptSessionService->completePastConfirmedSessions(null, $user->id);

        $tab = $request->query('tab', 'all');
        $month = $request->query('month');

        $query = PtSession::with(['trainer.trainerProfile', 'quota'])
            ->where('member_id', $user->id);

        if ($month) {
            $monthCarbon = Carbon::parse($month);
            $query->whereYear('session_date', $monthCarbon->year)
                ->whereMonth('session_date', $monthCarbon->month);
        }

        if ($tab === 'pending') {
            $query->where('status', PtSessionStatus::Pending->value)
                ->orderBy('session_date', 'asc')
                ->orderBy('start_time', 'asc');
        } elseif ($tab === 'confirmed' || $tab === 'scheduled') {
            $query->where('status', PtSessionStatus::Confirmed->value)
                ->orderBy('session_date', 'asc')
                ->orderBy('start_time', 'asc');
        } elseif ($tab === 'cancelled') {
            $query->where('status', PtSessionStatus::Cancelled->value)
                ->orderBy('session_date', 'desc')
                ->orderBy('start_time', 'desc');
        } else {
            // Urutkan status pending & confirmed dahulu, lalu cancelled
            $query->orderByRaw("CASE WHEN status = 'pending' THEN 0 WHEN status = 'confirmed' THEN 1 ELSE 2 END")
                ->orderBy('session_date', 'desc')
                ->orderBy('start_time', 'desc');
        }

        $sessions = $query->paginate(10)->withQueryString();

        // Data Kuota: prioritas kuota aktif bersisa sesi (FIFO berdasarkan tanggal terdekat)
        $quota = MemberPtQuota::with('trainer.trainerProfile')
            ->where('member_id', $user->id)
            ->where('status', 'active')
            ->where('end_date', '>=', now('Asia/Jakarta')->toDateString())
            ->where('remaining_sessions', '>', 0)
            ->orderBy('end_date', 'asc')
            ->first();

        // Jika tidak ada kuota aktif bersisa, ambil kuota terakhir untuk menampilkan status (habis / kedaluwarsa)
        if (! $quota) {
            $quota = MemberPtQuota::with('trainer.trainerProfile')
                ->where('member_id', $user->id)
                ->latest('end_date')
                ->first();
        }

        // Counter untuk Tabs
        $counts = [
            'all' => PtSession::where('member_id', $user->id)->count(),
            'pending' => PtSession::where('member_id', $user->id)->where('status', PtSessionStatus::Pending->value)->count(),
            'confirmed' => PtSession::where('member_id', $user->id)->where('status', PtSessionStatus::Confirmed->value)->count(),
            'scheduled' => PtSession::where('member_id', $user->id)->where('status', PtSessionStatus::Confirmed->value)->count(),
            'cancelled' => PtSession::where('member_id', $user->id)->where('status', PtSessionStatus::Cancelled->value)->count(),
        ];

        return view('member.pt-sessions.index', [
            'sessions' => $sessions,
            'quota' => $quota,
            'counts' => $counts,
            'currentTab' => $tab,
            'selectedMonth' => $month,
        ]);
    }

    /**
     * Form pemilihan tanggal & jam booking sesi baru.
     */
    public function create(Request $request): View
    {
        $user = $request->user();

        $this->ptSessionService->cancelExpiredPendingSessions($user->id);

        $quota = MemberPtQuota::with('trainer.trainerProfile')
            ->where('member_id', $user->id)
            ->where('status', 'active')
            ->where('end_date', '>=', now('Asia/Jakarta')->toDateString())
            ->where('remaining_sessions', '>', 0)
            ->orderBy('end_date', 'asc')
            ->first();

        // PT terkunci dari kuota aktif FIFO, penugasan Admin di profil member, atau pembayaran paket PT terverifikasi.
        // Abaikan query parameter ?trainer_id=... agar member tidak bisa mengganti PT saat booking.
        $lockedTrainer = $user->getLockedPtTrainer($quota);
        $isTrainerLocked = $lockedTrainer !== null;
        $trainer = $lockedTrainer;

        // 2. Query param trainer_id hanya jika belum memiliki pelatih terkunci
        $selectedTrainerId = $request->query('trainer_id');
        if (! $trainer && $selectedTrainerId) {
            $trainer = User::where('role', 'trainer')
                ->where('id', $selectedTrainerId)
                ->whereHas('trainerProfile')
                ->with('trainerProfile')
                ->first();
        }

        // 3. Fallback jika belum ada pelatih terikat
        if (! $trainer) {
            $trainer = User::where('role', 'trainer')
                ->whereHas('trainerProfile')
                ->with('trainerProfile')
                ->first();
        }

        $trainers = $isTrainerLocked
            ? collect([$trainer])
            : ($trainer ? collect([$trainer]) : collect());

        $activeMembership = Membership::where('member_id', $user->id)
            ->where('status', 'active')
            ->whereDate('end_date', '>=', now('Asia/Jakarta')->toDateString())
            ->latest('end_date')
            ->first();

        return view('member.pt-sessions.create', [
            'quota' => $quota,
            'trainer' => $trainer,
            'trainers' => $trainers,
            'isTrainerLocked' => $isTrainerLocked,
            'activeMembership' => $activeMembership,
            'sessionDuration' => (int) Setting::get('pt_session_duration', config('pt_booking.session_duration_minutes', 60)),
        ]);
    }

    /**
     * Memproses penyimpanan booking sesi baru.
     */
    public function store(StorePtSessionRequest $request): RedirectResponse
    {
        try {
            $session = $this->ptSessionService->createBooking(
                $request->user(),
                $request->validated()
            );

            $isMobile = $this->isMobileRequest($request);

            $redirectRoute = $isMobile
                ? 'mobile.member.pt-sessions.index'
                : 'pt-sessions.index';

            return redirect()
                ->route($redirectRoute, $isMobile ? [] : [
                    'd' => $session->session_date->toDateString(),
                    'm' => 'tasks',
                    'booked' => $session->id,
                ])
                ->with('success', __('pt_booking.booking_success'))
                ->with('booked_session_id', $session->id);
        } catch (PtBookingException $e) {
            return back()
                ->withInput()
                ->withErrors(['booking_error' => $e->getMessage()]);
        }
    }

    /**
     * Form ubah jadwal sesi (reschedule).
     */
    public function edit(Request $request, PtSession $ptSession): View|RedirectResponse
    {
        Gate::authorize('update', $ptSession);

        if (! $ptSession->can_be_changed) {
            $redirectRoute = $this->isMobileRequest($request)
                ? 'mobile.member.pt-sessions.index'
                : 'pt-sessions.index';

            return redirect()
                ->route($redirectRoute)
                ->withErrors(['error' => __('pt_booking.deadline_passed')]);
        }

        $ptSession->load(['trainer.trainerProfile', 'quota']);

        return view('member.pt-sessions.edit', [
            'session' => $ptSession,
            'trainer' => $ptSession->trainer,
            'quota' => $ptSession->quota,
            'sessionDuration' => (int) Setting::get('pt_session_duration', config('pt_booking.session_duration_minutes', 60)),
        ]);
    }

    /**
     * Memproses pengubahan jadwal sesi.
     */
    public function update(UpdatePtSessionRequest $request, PtSession $ptSession): RedirectResponse
    {
        Gate::authorize('update', $ptSession);

        try {
            $this->ptSessionService->reschedule(
                $ptSession,
                $request->validated()
            );

            $redirectRoute = $this->isMobileRequest($request)
                ? 'mobile.member.pt-sessions.index'
                : 'pt-sessions.index';

            return redirect()
                ->route($redirectRoute)
                ->with('success', __('pt_booking.reschedule_success'));
        } catch (PtBookingException $e) {
            return back()
                ->withInput()
                ->withErrors(['reschedule_error' => $e->getMessage()]);
        }
    }

    /**
     * Membatalkan sesi PT.
     */
    public function cancel(Request $request, PtSession $ptSession): RedirectResponse
    {
        Gate::authorize('cancel', $ptSession);

        try {
            $this->ptSessionService->cancel(
                $ptSession,
                $request->input('reason'),
                $request->user()
            );

            $redirectRoute = $this->isMobileRequest($request)
                ? 'mobile.member.pt-sessions.index'
                : 'pt-sessions.index';

            return redirect()
                ->route($redirectRoute)
                ->with('success', __('pt_booking.cancel_success'));
        } catch (PtBookingException $e) {
            return back()
                ->withErrors(['cancel_error' => $e->getMessage()]);
        }
    }

    /**
     * Menentukan apakah permintaan berasal dari antarmuka mobile.
     */
    protected function isMobileRequest(Request $request): bool
    {
        return $request->input('redirect_to') === 'mobile'
            || $request->filled('from_mobile')
            || str_contains((string) $request->header('referer'), '/m/');
    }
}
