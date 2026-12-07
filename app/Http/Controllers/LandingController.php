<?php

namespace App\Http\Controllers;

use App\Models\MembershipPackage;
use App\Models\PtPackage;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LandingController extends Controller
{
    /**
     * Menampilkan Landing Page publik versi desktop.
     * Pengguna yang sudah login akan diarahkan ke dashboard masing-masing.
     */
    public function index(Request $request): View|RedirectResponse
    {
        if ($request->user()) {
            return match ($request->user()->role) {
                'trainer' => redirect()->route('trainer.dashboard'),
                'admin' => redirect()->route('admin.dashboard'),
                default => redirect()->route('member.dashboard'),
            };
        }

        $packages = MembershipPackage::query()
            ->where('is_active', true)
            ->orderBy('price', 'asc')
            ->take(3)
            ->get();

        $trainers = $this->getActiveTrainers();

        $totalMembershipPackages = MembershipPackage::where('is_active', true)->count();
        $totalPtPackages = PtPackage::where('status', 'active')->count();
        $totalTrainers = $trainers->count();

        return view('landing.index', compact('packages', 'trainers', 'totalMembershipPackages', 'totalPtPackages', 'totalTrainers'));
    }

    /**
     * Menampilkan Katalog Paket Membership publik versi desktop.
     */
    public function packages(Request $request): View
    {
        $packages = MembershipPackage::query()
            ->where('is_active', true)
            ->orderBy('price', 'asc')
            ->get();

        return view('landing.packages', compact('packages'));
    }

    /**
     * Menampilkan Daftar Trainer publik versi desktop.
     */
    public function trainers(Request $request): View
    {
        $trainers = $this->getActiveTrainers();

        return view('landing.trainers', compact('trainers'));
    }

    /**
     * Menampilkan Daftar Harga Sesi Personal Trainer publik versi desktop.
     */
    public function ptPricing(Request $request): View
    {
        $ptPackages = PtPackage::query()
            ->where('status', 'active')
            ->orderBy('pt_session_count', 'asc')
            ->get();

        return view('landing.pt-pricing', compact('ptPackages'));
    }

    /**
     * Menampilkan Halaman Tentang Kami publik versi desktop.
     */
    public function about(Request $request): View
    {
        return view('landing.about', $this->getAboutPageData());
    }

    /**
     * Menampilkan Landing Page publik versi mobile.
     * Pengguna yang sudah login akan diarahkan ke dashboard mobile masing-masing.
     */
    public function mobileIndex(Request $request): View|RedirectResponse
    {
        if ($request->user()) {
            return match ($request->user()->role) {
                'trainer' => redirect()->route('mobile.trainer.dashboard'),
                'admin' => redirect()->route('admin.dashboard'),
                default => redirect()->route('mobile.member.dashboard'),
            };
        }

        $packages = MembershipPackage::query()
            ->where('is_active', true)
            ->orderBy('price', 'asc')
            ->take(3)
            ->get();

        $trainers = $this->getActiveTrainers();

        $totalMembershipPackages = MembershipPackage::where('is_active', true)->count();
        $totalPtPackages = PtPackage::where('status', 'active')->count();
        $totalTrainers = $trainers->count();

        return view('mobile.landing.index', compact('packages', 'trainers', 'totalMembershipPackages', 'totalPtPackages', 'totalTrainers'));
    }

    /**
     * Menampilkan Katalog Paket Membership publik versi mobile.
     */
    public function mobilePackages(Request $request): View
    {
        $packages = MembershipPackage::query()
            ->where('is_active', true)
            ->orderBy('price', 'asc')
            ->get();

        return view('mobile.landing.packages', compact('packages'));
    }

    /**
     * Menampilkan Daftar Trainer publik versi mobile.
     */
    public function mobileTrainers(Request $request): View
    {
        $trainers = $this->getActiveTrainers();

        return view('mobile.landing.trainers', compact('trainers'));
    }

    /**
     * Menampilkan Daftar Harga Sesi Personal Trainer publik versi mobile.
     */
    public function mobilePtPricing(Request $request): View
    {
        $ptPackages = PtPackage::query()
            ->where('status', 'active')
            ->orderBy('pt_session_count', 'asc')
            ->get();

        return view('mobile.landing.pt-pricing', compact('ptPackages'));
    }

    /**
     * Menampilkan Halaman Tentang Kami publik versi mobile.
     */
    public function mobileAbout(Request $request): View
    {
        return view('mobile.landing.about', $this->getAboutPageData());
    }

    /**
     * Ambil data faktual studio, paket, pelatih, dan aturan operasional untuk halaman Tentang Kami.
     *
     * @return array<string, int|string>
     */
    private function getAboutPageData(): array
    {
        return [
            'studioName' => (string) Setting::get('gym_name', 'FitCore Athletic Gym'),
            'studioAddress' => (string) Setting::get('gym_address', 'Sudirman Central Business District (SCBD) Lot 8, Jakarta Selatan 12190'),
            'studioPhone' => (string) Setting::get('gym_phone', '+62 811-9988-771'),
            'studioEmail' => (string) Setting::get('gym_email', 'support@fitcore.test'),
            'sessionDuration' => (int) Setting::get('session_duration_minutes', config('pt_booking.session_duration_minutes', 60)),
            'minNoticeHours' => (int) Setting::get('min_booking_notice_hours', config('pt_booking.min_booking_notice_hours', 24)),
            'changeDeadlineHours' => (int) Setting::get('change_deadline_hours', config('pt_booking.change_deadline_hours', 24)),
            'trainersCount' => $this->getActiveTrainers()->count(),
            'membershipPackagesCount' => MembershipPackage::where('is_active', true)->count(),
            'ptPackagesCount' => PtPackage::where('status', 'active')->count(),
        ];
    }

    /**
     * Ambil daftar Personal Trainer yang berstatus aktif beserta profilnya.
     *
     * @return Collection<int, User>
     */
    private function getActiveTrainers(): Collection
    {
        return User::query()
            ->where('role', 'trainer')
            ->where('status', 'active')
            ->whereHas('trainerProfile', function ($query): void {
                $query->where('status', 'active');
            })
            ->with('trainerProfile')
            ->get();
    }
}
