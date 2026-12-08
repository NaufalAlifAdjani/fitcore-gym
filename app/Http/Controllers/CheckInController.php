<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckInRequest;
use App\Models\CheckIn;
use App\Models\MemberProfile;
use App\Models\QrToken;
use App\Models\User;
use App\Services\AdminActivityLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CheckInController extends Controller
{
    /** Minimum minutes between successive check-ins for the same user. */
    private const COOLDOWN_MINUTES = 10;

    /**
     * Display the QR scanner page (Owner & Admin only — enforced by route gate).
     */
    public function index(): View
    {
        $today = now('Asia/Jakarta')->toDateString();

        $todayCheckIns = CheckIn::with([
            'member:id,name,email,avatar,role,shift',
            'member.memberProfile:id,user_id,member_code',
            'member.trainerProfile:id,user_id,specialization,status',
            'membership.package:id,name',
            'checkedBy:id,name',
        ])
            ->whereDate('check_in_date', $today)
            ->latest('checked_in_at')
            ->get();

        return view('admin.checkin', compact('todayCheckIns'));
    }

    /**
     * Process a QR code or manual check-in request for Member or Trainer.
     */
    public function store(CheckInRequest $request): JsonResponse
    {
        $rawInput = trim((string) $request->validated()['qr_token']);

        $result = DB::transaction(function () use ($rawInput, $request) {
            /** @var QrToken|null $qrToken */
            $qrToken = QrToken::where('token', $rawInput)->lockForUpdate()->first();
            $checkInMethod = 'qr_code';

            if ($qrToken) {
                if ($qrToken->isExpired()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'QR Code sudah kedaluwarsa. Minta member untuk menampilkan QR baru.',
                    ], 422);
                }

                if ($qrToken->isUsed()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'QR Code sudah digunakan. Minta member untuk menampilkan QR baru.',
                    ], 422);
                }

                $user = $qrToken->member()->with([
                    'memberProfile',
                    'trainerProfile',
                    'memberships.package',
                    'memberships.payment',
                    'memberships.payments',
                ])->first();
            } else {
                $user = $this->findUserByManualInput($rawInput);
                $checkInMethod = 'manual';

                if (! $user) {
                    return response()->json([
                        'success' => false,
                        'message' => 'QR Code tidak valid atau tidak terdaftar.',
                    ], 404);
                }
            }

            if (! $user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data pengguna tidak ditemukan.',
                ], 404);
            }

            $today = now('Asia/Jakarta');

            // ── Trainer Check-In Branch ──────────────────────────────────────
            if ($user->isTrainer()) {
                return $this->processTrainerCheckIn($user, $qrToken, $checkInMethod, $request, $today);
            }

            // ── Member Check-In Branch ───────────────────────────────────────
            if (! $user->hasProfilePhoto()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Member belum melengkapi foto profil. Harap lengkapi foto profil terlebih dahulu sebelum melakukan check-in.',
                ], 422);
            }

            $activeMembership = $user->memberships()
                ->where('status', 'active')
                ->where('start_date', '<=', $today->toDateString())
                ->where('end_date', '>=', $today->toDateString())
                ->where(function ($query): void {
                    $query->whereHas('payment', fn ($q) => $q->where('status', 'verified'))
                        ->orWhereHas('payments', fn ($q) => $q->where('status', 'verified'));
                })
                ->first();

            if (! $activeMembership) {
                $anyMembership = $user->memberships()->latest()->first();

                if (! $anyMembership) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Member belum memiliki membership aktif.',
                    ], 422);
                }

                if ($anyMembership->status === 'expired' || $today->toDateString() > $anyMembership->end_date->toDateString()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Membership member sudah berakhir.',
                    ], 422);
                }

                return response()->json([
                    'success' => false,
                    'message' => 'Membership member belum aktif atau pembayaran belum diverifikasi.',
                ], 422);
            }

            $cooldownResponse = $this->checkCooldown($user, $today, 'Member');
            if ($cooldownResponse !== null) {
                return $cooldownResponse;
            }

            if ($qrToken) {
                $qrToken->update(['used_at' => $today]);
            }

            $memberProfile = $user->memberProfile;
            $todayDate = $today->toDateString();

            $checkIn = CheckIn::create([
                'member_id' => $user->id,
                'membership_id' => $activeMembership->id,
                'visitor_type' => 'member',
                'check_in_date' => $todayDate,
                'checked_in_at' => $today,
                'method' => $checkInMethod,
                'checked_by' => $request->user()->id,
            ]);

            AdminActivityLogger::log(
                $request->user(),
                'checkin_member',
                'checkin',
                "Memproses check-in member {$user->name} (".($checkInMethod === 'qr_code' ? 'QR' : 'Manual').').',
                $checkIn,
                ['member_id' => $user->id, 'method' => $checkInMethod],
                $request,
            );

            $memberCode = $memberProfile?->member_code ?? ('MBR-'.str_pad((string) $user->id, 5, '0', STR_PAD_LEFT));
            $operatorName = $request->user()?->name ?? 'Admin';
            $packageName = $activeMembership->package?->name ?? 'Membership FitCore';
            $validUntil = $activeMembership->end_date->locale('id')->translatedFormat('d F Y');
            $checkedInTime = $today->format('H:i');

            return response()->json([
                'success' => true,
                'message' => 'Check-in berhasil!',
                'visitor_type' => 'member',
                'method' => $checkInMethod,
                'member_name' => $user->name,
                'member_code' => $memberCode,
                'member_avatar' => $user->avatar_url,
                'membership' => $packageName,
                'valid_until' => $validUntil,
                'checked_in_at' => $checkedInTime,
                'checked_by_name' => $operatorName,
            ]);
        });

        return $result;
    }

    /**
     * Handle check-in validation & persistence for a Personal Trainer.
     */
    private function processTrainerCheckIn(
        User $trainer,
        ?QrToken $qrToken,
        string $checkInMethod,
        CheckInRequest $request,
        Carbon $today
    ): JsonResponse {
        if ($trainer->isTrainerInactive()) {
            return response()->json([
                'success' => false,
                'message' => 'Akun Personal Trainer sedang nonaktif dan tidak dapat melakukan check-in.',
            ], 422);
        }

        $cooldownResponse = $this->checkCooldown($trainer, $today, 'Trainer');
        if ($cooldownResponse !== null) {
            return $cooldownResponse;
        }

        if ($qrToken) {
            $qrToken->update(['used_at' => $today]);
        }

        $checkIn = CheckIn::create([
            'member_id' => $trainer->id,
            'membership_id' => null,
            'visitor_type' => 'trainer',
            'check_in_date' => $today->toDateString(),
            'checked_in_at' => $today,
            'method' => $checkInMethod,
            'checked_by' => $request->user()->id,
        ]);

        AdminActivityLogger::log(
            $request->user(),
            'checkin_trainer',
            'checkin',
            "Memproses check-in trainer {$trainer->name} ({$trainer->trainerCode()}).",
            $checkIn,
            ['trainer_id' => $trainer->id, 'method' => $checkInMethod],
            $request,
        );

        $shiftLabel = $trainer->getWorkingScheduleSummary()['periods_label'] ?? ucfirst((string) ($trainer->shift ?? 'pagi'));

        return response()->json([
            'success' => true,
            'message' => 'Check-in Personal Trainer berhasil!',
            'visitor_type' => 'trainer',
            'method' => $checkInMethod,
            'member_name' => $trainer->name,
            'member_code' => $trainer->trainerCode(),
            'member_avatar' => $trainer->avatar_url,
            'membership' => 'Personal Trainer • '.$shiftLabel,
            'valid_until' => 'Aktif',
            'checked_in_at' => $today->format('H:i'),
            'checked_by_name' => $request->user()?->name ?? 'Admin',
        ]);
    }

    /**
     * Check minimum cooldown period between check-ins for the same user.
     */
    private function checkCooldown(User $user, Carbon $today, string $label): ?JsonResponse
    {
        $lastCheckIn = CheckIn::where('member_id', $user->id)
            ->latest('checked_in_at')
            ->first();

        if ($lastCheckIn) {
            $minutesSinceLast = (int) $lastCheckIn->checked_in_at->diffInMinutes($today);

            if ($minutesSinceLast < self::COOLDOWN_MINUTES) {
                $waitMinutes = self::COOLDOWN_MINUTES - $minutesSinceLast;

                return response()->json([
                    'success' => false,
                    'message' => "{$label} baru saja check-in. Mohon tunggu {$waitMinutes} menit lagi sebelum check-in berikutnya.",
                ], 429);
            }
        }

        return null;
    }

    /**
     * Resolve a Member or Trainer from manual check-in input (member_code, trainer code TRN-XXXXX, or email).
     */
    private function findUserByManualInput(string $rawInput): ?User
    {
        $normalized = trim((string) preg_replace('/^id\s*:\s*/i', '', $rawInput));

        if ($normalized === '') {
            return null;
        }

        $relations = [
            'memberProfile',
            'trainerProfile',
            'memberships.package',
            'memberships.payment',
            'memberships.payments',
        ];

        // 1. Check Trainer Code pattern (TRN-00012 or #TRN-00012)
        if (preg_match('/^#?trn-(\d+)$/i', $normalized, $matches) === 1) {
            $trainerId = (int) $matches[1];

            return User::query()
                ->where('role', 'trainer')
                ->whereKey($trainerId)
                ->with($relations)
                ->first();
        }

        // 2. Check Member Code
        $candidates = array_values(array_unique(array_filter([
            $normalized,
            str_starts_with($normalized, '#') ? ltrim($normalized, '#') : '#'.$normalized,
        ])));

        $profile = MemberProfile::query()
            ->whereHas('user', fn ($q) => $q->where('role', 'member'))
            ->where(function ($query) use ($candidates): void {
                foreach ($candidates as $candidate) {
                    $query->orWhereRaw('LOWER(member_code) = ?', [mb_strtolower($candidate)]);
                }
            })
            ->first();

        if ($profile) {
            return User::with($relations)->find($profile->user_id);
        }

        // 3. Check Email (Member or Trainer)
        if (str_contains($normalized, '@')) {
            return User::query()
                ->whereIn('role', ['member', 'trainer'])
                ->whereRaw('LOWER(email) = ?', [mb_strtolower($normalized)])
                ->with($relations)
                ->first();
        }

        return null;
    }
}
