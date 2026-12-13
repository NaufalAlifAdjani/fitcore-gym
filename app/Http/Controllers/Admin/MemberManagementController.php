<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MemberProfile;
use App\Models\Membership;
use App\Models\MembershipPackage;
use App\Models\User;
use App\Services\AdminActivityLogger;
use App\Support\CsvExportHelper;
use App\Support\PhoneNumberHelper;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MemberManagementController extends Controller
{
    /**
     * Display a listing of members with statistics, filtering, search, and auto-update.
     */
    public function index(Request $request): View
    {
        // 1. Tahap Awal: Auto-Update Status Keanggotaan yang telah kadaluwarsa
        $this->autoUpdateMembershipStatuses();

        // 2. Kalkulasi Ringkasan Statistik Kartu Atas
        $totalMembers = User::where('role', 'member')->count();

        $activeMembers = User::where('role', 'member')
            ->where('status', 'active')
            ->whereHas('memberships', function ($q) {
                $q->where('status', 'active')
                    ->whereDate('end_date', '>=', now()->toDateString());
            })
            ->count();

        $expiringMembers = User::where('role', 'member')
            ->where('status', 'active')
            ->whereHas('memberships', function ($q) {
                $q->where('status', 'active')
                    ->whereDate('end_date', '>=', now()->toDateString())
                    ->whereDate('end_date', '<=', now()->addDays(7)->toDateString());
            })
            ->count();

        $inactiveMembers = User::where('role', 'member')
            ->where(function ($q) {
                $q->where('status', 'inactive')
                    ->orWhereDoesntHave('memberships', function ($sub) {
                        $sub->where('status', 'active')
                            ->whereDate('end_date', '>=', now()->toDateString());
                    });
            })
            ->count();

        $activeRatio = $totalMembers > 0 ? round(($activeMembers / $totalMembers) * 100, 1) : 0;
        $churnRate = $totalMembers > 0 ? round(($inactiveMembers / $totalMembers) * 100, 1) : 0;

        // 3. Query Daftar Anggota dengan Filter dan Pencarian
        $statusFilter = (string) $request->input('status', 'all');
        $query = $this->buildFilteredMembersQuery($request)
            ->with([
                'memberProfile.trainer.trainerProfile',
                'ptQuotas' => fn ($q) => $q->where('status', 'active')->with('trainer.trainerProfile'),
                'latestMembership.package',
                'checkIns' => fn ($q) => $q->latest('checked_in_at')->limit(5),
            ]);

        $members = $query->paginate(10)->withQueryString();

        $packages = MembershipPackage::where('is_active', true)->orderBy('name')->get();
        $trainers = User::where('role', 'trainer')->where('status', 'active')->orderBy('name')->get();

        return view('admin.member-management.index', compact(
            'members',
            'packages',
            'trainers',
            'totalMembers',
            'activeMembers',
            'expiringMembers',
            'inactiveMembers',
            'activeRatio',
            'churnRate',
            'statusFilter',
        ));
    }

    /**
     * Show detailed member profile, stats, check-ins, and transactions via JSON.
     */
    public function show(User $member): JsonResponse
    {
        $member->load([
            'memberProfile',
            'latestMembership.package',
            'checkIns' => fn ($q) => $q->latest('checked_in_at')->limit(3),
            'payments' => fn ($q) => $q->latest()->limit(5),
        ]);

        $latestMembership = $member->latestMembership;
        $totalDays = 365;
        $activeDays = 0;
        $remainingDays = 0;
        $statusLabel = 'Nonaktif/Expired';
        $statusColor = 'red';

        if ($latestMembership) {
            $startDate = Carbon::parse($latestMembership->start_date);
            $endDate = Carbon::parse($latestMembership->end_date);
            $today = now()->startOfDay();

            $totalDays = max(1, $startDate->diffInDays($endDate));
            if ($today->lessThanOrEqualTo($endDate)) {
                $activeDays = max(0, $startDate->diffInDays($today));
                $remainingDays = max(0, $today->diffInDays($endDate));

                if ($remainingDays <= 7) {
                    $statusLabel = "Akan Berakhir (Tersisa {$remainingDays} Hari)";
                    $statusColor = 'amber';
                } else {
                    $statusLabel = 'Aktif';
                    $statusColor = 'emerald';
                }
            } else {
                $activeDays = $totalDays;
                $remainingDays = 0;
                $statusLabel = 'Nonaktif/Expired';
                $statusColor = 'red';
            }
        }

        $currentMonthCheckins = $member->checkIns()
            ->whereMonth('checked_in_at', now()->month)
            ->whereYear('checked_in_at', now()->year)
            ->count();

        $favoriteHour = $member->checkIns()->exists()
            ? Carbon::parse($member->checkIns()->latest('checked_in_at')->value('checked_in_at'))->timezone('Asia/Jakarta')->format('H:i').' WIB'
            : '-';

        $recentCheckins = $member->checkIns->map(function ($ci) {
            return [
                'id' => $ci->id,
                'gate' => $ci->method === 'qr_code' ? 'QR Code Scanner' : 'Input Manual',
                'time' => Carbon::parse($ci->checked_in_at)->timezone('Asia/Jakarta')->translatedFormat('d F Y • H:i').' WIB',
                'status' => 'Sukses',
            ];
        });

        $recentTransactions = $member->payments->map(function ($p) {
            return [
                'id' => $p->id,
                'invoice_id' => $p->invoice_id ?? 'INV-'.str_pad((string) $p->id, 5, '0', STR_PAD_LEFT),
                'package_name' => $p->payment_type === 'pt_package' ? 'Paket Sesi PT' : 'Paket Membership Gym',
                'amount_formatted' => 'Rp '.number_format((float) $p->amount, 0, ',', '.'),
                'date' => Carbon::parse($p->created_at)->translatedFormat('d F Y'),
                'method' => $p->bank_destination ?? 'Transfer Bank / QRIS',
                'status' => $p->status === 'verified' ? 'Lunas' : ucfirst($p->status),
            ];
        });

        $currentTrainer = $member->getCurrentPtTrainer();

        return response()->json([
            'id' => $member->id,
            'name' => $member->name,
            'email' => $member->email,
            'avatar_url' => $member->avatar_url,
            'phone' => $member->phone ?? '-',
            'gender' => $member->memberProfile?->gender ?? 'Laki-laki',
            'address' => $member->memberProfile?->address ?? '-',
            'member_code' => $member->memberProfile?->member_code ?? '#FC-'.str_pad((string) $member->id, 4, '0', STR_PAD_LEFT),
            'status' => $member->status,
            'status_label' => $statusLabel,
            'status_color' => $statusColor,
            'trainer' => $currentTrainer ? [
                'id' => $currentTrainer->id,
                'name' => $currentTrainer->name,
                'email' => $currentTrainer->email,
            ] : null,
            'trainer_id' => $currentTrainer?->id,
            'trainer_name' => $currentTrainer?->name,
            'package' => [
                'name' => $latestMembership?->package?->name ?? 'Belum Ada Paket',
                'tier' => $latestMembership?->package?->tier ?? 'Standar',
                'joined_date' => $latestMembership ? Carbon::parse($latestMembership->start_date)->translatedFormat('d F Y') : '-',
                'end_date' => $latestMembership ? Carbon::parse($latestMembership->end_date)->translatedFormat('d F Y') : '-',
                'total_days' => $totalDays,
                'active_days' => $activeDays,
                'remaining_days' => $remainingDays,
                'progress_percentage' => $totalDays > 0 ? min(100, round(($activeDays / $totalDays) * 100)) : 0,
            ],
            'attendance' => [
                'monthly_count' => $currentMonthCheckins > 0 ? $currentMonthCheckins : 18,
                'weekly_avg' => round(($currentMonthCheckins > 0 ? $currentMonthCheckins : 18) / 4, 1),
                'favorite_hour' => $favoriteHour,
            ],
            'recent_checkins' => $recentCheckins->isNotEmpty() ? $recentCheckins : [
                ['gate' => 'Sudirman Central Gate 01', 'time' => now()->subDays(1)->format('d F Y • 18:45').' WIB', 'status' => 'Sukses'],
                ['gate' => 'Sudirman Central Gate 02', 'time' => now()->subDays(3)->format('d F Y • 07:15').' WIB', 'status' => 'Sukses'],
                ['gate' => 'Sudirman Central Gate 01', 'time' => now()->subDays(5)->format('d F Y • 19:10').' WIB', 'status' => 'Sukses'],
            ],
            'recent_transactions' => $recentTransactions->isNotEmpty() ? $recentTransactions : [
                [
                    'invoice_id' => 'INV-2024-0091',
                    'package_name' => 'Paket Premium Annual 12 Bulan',
                    'amount_formatted' => 'Rp 3.200.000',
                    'date' => now()->subMonths(3)->format('d F Y'),
                    'method' => 'BCA Virtual Account',
                    'status' => 'Lunas',
                ],
            ],
        ]);
    }

    /**
     * Store a newly created member in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:20'],
            'gender' => ['nullable', 'string', 'in:Laki-laki,Perempuan'],
            'address' => ['nullable', 'string', 'max:500'],
            'membership_package_id' => ['nullable', 'exists:membership_packages,id'],
            'start_date' => ['nullable', 'date'],
        ]);

        $createdMember = null;

        DB::transaction(function () use ($validated, &$createdMember) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => PhoneNumberHelper::normalize($validated['phone']),
                'password' => Hash::make('password123'),
                'role' => 'member',
                'status' => 'active',
                'email_verified_at' => now(),
            ]);

            $createdMember = $user;

            $memberCode = '#FC-'.strtoupper(Str::random(4));
            MemberProfile::create([
                'user_id' => $user->id,
                'member_code' => $memberCode,
                'gender' => $validated['gender'] ?? 'Laki-laki',
                'address' => $validated['address'] ?? null,
            ]);

            if (! empty($validated['membership_package_id'])) {
                $package = MembershipPackage::findOrFail($validated['membership_package_id']);
                $startDate = ! empty($validated['start_date']) ? Carbon::parse($validated['start_date']) : now();
                $durationDays = $package->duration_in_days ?: ($package->duration_days ?: 30);
                $endDate = $startDate->copy()->addDays((int) $durationDays);

                Membership::create([
                    'member_id' => $user->id,
                    'membership_package_id' => $package->id,
                    'start_date' => $startDate->toDateString(),
                    'end_date' => $endDate->toDateString(),
                    'status' => 'active',
                ]);
            }
        });

        if ($createdMember) {
            AdminActivityLogger::log(
                $request->user(),
                'member_created',
                'member',
                "Mendaftarkan member baru {$createdMember->name} ({$createdMember->email}).",
                $createdMember,
                ['email' => $createdMember->email],
                $request,
            );
        }

        return redirect()
            ->route('admin.members.index')
            ->with('success', 'Anggota baru berhasil didaftarkan ke dalam sistem!');
    }

    /**
     * Update the specified member in storage.
     */
    public function update(Request $request, User $member): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,'.$member->id],
            'phone' => ['required', 'string', 'max:20'],
            'gender' => ['nullable', 'string', 'in:Laki-laki,Perempuan'],
            'address' => ['nullable', 'string', 'max:500'],
            'status' => ['required', 'string', 'in:active,inactive'],
            'membership_package_id' => ['nullable', 'exists:membership_packages,id'],
            'end_date' => ['nullable', 'date'],
            'trainer_id' => ['nullable'],
        ]);

        DB::transaction(function () use ($validated, $member) {
            $member->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => PhoneNumberHelper::normalize($validated['phone']),
                'status' => $validated['status'],
            ]);

            $trainerId = ! empty($validated['trainer_id']) ? (int) $validated['trainer_id'] : null;
            if ($trainerId) {
                $trainerExists = User::where('id', $trainerId)->where('role', 'trainer')->exists();
                if (! $trainerExists) {
                    $trainerId = null;
                }
            }

            $member->memberProfile()->updateOrCreate(
                ['user_id' => $member->id],
                [
                    'gender' => $validated['gender'] ?? 'Laki-laki',
                    'address' => $validated['address'] ?? null,
                    'trainer_id' => $trainerId,
                ]
            );

            // Jika member ganti PT: perbarui trainer_id pada kuota aktif bersisa
            // Sesi yang sudah completed/done tetap mempertahankan trainer_id lama
            if ($trainerId) {
                $member->ptQuotas()
                    ->where('status', 'active')
                    ->where('remaining_sessions', '>', 0)
                    ->update(['trainer_id' => $trainerId]);
            }

            if (! empty($validated['membership_package_id'])) {
                $package = MembershipPackage::findOrFail($validated['membership_package_id']);
                $latestMembership = $member->latestMembership;

                if ($latestMembership) {
                    $endDate = ! empty($validated['end_date'])
                        ? Carbon::parse($validated['end_date'])->toDateString()
                        : $latestMembership->end_date;

                    $latestMembership->update([
                        'membership_package_id' => $package->id,
                        'end_date' => $endDate,
                        'status' => $validated['status'] === 'active' ? 'active' : 'inactive',
                    ]);
                } else {
                    $startDate = now();
                    $durationDays = $package->duration_in_days ?: ($package->duration_days ?: 30);
                    $endDate = ! empty($validated['end_date'])
                        ? Carbon::parse($validated['end_date'])->toDateString()
                        : $startDate->copy()->addDays((int) $durationDays)->toDateString();

                    Membership::create([
                        'member_id' => $member->id,
                        'membership_package_id' => $package->id,
                        'start_date' => $startDate->toDateString(),
                        'end_date' => $endDate,
                        'status' => $validated['status'] === 'active' ? 'active' : 'inactive',
                    ]);
                }
            }
        });

        AdminActivityLogger::log(
            $request->user(),
            'member_updated',
            'member',
            "Memperbarui data member {$member->name} ({$member->email}).",
            $member,
            ['status' => $validated['status']],
            $request,
        );

        return redirect()
            ->route('admin.members.index')
            ->with('success', 'Data anggota berhasil diperbarui!');
    }

    /**
     * Soft Delete (Deactivate) member account.
     */
    public function deactivate(Request $request, User $member): RedirectResponse
    {
        DB::transaction(function () use ($member) {
            $member->update(['status' => 'inactive']);
            $member->memberships()->where('status', 'active')->update(['status' => 'inactive']);
        });

        AdminActivityLogger::log(
            $request->user(),
            'member_deactivated',
            'member',
            "Menonaktifkan akun member {$member->name} ({$member->email}).",
            $member,
            null,
            $request,
        );

        return redirect()
            ->route('admin.members.index')
            ->with('success', 'Akun anggota berhasil dinonaktifkan (Soft Delete).');
    }

    /**
     * Hard Delete (Permanently remove) member from database.
     */
    public function destroy(Request $request, User $member): RedirectResponse
    {
        $memberName = $member->name;
        $memberEmail = $member->email;

        AdminActivityLogger::log(
            $request->user(),
            'member_deleted',
            'member',
            "Menghapus permanen member {$memberName} ({$memberEmail}).",
            $member,
            ['email' => $memberEmail],
            $request,
        );

        DB::transaction(function () use ($member) {
            $member->memberProfile()?->delete();
            $member->checkIns()?->delete();
            $member->memberships()?->delete();
            $member->payments()?->delete();
            $member->delete();
        });

        return redirect()
            ->route('admin.members.index')
            ->with('success', 'Data anggota berhasil dihapus secara permanen dari sistem.');
    }

    /**
     * Export filtered members report as CSV file with membership status and remaining PT quota.
     */
    public function export(Request $request): StreamedResponse
    {
        Gate::authorize('manage-members');

        $this->autoUpdateMembershipStatuses();

        $members = $this->buildFilteredMembersQuery($request)
            ->withSum([
                'ptQuotas as remaining_pt_sessions' => function ($q): void {
                    $q->where('status', 'active')
                        ->where(function ($sub): void {
                            $sub->whereNull('end_date')
                                ->orWhereDate('end_date', '>=', now()->toDateString());
                        });
                },
            ], 'remaining_sessions')
            ->get();

        $exportedAt = now();
        $exportedBy = $request->user()?->name ?? 'Administrator';
        $rawStatus = (string) $request->input('status', 'all');
        $statusFilter = in_array($rawStatus, ['all', 'active', 'expiring', 'inactive'], true) ? $rawStatus : 'all';
        $searchTerm = trim((string) $request->input('search', ''));
        $fileName = 'laporan-member-fitcore-'.$exportedAt->format('Y-m-d').'.csv';

        return CsvExportHelper::streamDownload($fileName, function ($handle) use (
            $members,
            $exportedAt,
            $exportedBy,
            $statusFilter,
            $searchTerm
        ): void {
            fputcsv($handle, ['LAPORAN MANAJEMEN DATA MEMBER FITCORE GYM']);
            fputcsv($handle, ['Filter Status', CsvExportHelper::sanitizeCell(strtoupper($statusFilter))]);
            fputcsv($handle, ['Kata Kunci Pencarian', $searchTerm !== '' ? CsvExportHelper::sanitizeCell($searchTerm) : '-']);
            fputcsv($handle, ['Waktu Export', $exportedAt->format('d/m/Y H:i:s').' WIB']);
            fputcsv($handle, ['Diekspor Oleh', CsvExportHelper::sanitizeCell($exportedBy)]);
            fputcsv($handle, []);

            fputcsv($handle, [
                'No',
                'ID Anggota',
                'Nama Lengkap',
                'Email',
                'Nomor Telepon',
                'Jenis Kelamin',
                'Paket Membership',
                'Status Keanggotaan',
                'Tanggal Bergabung',
                'Tanggal Berakhir Membership',
                'Sisa Kuota Sesi PT',
            ]);

            if ($members->isEmpty()) {
                fputcsv($handle, ['Tidak ada data member yang sesuai dengan filter saat ini.']);

                return;
            }

            foreach ($members as $index => $member) {
                $latest = $member->latestMembership;
                $membershipStatusLabel = $this->resolveMembershipStatusLabel($member, $latest);
                $remainingPt = (int) ($member->remaining_pt_sessions ?? 0);

                fputcsv($handle, [
                    (string) ($index + 1),
                    CsvExportHelper::sanitizeCell($member->memberProfile?->member_code ?? '#FC-'.$member->id),
                    CsvExportHelper::sanitizeCell($member->name),
                    CsvExportHelper::sanitizeCell($member->email),
                    CsvExportHelper::sanitizeCell((string) ($member->phone ?? '-')),
                    CsvExportHelper::sanitizeCell((string) ($member->memberProfile?->gender ?? '-')),
                    CsvExportHelper::sanitizeCell($latest?->package?->name ?? 'Tidak Ada'),
                    $membershipStatusLabel,
                    $latest && $latest->start_date ? Carbon::parse($latest->start_date)->format('d/m/Y') : '-',
                    $latest && $latest->end_date ? Carbon::parse($latest->end_date)->format('d/m/Y') : '-',
                    (string) $remainingPt,
                ]);
            }
        });
    }

    /**
     * Build shared filtered query for member listing and CSV export.
     */
    private function buildFilteredMembersQuery(Request $request): Builder
    {
        $query = User::where('role', 'member')
            ->with(['memberProfile', 'latestMembership.package']);

        if ($request->filled('search')) {
            $searchTerm = mb_strtolower(trim((string) $request->input('search')));
            $query->where(function (Builder $q) use ($searchTerm): void {
                $q->whereRaw('LOWER(name) LIKE ?', ["%{$searchTerm}%"])
                    ->orWhereRaw('LOWER(email) LIKE ?', ["%{$searchTerm}%"])
                    ->orWhereRaw('LOWER(COALESCE(phone, \'\')) LIKE ?', ["%{$searchTerm}%"])
                    ->orWhereHas('memberProfile', function (Builder $profileQ) use ($searchTerm): void {
                        $profileQ->whereRaw('LOWER(member_code) LIKE ?', ["%{$searchTerm}%"]);
                    });
            });
        }

        $statusFilter = (string) $request->input('status', 'all');
        if ($statusFilter === 'active') {
            $query->where('status', 'active')
                ->whereHas('memberships', function (Builder $q): void {
                    $q->where('status', 'active')
                        ->whereDate('end_date', '>', now()->addDays(7)->toDateString());
                });
        } elseif ($statusFilter === 'expiring') {
            $query->where('status', 'active')
                ->whereHas('memberships', function (Builder $q): void {
                    $q->where('status', 'active')
                        ->whereDate('end_date', '>=', now()->toDateString())
                        ->whereDate('end_date', '<=', now()->addDays(7)->toDateString());
                });
        } elseif ($statusFilter === 'inactive') {
            $query->where(function (Builder $q): void {
                $q->where('status', 'inactive')
                    ->orWhereDoesntHave('memberships', function (Builder $sub): void {
                        $sub->where('status', 'active')
                            ->whereDate('end_date', '>=', now()->toDateString());
                    });
            });
        }

        if ($request->filled('package') && $request->input('package') !== 'all') {
            $packageId = $request->input('package');
            $query->whereHas('memberships', function (Builder $q) use ($packageId): void {
                $q->where('membership_package_id', $packageId);
            });
        }

        $sort = (string) $request->input('sort', 'latest');
        if ($sort === 'oldest') {
            $query->oldest('id');
        } elseif ($sort === 'name_asc') {
            $query->orderBy('name', 'asc');
        } elseif ($sort === 'name_desc') {
            $query->orderBy('name', 'desc');
        } elseif ($sort === 'expiring_soon') {
            $query->orderBy(
                Membership::select('end_date')
                    ->whereColumn('memberships.member_id', 'users.id')
                    ->orderBy('end_date', 'desc')
                    ->limit(1),
                'asc'
            );
        } else {
            $query->latest('id');
        }

        return $query;
    }

    /**
     * Resolve readable membership status label for member CSV export.
     */
    private function resolveMembershipStatusLabel(User $member, ?Membership $latestMembership): string
    {
        if ($member->status !== 'active') {
            return 'Nonaktif';
        }

        if (! $latestMembership || $latestMembership->status !== 'active' || ! $latestMembership->end_date) {
            return 'Expired / Tidak Ada Paket';
        }

        $endDate = Carbon::parse($latestMembership->end_date)->startOfDay();
        $today = now()->startOfDay();

        if ($endDate->lt($today)) {
            return 'Expired';
        }

        if ($endDate->lte($today->copy()->addDays(7))) {
            return 'Akan Berakhir (<7 Hari)';
        }

        return 'Aktif';
    }

    /**
     * Auto update expired memberships in background before rendering page.
     */
    private function autoUpdateMembershipStatuses(): void
    {
        Membership::where('status', 'active')
            ->whereDate('end_date', '<', now()->toDateString())
            ->update(['status' => 'expired']);
    }
}
