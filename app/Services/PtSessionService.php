<?php

namespace App\Services;

use App\Enums\PtSessionStatus;
use App\Exceptions\ChangeDeadlinePassedException;
use App\Exceptions\PtBookingException;
use App\Exceptions\QuotaExceededException;
use App\Exceptions\SlotUnavailableException;
use App\Models\MemberPtQuota;
use App\Models\Membership;
use App\Models\Payment;
use App\Models\PtSession;
use App\Models\User;
use App\Notifications\NewSessionRequestedNotification;
use App\Notifications\SessionCancelledNotification;
use App\Notifications\SessionConfirmedNotification;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class PtSessionService
{
    public const SHIFT_PAGI_SLOTS = ['06:00', '07:00', '08:00', '09:00', '10:00', '11:00', '12:00', '13:00'];

    public const SHIFT_SORE_SLOTS = ['14:00', '15:00', '16:00', '17:00', '18:00', '19:00', '20:00', '21:00'];

    /**
     * Mendapatkan daftar slot jam harian beserta statusnya (available, booked, passed).
     */
    public function getAvailableSlots(
        User|int $trainer,
        Carbon|string $date,
        ?PtSession $ignoreSession = null
    ): array {
        $trainerId = $trainer instanceof User ? $trainer->id : (int) $trainer;
        $carbonDate = $date instanceof Carbon ? $date->copy() : Carbon::parse($date);
        $dateString = $carbonDate->toDateString();

        $configuredSlots = config('pt_booking.slots', [
            'morning' => ['07:00', '08:00', '09:00', '10:00'],
            'afternoon' => ['13:00', '14:00', '15:00', '16:00'],
            'evening' => ['18:00', '19:00', '20:00', '21:00'],
        ]);

        $query = PtSession::query()
            ->where('trainer_id', $trainerId)
            ->whereDate('session_date', $dateString)
            ->where('status', '!=', PtSessionStatus::Cancelled->value);

        if ($ignoreSession) {
            $query->where('id', '!=', $ignoreSession->id);
        }

        $bookedSessions = $query->get()->keyBy(function (PtSession $session) {
            return substr((string) $session->start_time, 0, 5);
        });

        $trainerUser = $trainer instanceof User ? $trainer : User::find($trainerId);
        $trainerShift = $trainerUser?->shift ?? 'pagi';

        $durationMinutes = (int) config('pt_booking.session_duration_minutes', 60);
        $now = now();
        $isToday = $carbonDate->isToday();
        $isPastDate = $carbonDate->isPast() && ! $isToday;

        $groups = [];
        $pagiSlots = self::SHIFT_PAGI_SLOTS;
        $soreSlots = self::SHIFT_SORE_SLOTS;

        foreach ($configuredSlots as $groupKey => $times) {
            $groups[$groupKey] = [];

            foreach ($times as $time) {
                $timeShort = substr($time, 0, 5);
                $slotStartCarbon = Carbon::parse($dateString.' '.$timeShort);
                $endTime = Carbon::parse($timeShort)->addMinutes($durationMinutes)->format('H:i');

                $isWithinTrainerShift = match ($trainerShift) {
                    'pagi' => in_array($timeShort, $pagiSlots, true),
                    'sore' => in_array($timeShort, $soreSlots, true),
                    'fleksibel' => true,
                    default => in_array($timeShort, $pagiSlots, true),
                };

                $minNoticeHours = (int) config('pt_booking.min_booking_notice_hours', 24);
                if (! $isWithinTrainerShift) {
                    $status = 'off';
                    $label = 'Di Luar Shift';
                } elseif ($isPastDate || $slotStartCarbon->lessThan($now->copy()->addHours($minNoticeHours))) {
                    $status = 'passed';
                    $label = 'Sudah Lewat';
                } elseif ($bookedSessions->has($timeShort)) {
                    $status = 'booked';
                    $label = 'Penuh';
                } else {
                    $status = 'available';
                    $label = 'Tersedia';
                }

                $groups[$groupKey][] = [
                    'time' => $timeShort,
                    'end_time' => $endTime,
                    'status' => $status,
                    'label' => $label,
                ];
            }
        }

        return $groups;
    }

    /**
     * Mendapatkan ketersediaan slot untuk strip 7 hari kalender.
     */
    public function getDateAvailability(
        User|int $trainer,
        Carbon|string $startDate,
        int $days = 7
    ): array {
        $trainerId = $trainer instanceof User ? $trainer->id : (int) $trainer;
        $start = $startDate instanceof Carbon ? $startDate->copy() : Carbon::parse($startDate);

        $dayNamesIndo = [
            0 => 'Min',
            1 => 'Sen',
            2 => 'Sel',
            3 => 'Rab',
            4 => 'Kam',
            5 => 'Jum',
            6 => 'Sab',
        ];

        $daysList = [];

        for ($i = 0; $i < $days; $i++) {
            $currentDate = $start->copy()->addDays($i);
            $groups = $this->getAvailableSlots($trainerId, $currentDate);

            $hasAvailableSlot = false;
            $allAreOff = true;
            foreach ($groups as $slots) {
                foreach ($slots as $slot) {
                    if ($slot['status'] === 'available') {
                        $hasAvailableSlot = true;
                    }
                    if ($slot['status'] !== 'off') {
                        $allAreOff = false;
                    }
                }
            }

            $dayOfWeek = (int) $currentDate->dayOfWeek;
            $statusLabel = $hasAvailableSlot ? 'Ada slot' : ($allAreOff ? 'Libur' : 'Penuh');

            $daysList[] = [
                'date' => $currentDate->toDateString(),
                'day_name' => $dayNamesIndo[$dayOfWeek] ?? $currentDate->format('D'),
                'day_num' => (int) $currentDate->format('d'),
                'has_slots' => $hasAvailableSlot,
                'status_label' => $statusLabel,
            ];
        }

        return $daysList;
    }

    /**
     * Mendapatkan daftar pelatih beserta ringkasan ketersediaan slot pada tanggal tertentu.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getTrainersAvailabilityOnDate(Carbon|string $date): array
    {
        $carbonDate = $date instanceof Carbon ? $date->copy() : Carbon::parse($date);
        $trainers = User::where('role', 'trainer')
            ->whereHas('trainerProfile')
            ->with('trainerProfile')
            ->get();

        $result = [];
        foreach ($trainers as $trainer) {
            $slots = $this->getAvailableSlots($trainer, $carbonDate);
            $allSlots = array_merge($slots['morning'] ?? [], $slots['afternoon'] ?? [], $slots['evening'] ?? []);

            $availableCount = count(array_filter($allSlots, fn ($s) => ($s['status'] ?? '') === 'available'));
            $bookedCount = count(array_filter($allSlots, fn ($s) => ($s['status'] ?? '') === 'booked'));
            $totalInShift = count(array_filter($allSlots, fn ($s) => ($s['status'] ?? '') !== 'off'));

            $firstName = strtolower(explode(' ', trim(str_replace('Coach ', '', $trainer->name)))[0]);
            $photoUrl = file_exists(public_path("images/trainers/coach-{$firstName}.jpg"))
                ? asset("images/trainers/coach-{$firstName}.jpg")
                : ($trainer->trainerProfile?->photo_path ? asset('storage/'.$trainer->trainerProfile->photo_path) : null);

            $result[] = [
                'trainer_id' => $trainer->id,
                'name' => $trainer->name,
                'photo_url' => $photoUrl,
                'shift' => $trainer->shift ?? 'pagi',
                'shift_label' => $trainer->shift_label ?? 'Shift Pagi',
                'specialization' => $trainer->trainerProfile?->specialization ?? 'Personal Trainer',
                'rating' => (float) ($trainer->trainerProfile?->rating ?? 4.9),
                'available_slots_count' => $availableCount,
                'booked_slots_count' => $bookedCount,
                'total_shift_slots' => $totalInShift,
                'has_available_slots' => $availableCount > 0,
            ];
        }

        return $result;
    }

    /**
     * Memvalidasi prasyarat booking sebelum eksekusi transaksi.
     *
     * @throws QuotaExceededException|SlotUnavailableException
     */
    public function validateBooking(
        User $member,
        User $trainer,
        Carbon $sessionDate,
        string $startTime,
        ?PtSession $ignoreSession = null
    ): MemberPtQuota {
        $timeShort = substr($startTime, 0, 5);
        $sessionDateTime = Carbon::parse($sessionDate->toDateString().' '.$timeShort);

        $minNoticeHours = (int) config('pt_booking.min_booking_notice_hours', 24);
        if ($sessionDateTime->lessThan(now()->addHours($minNoticeHours))) {
            throw new SlotUnavailableException("Pemesanan sesi PT minimal dilakukan 1 hari ({$minNoticeHours} jam) sebelum jadwal sesi.");
        }

        // 1. Quota check with lock
        $quota = MemberPtQuota::where('member_id', $member->id)
            ->where('status', 'active')
            ->where('end_date', '>=', now()->toDateString())
            ->where('remaining_sessions', '>', 0)
            ->orderBy('end_date', 'asc')
            ->lockForUpdate()
            ->first();

        if (! $quota) {
            throw new QuotaExceededException('Kuota sesi Anda telah habis atau tidak memiliki paket aktif.');
        }

        // 2. Active Gym Membership validation (if member has membership records)
        $hasMembershipRecord = Membership::where('member_id', $member->id)->exists();
        if ($hasMembershipRecord) {
            $hasActiveMembership = Membership::where('member_id', $member->id)
                ->where('status', 'active')
                ->whereDate('end_date', '>=', now()->toDateString())
                ->exists();

            if (! $hasActiveMembership) {
                throw new QuotaExceededException('Masa aktif membership gym Anda telah berakhir. Harap perpanjang membership terlebih dahulu.');
            }
        }

        // 3. Locked PT validation: member cannot switch trainer when quota/profile/verified payment has an assigned trainer
        $assignedTrainerId = $quota->trainer_id ?? $member->memberProfile?->trainer_id;
        if ($assignedTrainerId === null) {
            $assignedTrainerId = Payment::where('member_id', $member->id)
                ->where('status', 'verified')
                ->where(function ($q) use ($quota) {
                    $q->where('pt_package_id', $quota->pt_package_id)
                        ->orWhere('package_id', $quota->pt_package_id)
                        ->orWhere('payment_type', 'pt_package')
                        ->orWhere('package_type', 'pt_package');
                })
                ->whereNotNull('trainer_id')
                ->latest()
                ->value('trainer_id');
        }

        if ($assignedTrainerId !== null && (int) $trainer->id !== (int) $assignedTrainerId) {
            throw new PtBookingException('Anda tidak dapat mengganti Personal Trainer saat booking. Pergantian Personal Trainer hanya dapat dilakukan oleh Admin.');
        }

        // 4. Trainer Shift validation
        $this->validateTrainerShift($trainer, $timeShort);

        // 3. Trainer slot conflict check
        $trainerQuery = PtSession::where('trainer_id', $trainer->id)
            ->whereDate('session_date', $sessionDate->toDateString())
            ->where('start_time', $startTime)
            ->where('status', '!=', PtSessionStatus::Cancelled->value);

        if ($ignoreSession) {
            $trainerQuery->where('id', '!=', $ignoreSession->id);
        }

        if ($trainerQuery->lockForUpdate()->exists()) {
            throw new SlotUnavailableException('Slot pelatih pada jam tersebut sudah terisi.');
        }

        // 4. Member conflict check
        $memberQuery = PtSession::where('member_id', $member->id)
            ->whereDate('session_date', $sessionDate->toDateString())
            ->where('start_time', $startTime)
            ->where('status', '!=', PtSessionStatus::Cancelled->value);

        if ($ignoreSession) {
            $memberQuery->where('id', '!=', $ignoreSession->id);
        }

        if ($memberQuery->lockForUpdate()->exists()) {
            throw new SlotUnavailableException('Anda sudah memiliki sesi yang dijadwalkan pada jam tersebut.');
        }

        return $quota;
    }

    /**
     * Memvalidasi apakah jam yang dipilih berada dalam shift bertugas pelatih.
     *
     * @throws SlotUnavailableException
     */
    public function validateTrainerShift(User $trainer, string $timeShort): void
    {
        $trainerShift = $trainer->shift ?? 'pagi';
        $morningSlots = self::SHIFT_PAGI_SLOTS;
        $afternoonSlots = self::SHIFT_SORE_SLOTS;

        if ($trainerShift === 'pagi' && ! in_array($timeShort, $morningSlots, true)) {
            throw new SlotUnavailableException('Jam yang dipilih berada di luar jam shift bertugas pelatih (Shift Pagi: 06:00 – 14:00 WIB).');
        } elseif ($trainerShift === 'sore' && ! in_array($timeShort, $afternoonSlots, true)) {
            throw new SlotUnavailableException('Jam yang dipilih berada di luar jam shift bertugas pelatih (Shift Sore: 14:00 – 22:00 WIB).');
        } elseif ($trainerShift === 'fleksibel' && ! in_array($timeShort, array_merge($morningSlots, $afternoonSlots), true)) {
            throw new SlotUnavailableException('Jam yang dipilih berada di luar jam operasional sesi PT (06:00 – 22:00 WIB).');
        }
    }

    /**
     * Membuat booking sesi baru dalam transaksi database dengan pessimistic lock.
     *
     * @throws QuotaExceededException|SlotUnavailableException
     */
    public function createBooking(User $member, array $data): PtSession
    {
        return DB::transaction(function () use ($member, $data) {
            $trainer = User::findOrFail($data['trainer_id']);
            $sessionDate = Carbon::parse($data['session_date']);
            $startTime = substr($data['start_time'], 0, 5).':00';

            $quota = $this->validateBooking($member, $trainer, $sessionDate, $startTime);

            $durationMinutes = (int) config('pt_booking.session_duration_minutes', 60);
            $endTime = Carbon::parse($startTime)->addMinutes($durationMinutes)->toTimeString();

            $quota->increment('used_sessions');
            $quota->decrement('remaining_sessions');

            $sessionPrice = (float) ($quota->ptPackage?->price ? ($quota->ptPackage->price / max(1, $quota->total_sessions)) : 250000);

            $session = PtSession::create([
                'member_pt_quota_id' => $quota->id,
                'member_id' => $member->id,
                'trainer_id' => $trainer->id,
                'session_date' => $sessionDate->toDateString(),
                'start_time' => $startTime,
                'end_time' => $endTime,
                'status' => PtSessionStatus::Pending,
                'trainer_revenue' => round($sessionPrice * 0.70, 2),
            ]);

            $session->loadMissing(['member', 'trainer']);
            $trainer->notify(new NewSessionRequestedNotification($session));

            return $session;
        });
    }

    /**
     * Memeriksa apakah sesi masih dalam batas waktu untuk diubah/dibatalkan (>= 4 jam).
     */
    public function canChange(PtSession $session): bool
    {
        return $session->can_be_changed;
    }

    /**
     * Mengonfirmasi sesi PT dan mengirimkan notifikasi ke member.
     */
    public function confirm(PtSession $session, ?User $confirmedBy = null): PtSession
    {
        return DB::transaction(function () use ($session, $confirmedBy) {
            $lockedSession = PtSession::where('id', $session->id)->lockForUpdate()->firstOrFail();

            if ($lockedSession->status === PtSessionStatus::Pending) {
                $lockedSession->update([
                    'status' => PtSessionStatus::Confirmed,
                ]);

                $lockedSession->loadMissing(['member', 'trainer']);
                $lockedSession->member?->notify(new SessionConfirmedNotification($lockedSession, $confirmedBy));
            }

            return $lockedSession->fresh();
        });
    }

    /**
     * Mengubah jadwal sesi (reschedule) dalam transaksi database.
     *
     * @throws ChangeDeadlinePassedException|SlotUnavailableException
     */
    public function reschedule(PtSession $session, array $data): PtSession
    {
        return DB::transaction(function () use ($session, $data) {
            $lockedSession = PtSession::where('id', $session->id)->lockForUpdate()->firstOrFail();

            if (! $this->canChange($lockedSession)) {
                throw new ChangeDeadlinePassedException;
            }

            $sessionDate = Carbon::parse($data['session_date']);
            $startTime = substr($data['start_time'], 0, 5).':00';
            $sessionDateTime = Carbon::parse($sessionDate->toDateString().' '.substr($startTime, 0, 5));

            $minNoticeHours = (int) config('pt_booking.min_booking_notice_hours', 24);
            if ($sessionDateTime->lessThan(now()->addHours($minNoticeHours))) {
                throw new SlotUnavailableException("Jadwal baru sesi PT minimal dilakukan 1 hari ({$minNoticeHours} jam) sebelum jadwal sesi.");
            }

            // Trainer check
            $trainerBusy = PtSession::where('trainer_id', $lockedSession->trainer_id)
                ->whereDate('session_date', $sessionDate->toDateString())
                ->where('start_time', $startTime)
                ->where('status', '!=', PtSessionStatus::Cancelled->value)
                ->where('id', '!=', $lockedSession->id)
                ->lockForUpdate()
                ->exists();

            if ($trainerBusy) {
                throw new SlotUnavailableException('Slot pelatih pada jam tersebut sudah terisi.');
            }

            // Member check
            $memberBusy = PtSession::where('member_id', $lockedSession->member_id)
                ->whereDate('session_date', $sessionDate->toDateString())
                ->where('start_time', $startTime)
                ->where('status', '!=', PtSessionStatus::Cancelled->value)
                ->where('id', '!=', $lockedSession->id)
                ->lockForUpdate()
                ->exists();

            if ($memberBusy) {
                throw new SlotUnavailableException('Anda sudah memiliki sesi yang dijadwalkan pada jam tersebut.');
            }

            $durationMinutes = (int) config('pt_booking.session_duration_minutes', 60);
            $endTime = Carbon::parse($startTime)->addMinutes($durationMinutes)->toTimeString();

            $lockedSession->update([
                'session_date' => $sessionDate->toDateString(),
                'start_time' => $startTime,
                'end_time' => $endTime,
                'status' => PtSessionStatus::Pending,
            ]);

            return $lockedSession->fresh();
        });
    }

    /**
     * Membatalkan sesi dan mengembalikan kuota aktif serta mengirimkan notifikasi.
     *
     * @throws ChangeDeadlinePassedException
     */
    public function cancel(
        PtSession $session,
        ?string $reason = null,
        ?User $cancelledBy = null,
        bool $enforceDeadline = true
    ): PtSession {
        return DB::transaction(function () use ($session, $reason, $cancelledBy, $enforceDeadline) {
            $lockedSession = PtSession::where('id', $session->id)->lockForUpdate()->firstOrFail();

            if ($enforceDeadline && ! $this->canChange($lockedSession)) {
                throw new ChangeDeadlinePassedException;
            }

            $lockedSession->update([
                'status' => PtSessionStatus::Cancelled,
            ]);

            $quota = MemberPtQuota::where('id', $lockedSession->member_pt_quota_id)
                ->lockForUpdate()
                ->first();

            if ($quota) {
                $quota->decrement('used_sessions');
                $quota->increment('remaining_sessions');
            }

            $lockedSession->loadMissing(['member', 'trainer']);

            if ($cancelledBy && $cancelledBy->id === $lockedSession->member_id) {
                $lockedSession->trainer?->notify(new SessionCancelledNotification($lockedSession, $reason, $cancelledBy));
            } else {
                $lockedSession->member?->notify(new SessionCancelledNotification($lockedSession, $reason, $cancelledBy));
            }

            return $lockedSession->fresh();
        });
    }

    /**
     * Membatalkan otomatis sesi-sesi yang masih berstatus 'pending' jika telah melewati
     * batas konfirmasi (H-12 jam sebelum jadwal sesi atau sudah lewat waktu).
     * Kuota sesi yang sebelumnya terpakai akan dikembalikan ke member.
     *
     * @return int Jumlah sesi yang berhasil dibatalkan
     */
    public function cancelExpiredPendingSessions(?int $memberId = null): int
    {
        $cutoffHours = (int) config('pt_booking.auto_cancel_pending_hours_before', 12);
        $threshold = now()->addHours($cutoffHours);

        $query = PtSession::query()
            ->where('status', PtSessionStatus::Pending->value)
            ->where('session_date', '<=', $threshold->toDateString());

        if ($memberId) {
            $query->where('member_id', $memberId);
        }

        $candidates = $query->get();
        $cancelledCount = 0;

        foreach ($candidates as $candidate) {
            $startsAt = $candidate->starts_at;
            if ($startsAt && $startsAt->lessThanOrEqualTo($threshold)) {
                DB::transaction(function () use ($candidate, &$cancelledCount) {
                    $lockedSession = PtSession::where('id', $candidate->id)
                        ->where('status', PtSessionStatus::Pending->value)
                        ->lockForUpdate()
                        ->first();

                    if (! $lockedSession) {
                        return;
                    }

                    $lockedSession->update([
                        'status' => PtSessionStatus::Cancelled,
                    ]);

                    $quota = MemberPtQuota::where('id', $lockedSession->member_pt_quota_id)
                        ->lockForUpdate()
                        ->first();

                    if ($quota) {
                        $quota->decrement('used_sessions');
                        $quota->increment('remaining_sessions');
                    }

                    $lockedSession->loadMissing(['member', 'trainer']);
                    $lockedSession->member?->notify(new SessionCancelledNotification(
                        $lockedSession,
                        'Batas waktu konfirmasi sesi telah berakhir',
                        null
                    ));

                    $cancelledCount++;
                });
            }
        }

        return $cancelledCount;
    }

    /**
     * Otomatis menandai sesi-sesi terkonfirmasi yang jadwalnya telah terlewati (end_time telah lewat)
     * menjadi berstatus 'completed' (Selesai).
     *
     * @param  int|null  $trainerId  Opsional, batasi pengecekan untuk trainer tertentu
     * @param  int|null  $memberId  Opsional, batasi pengecekan untuk member tertentu
     * @return int Jumlah sesi yang berhasil diperbarui
     */
    public function completePastConfirmedSessions(?int $trainerId = null, ?int $memberId = null): int
    {
        $now = now('Asia/Jakarta');
        $today = $now->toDateString();
        $currentTime = $now->toTimeString();

        $query = PtSession::query()
            ->whereIn('status', [PtSessionStatus::Confirmed->value, PtSessionStatus::Scheduled->value])
            ->where(function ($q) use ($today, $currentTime) {
                $q->where('session_date', '<', $today)
                    ->orWhere(function ($sub) use ($today, $currentTime) {
                        $sub->where('session_date', $today)
                            ->where('end_time', '<=', $currentTime);
                    });
            });

        if ($trainerId) {
            $query->where('trainer_id', $trainerId);
        }

        if ($memberId) {
            $query->where('member_id', $memberId);
        }

        $candidates = $query->get();
        $completedCount = 0;

        foreach ($candidates as $candidate) {
            DB::transaction(function () use ($candidate, $now, &$completedCount) {
                $lockedSession = PtSession::where('id', $candidate->id)
                    ->whereIn('status', [PtSessionStatus::Confirmed->value, PtSessionStatus::Scheduled->value])
                    ->lockForUpdate()
                    ->first();

                if (! $lockedSession) {
                    return;
                }

                $rate = $lockedSession->trainer?->trainerProfile?->commission_rate
                    ?? (int) config('pt_booking.default_commission_rate', 60000);

                $earnings = ($lockedSession->trainer_earnings && $lockedSession->trainer_earnings > 0)
                    ? (int) $lockedSession->trainer_earnings
                    : $rate;

                $lockedSession->update([
                    'status' => PtSessionStatus::Completed,
                    'completed_at' => $lockedSession->ends_at ?? $now,
                    'trainer_earnings' => $earnings,
                    'trainer_revenue' => $lockedSession->trainer_revenue ?? $earnings,
                ]);

                $completedCount++;
            });
        }

        return $completedCount;
    }
}
