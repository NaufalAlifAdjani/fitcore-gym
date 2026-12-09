<?php

declare(strict_types=1);

namespace App\Http\Controllers\Trainer;

use App\Http\Controllers\Controller;
use App\Models\CheckIn;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CardController extends Controller
{
    /**
     * Display the Digital Trainer Card with dynamic QR code and check-in history.
     */
    public function show(Request $request): View
    {
        $user = $request->user();
        $user->load('trainerProfile');

        $profile = $user->trainerProfile;
        $trainerCode = $user->trainerCode();
        $isActive = ! $user->isTrainerInactive();
        $shiftInfo = $user->getWorkingScheduleSummary();

        $now = now('Asia/Jakarta');

        $monthlyCheckInCount = CheckIn::query()
            ->where('member_id', $user->id)
            ->whereMonth('check_in_date', $now->month)
            ->whereYear('check_in_date', $now->year)
            ->count();

        $todayCheckedIn = CheckIn::query()
            ->where('member_id', $user->id)
            ->whereDate('check_in_date', $now->toDateString())
            ->exists();

        $recentCheckIns = CheckIn::query()
            ->with('checkedBy:id,name')
            ->where('member_id', $user->id)
            ->latest('checked_in_at')
            ->limit(10)
            ->get();

        $qrGenerateUrl = route('trainer.card.qr-token');
        $qrSvgUrl = route('trainer.card.qr-svg');

        $viewName = $request->routeIs('mobile.trainer.*')
            ? 'mobile.trainer.card'
            : 'trainer.card';

        return view($viewName, compact(
            'user',
            'profile',
            'trainerCode',
            'isActive',
            'shiftInfo',
            'monthlyCheckInCount',
            'todayCheckedIn',
            'recentCheckIns',
            'qrGenerateUrl',
            'qrSvgUrl',
        ));
    }
}
