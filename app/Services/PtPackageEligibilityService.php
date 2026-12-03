<?php

namespace App\Services;

use App\Models\Membership;
use App\Models\PtPackage;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;

class PtPackageEligibilityService
{
    public const TIMEZONE = 'Asia/Jakarta';

    /**
     * Evaluate active verified membership status and contiguous remaining days (inclusive) in Asia/Jakarta.
     *
     * @return array{activeMembership: ?Membership, remainingDays: int, effectiveEndDate: ?CarbonImmutable}
     */
    public function getMembershipStatus(User $user): array
    {
        $today = CarbonImmutable::now(self::TIMEZONE)->startOfDay();

        $memberships = $user->memberships()
            ->where('status', 'active')
            ->whereDate('end_date', '>=', $today->toDateString())
            ->where(function (Builder $query): void {
                $query->whereDoesntHave('payments', function (Builder $sub): void {
                    $sub->where(function (Builder $typeQ): void {
                        $typeQ->where('payment_type', 'membership')
                            ->orWhere('package_type', 'membership');
                    });
                })->orWhereHas('payments', function (Builder $sub): void {
                    $sub->where(function (Builder $typeQ): void {
                        $typeQ->where('payment_type', 'membership')
                            ->orWhere('package_type', 'membership');
                    })->where('status', 'verified');
                });
            })
            ->with('package')
            ->orderBy('start_date')
            ->orderBy('end_date')
            ->get();

        $currentMembership = null;
        $currentIndex = null;

        foreach ($memberships as $index => $membership) {
            $startDate = CarbonImmutable::parse($membership->start_date, self::TIMEZONE)->startOfDay();
            $endDate = CarbonImmutable::parse($membership->end_date, self::TIMEZONE)->startOfDay();

            if ($startDate->lte($today) && $endDate->gte($today)) {
                $currentMembership = $membership;
                $currentIndex = $index;
                break;
            }
        }

        if (! $currentMembership || $currentIndex === null) {
            return [
                'activeMembership' => null,
                'remainingDays' => 0,
                'effectiveEndDate' => null,
            ];
        }

        $effectiveEndDate = CarbonImmutable::parse($currentMembership->end_date, self::TIMEZONE)->startOfDay();

        // Include contiguous renewal memberships chained without gap after the current period.
        foreach ($memberships->slice($currentIndex + 1) as $nextMembership) {
            $nextStart = CarbonImmutable::parse($nextMembership->start_date, self::TIMEZONE)->startOfDay();
            $nextEnd = CarbonImmutable::parse($nextMembership->end_date, self::TIMEZONE)->startOfDay();

            if ($nextStart->gt($effectiveEndDate->addDay())) {
                break;
            }

            if ($nextEnd->gt($effectiveEndDate)) {
                $effectiveEndDate = $nextEnd;
            }
        }

        $remainingDays = max(0, (int) $today->diffInDays($effectiveEndDate) + 1);

        return [
            'activeMembership' => $currentMembership,
            'remainingDays' => $remainingDays,
            'effectiveEndDate' => $effectiveEndDate,
        ];
    }

    /**
     * Determine whether a PT package is eligible for purchase under the given membership status.
     *
     * @param  array{activeMembership: ?Membership, remainingDays: int, effectiveEndDate: ?CarbonImmutable}  $membershipStatus
     * @return array{eligible: bool, reason: ?string, required_days: int, remaining_days: int}
     */
    public function evaluatePackage(PtPackage $package, array $membershipStatus): array
    {
        $activeMembership = $membershipStatus['activeMembership'];
        $remainingDays = (int) $membershipStatus['remainingDays'];
        $validityDays = max(1, (int) $package->validity_days);

        if (! $activeMembership || $remainingDays <= 0) {
            return [
                'eligible' => false,
                'reason' => "Pembelian gagal. Anda belum memiliki membership aktif. Paket {$package->name} (masa aktif {$validityDays} hari) hanya dapat dibeli oleh member dengan membership aktif.",
                'required_days' => $validityDays,
                'remaining_days' => 0,
            ];
        }

        if ($validityDays > $remainingDays) {
            return [
                'eligible' => false,
                'reason' => "Pembelian gagal. Sisa masa aktif membership Anda ({$remainingDays} hari) kurang dari masa aktif paket {$package->name} ({$validityDays} hari). Harap perpanjang atau upgrade membership terlebih dahulu.",
                'required_days' => $validityDays,
                'remaining_days' => $remainingDays,
            ];
        }

        return [
            'eligible' => true,
            'reason' => null,
            'required_days' => $validityDays,
            'remaining_days' => $remainingDays,
        ];
    }
}

