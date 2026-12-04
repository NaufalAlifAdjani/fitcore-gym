<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckInRequest;
use App\Models\CheckIn;
use App\Models\MemberProfile;
use App\Models\QrToken;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CheckInController extends Controller
{
    /** Minimum minutes between successive check-ins for the same member. */
    private const COOLDOWN_MINUTES = 10;

    /**
     * Display the QR scanner page (admin/staff only — enforced by route middleware).
     */
    public function index(): View
    {
        $today = now('Asia/Jakarta')->toDateString();

        $todayCheckIns = CheckIn::with([
            'member:id,name,email,avatar',
            'member.memberProfile:id,user_id,member_code',
            'membership.package:id,name',
            'checkedBy:id,name',
        ])
            ->whereDate('check_in_date', $today)
            ->latest('checked_in_at')
            ->get();

        return view('admin.checkin', compact('todayCheckIns'));
    }

    /**
     * Process a QR code or manual check-in request (by dynamic QR token, member code, or email).
     * All validation logic is performed on the backend.
     * Returns a structured JSON response for the frontend scanner.
     */
    public function store(CheckInRequest $request): JsonResponse
    {
        $rawInput = trim((string) $request->validated()['qr_token']);

        // ── A. Validate Temporary QR Token or Manual Member Identifier ──────
        // Use a DB transaction with a row-level lock to prevent race conditions
        // where two simultaneous requests both see the token as unused.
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

                // ── B. Load member ──────────────────────────────────────────
                $member = $qrToken->member()->with([
                    'memberProfile',
                    'memberships.package',
                    'memberships.payment',
                    'memberships.payments',
                ])->first();
            } else {
                $member = $this->findMemberByManualInput($rawInput);
                $checkInMethod = 'manual';

                if (! $member) {
                    return response()->json([
                        'success' => false,
                        'message' => 'QR Code tidak valid atau tidak terdaftar.',
                    ], 404);
                }
            }

            if (! $member) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data member tidak ditemukan.',
                ], 404);
            }

            // ── Validate Profile Photo ────────────────────────────────────────
            if (! $member->hasProfilePhoto()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Member belum melengkapi foto profil. Harap lengkapi foto profil terlebih dahulu sebelum melakukan check-in.',
                ], 422);
            }

            $today = now('Asia/Jakarta');

            $activeMembership = $member->memberships()
                ->where('status', 'active')
                ->where('start_date', '<=', $today->toDateString())
                ->where('end_date', '>=', $today->toDateString())
                ->where(function ($query) {
                    $query->whereHas('payment', fn ($q) => $q->where('status', 'verified'))
                        ->orWhereHas('payments', fn ($q) => $q->where('status', 'verified'));
                })
                ->first();

            if (! $activeMembership) {
                $anyMembership = $member->memberships()->latest()->first();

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

            // ── C. Cooldown check (10-minute minimum between check-ins) ───────
            $lastCheckIn = CheckIn::where('member_id', $member->id)
                ->latest('checked_in_at')
                ->first();

            if ($lastCheckIn) {
                $minutesSinceLast = (int) $lastCheckIn->checked_in_at->diffInMinutes($today);

                if ($minutesSinceLast < self::COOLDOWN_MINUTES) {
                    $waitMinutes = self::COOLDOWN_MINUTES - $minutesSinceLast;

                    return response()->json([
                        'success' => false,
                        'message' => "Member baru saja check-in. Mohon tunggu {$waitMinutes} menit lagi sebelum check-in berikutnya.",
                    ], 429);
                }
            }

            // ── D. Mark token as used (inside the same transaction + lock) ───
            if ($qrToken) {
                $qrToken->update(['used_at' => $today]);
            }

            // ── E. Save check-in record ───────────────────────────────────────
            $memberProfile = $member->memberProfile;
            $todayDate = $today->toDateString();

            CheckIn::create([
                'member_id' => $member->id,
                'membership_id' => $activeMembership->id,
                'check_in_date' => $todayDate,
                'checked_in_at' => $today,
                'method' => $checkInMethod,
                'checked_by' => $request->user()->id,
            ]);

            // ── F. Build success response ─────────────────────────────────────
            $memberCode = $memberProfile?->member_code ?? ('MBR-'.str_pad((string) $member->id, 5, '0', STR_PAD_LEFT));
            $operatorName = $request->user()?->name ?? 'Admin';
            $packageName = $activeMembership->package?->name ?? 'Membership FitCore';
            $validUntil = $activeMembership->end_date->locale('id')->translatedFormat('d F Y');
            $checkedInTime = $today->format('H:i');

            return response()->json([
                'success' => true,
                'message' => 'Check-in berhasil!',
                'method' => $checkInMethod,
                'member_name' => $member->name,
                'member_code' => $memberCode,
                'member_avatar' => $member->avatar_url,
                'membership' => $packageName,
                'valid_until' => $validUntil,
                'checked_in_at' => $checkedInTime,
                'checked_by_name' => $operatorName,
            ]);
        });

        return $result;
    }

    /**
     * Resolve a member from manual check-in input (member_code or email).
     */
    private function findMemberByManualInput(string $rawInput): ?User
    {
        $normalized = trim((string) preg_replace('/^id\s*:\s*/i', '', $rawInput));

        if ($normalized === '') {
            return null;
        }

        $candidates = array_values(array_unique(array_filter([
            $normalized,
            str_starts_with($normalized, '#') ? ltrim($normalized, '#') : '#'.$normalized,
        ])));

        $profile = MemberProfile::query()
            ->whereHas('user', fn ($q) => $q->where('role', 'member'))
            ->where(function ($query) use ($candidates) {
                foreach ($candidates as $candidate) {
                    $query->orWhereRaw('LOWER(member_code) = ?', [mb_strtolower($candidate)]);
                }
            })
            ->first();

        $relations = [
            'memberProfile',
            'memberships.package',
            'memberships.payment',
            'memberships.payments',
        ];

        if ($profile) {
            return User::with($relations)->find($profile->user_id);
        }

        if (str_contains($normalized, '@')) {
            return User::query()
                ->where('role', 'member')
                ->whereRaw('LOWER(email) = ?', [mb_strtolower($normalized)])
                ->with($relations)
                ->first();
        }

        return null;
    }
}
