<?php

namespace App\Http\Controllers;

use App\Http\Resources\PtSessionDateResource;
use App\Http\Resources\PtSessionSlotResource;
use App\Models\PtSession;
use App\Models\User;
use App\Services\PtSessionService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PtSessionSlotController extends Controller
{
    public function __construct(
        protected PtSessionService $ptSessionService
    ) {}

    /**
     * Mendapatkan daftar slot harian pelatih.
     */
    public function slots(Request $request): PtSessionSlotResource
    {
        $validated = $request->validate([
            'trainer_id' => ['required', 'integer', 'exists:users,id'],
            'date' => ['nullable', 'date'],
            'ignore_session_id' => ['nullable', 'integer', 'exists:pt_sessions,id'],
        ]);

        $trainer = User::findOrFail($validated['trainer_id']);
        $date = isset($validated['date']) ? Carbon::parse($validated['date']) : now('Asia/Jakarta');
        $ignoreSession = isset($validated['ignore_session_id']) ? PtSession::find($validated['ignore_session_id']) : null;

        // Untuk member yang sudah memiliki PT terkunci, paksa gunakan PT terkunci
        // kecuali sedang reschedule sesi lama milik member tersebut.
        if ($request->user()?->isMember()) {
            $isOwnReschedule = $ignoreSession !== null
                && (int) $ignoreSession->member_id === (int) $request->user()->id
                && (int) $ignoreSession->trainer_id === (int) $trainer->id;

            if (! $isOwnReschedule) {
                $lockedTrainer = $request->user()->getLockedPtTrainer();
                if ($lockedTrainer) {
                    $trainer = $lockedTrainer;
                }
            }
        }

        $groups = $this->ptSessionService->getAvailableSlots($trainer, $date, $ignoreSession);

        return new PtSessionSlotResource([
            'date' => $date->toDateString(),
            'trainer' => $trainer,
            'groups' => $groups,
        ]);
    }

    /**
     * Mendapatkan ringkasan ketersediaan kalender (7 hari).
     */
    public function availability(Request $request): PtSessionDateResource
    {
        $validated = $request->validate([
            'trainer_id' => ['required', 'integer', 'exists:users,id'],
            'start_date' => ['nullable', 'date'],
            'days' => ['nullable', 'integer', 'min:1', 'max:42'],
        ]);

        $trainer = User::findOrFail($validated['trainer_id']);

        if ($request->user()?->isMember()) {
            $lockedTrainer = $request->user()->getLockedPtTrainer();
            if ($lockedTrainer) {
                $trainer = $lockedTrainer;
            }
        }

        $startDate = isset($validated['start_date']) ? Carbon::parse($validated['start_date']) : now('Asia/Jakarta');
        $days = (int) ($validated['days'] ?? 7);

        $daysList = $this->ptSessionService->getDateAvailability($trainer, $startDate, $days);

        return new PtSessionDateResource([
            'days' => $daysList,
        ]);
    }

    /**
     * Mendapatkan ketersediaan seluruh pelatih pada tanggal tertentu.
     */
    public function trainersAvailability(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'date' => ['nullable', 'date'],
        ]);

        $date = isset($validated['date']) ? Carbon::parse($validated['date']) : now('Asia/Jakarta')->addDay();
        $trainers = $this->ptSessionService->getTrainersAvailabilityOnDate($date);

        return response()->json([
            'date' => $date->toDateString(),
            'formatted_date' => $date->locale('id')->translatedFormat('l, d F Y'),
            'trainers' => $trainers,
        ]);
    }
}
