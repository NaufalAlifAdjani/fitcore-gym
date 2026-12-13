<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PtSessionStatus;
use App\Http\Controllers\Controller;
use App\Mail\TrainerCredentialsMail;
use App\Models\PtSession;
use App\Models\TrainerProfile;
use App\Models\User;
use App\Support\CsvExportHelper;
use App\Support\PhoneNumberHelper;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class PtManagementController extends Controller
{
    /**
     * Menampilkan daftar seluruh akun Personal Trainer dengan filter dan pencarian.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));
        $status = (string) $request->input('status', 'all');
        $specialization = (string) $request->input('specialization', 'all');
        $shift = (string) $request->input('shift', 'all');

        $query = $this->buildFilteredTrainersQuery($request);

        // Metrik Ringkasan (Stat Cards)
        $totalTrainers = User::where('role', 'trainer')->count();
        $activeTrainers = User::where('role', 'trainer')->where('status', 'active')->count();
        $inactiveTrainers = User::where('role', 'trainer')->where('status', 'inactive')->count();
        $totalSessionsHandled = DB::table('pt_sessions')->count();
        $totalCommissionsPaid = (int) PtSession::whereIn('status', [PtSessionStatus::Completed->value, PtSessionStatus::Done->value])
            ->sum('trainer_earnings');

        // Daftar spesialisasi unik untuk filter dropdown
        $availableSpecializations = TrainerProfile::whereNotNull('specialization')
            ->where('specialization', '!=', '')
            ->distinct()
            ->pluck('specialization');

        $trainers = $query->latest()->paginate(10)->withQueryString();

        return view('admin.pt-management.index', [
            'trainers' => $trainers,
            'totalTrainers' => $totalTrainers,
            'activeTrainers' => $activeTrainers,
            'inactiveTrainers' => $inactiveTrainers,
            'totalSessionsHandled' => $totalSessionsHandled,
            'totalCommissionsPaid' => $totalCommissionsPaid,
            'availableSpecializations' => $availableSpecializations,
            'currentSearch' => $search,
            'currentStatus' => $status,
            'currentShift' => $shift,
            'currentSpecialization' => $specialization,
        ]);
    }

    /**
     * Export filtered Personal Trainer management report as CSV file.
     */
    public function export(Request $request): StreamedResponse
    {
        Gate::authorize('access-admin-dashboard');

        $search = trim((string) $request->input('search', ''));
        $rawStatus = (string) $request->input('status', 'all');
        $status = in_array($rawStatus, ['all', 'active', 'inactive'], true) ? $rawStatus : 'all';
        $specialization = trim((string) $request->input('specialization', 'all'));
        $rawShift = (string) $request->input('shift', 'all');
        $shift = in_array($rawShift, ['all', 'pagi', 'sore', 'fleksibel'], true) ? $rawShift : 'all';

        $trainers = $this->buildFilteredTrainersQuery($request)
            ->withCount([
                'trainerSessions as upcoming_sessions_count' => function (Builder $q): void {
                    $q->whereIn('status', [PtSessionStatus::Pending->value, PtSessionStatus::Confirmed->value]);
                },
            ])
            ->latest()
            ->get();

        $exportedAt = now();
        $exportedBy = $request->user()?->name ?? 'Administrator';
        $fileName = 'laporan-trainer-fitcore-'.$exportedAt->format('Y-m-d').'.csv';

        return CsvExportHelper::streamDownload($fileName, function ($handle) use (
            $trainers,
            $exportedAt,
            $exportedBy,
            $search,
            $status,
            $shift,
            $specialization
        ): void {
            fputcsv($handle, ['LAPORAN MANAJEMEN PERSONAL TRAINER FITCORE GYM']);
            fputcsv($handle, ['Filter Status', CsvExportHelper::sanitizeCell(strtoupper($status))]);
            fputcsv($handle, ['Filter Shift', CsvExportHelper::sanitizeCell(strtoupper($shift))]);
            fputcsv($handle, ['Filter Spesialisasi', $specialization !== '' ? CsvExportHelper::sanitizeCell($specialization) : 'all']);
            fputcsv($handle, ['Kata Kunci Pencarian', $search !== '' ? CsvExportHelper::sanitizeCell($search) : '-']);
            fputcsv($handle, ['Waktu Export', $exportedAt->format('d/m/Y H:i:s').' WIB']);
            fputcsv($handle, ['Diekspor Oleh', CsvExportHelper::sanitizeCell($exportedBy)]);
            fputcsv($handle, []);

            fputcsv($handle, [
                'No',
                'Nama Trainer',
                'Email',
                'Nomor Telepon',
                'Spesialisasi',
                'Pengalaman (Tahun)',
                'Shift Kerja',
                'Status Akun',
                'Tarif Komisi / Sesi (IDR)',
                'Total Sesi Dilatih',
                'Sesi Selesai',
                'Jadwal Mendatang / Pending',
                'Total Komisi Terkumpul (IDR)',
            ]);

            if ($trainers->isEmpty()) {
                fputcsv($handle, ['Tidak ada data personal trainer yang sesuai dengan filter saat ini.']);

                return;
            }

            foreach ($trainers as $index => $trainer) {
                $profile = $trainer->trainerProfile;
                $commissionRate = (int) ($profile?->commission_rate ?? config('pt_booking.default_commission_rate', 60000));
                $totalEarnings = (int) ($trainer->total_earnings ?? 0);

                fputcsv($handle, [
                    (string) ($index + 1),
                    CsvExportHelper::sanitizeCell($trainer->name),
                    CsvExportHelper::sanitizeCell($trainer->email),
                    CsvExportHelper::sanitizeCell((string) ($trainer->phone ?? '-')),
                    CsvExportHelper::sanitizeCell((string) ($profile?->specialization ?? '-')),
                    (string) ((int) ($profile?->experience ?? 0)),
                    $trainer->shift_label.' ('.$trainer->shift_hours_text.')',
                    $trainer->status === 'active' ? 'Aktif' : 'Nonaktif',
                    (string) $commissionRate,
                    (string) ((int) ($trainer->trainer_sessions_count ?? 0)),
                    (string) ((int) ($trainer->completed_sessions_count ?? 0)),
                    (string) ((int) ($trainer->upcoming_sessions_count ?? 0)),
                    (string) $totalEarnings,
                ]);
            }
        });
    }

    /**
     * Build shared filtered query for trainer listing and CSV export.
     */
    private function buildFilteredTrainersQuery(Request $request): Builder
    {
        $search = trim((string) $request->input('search', ''));
        $status = (string) $request->input('status', 'all');
        $specialization = (string) $request->input('specialization', 'all');
        $shift = (string) $request->input('shift', 'all');

        $query = User::where('role', 'trainer')
            ->with(['trainerProfile'])
            ->withCount([
                'trainerSessions',
                'trainerSessions as completed_sessions_count' => function (Builder $q): void {
                    $q->whereIn('status', [PtSessionStatus::Completed->value, PtSessionStatus::Done->value]);
                },
            ])
            ->withSum([
                'trainerSessions as total_earnings' => function (Builder $q): void {
                    $q->whereIn('status', [PtSessionStatus::Completed->value, PtSessionStatus::Done->value]);
                },
            ], 'trainer_earnings');

        if ($search !== '') {
            $lowerSearch = mb_strtolower($search);
            $query->where(function (Builder $q) use ($lowerSearch): void {
                $q->whereRaw('LOWER(name) LIKE ?', ["%{$lowerSearch}%"])
                    ->orWhereRaw('LOWER(email) LIKE ?', ["%{$lowerSearch}%"])
                    ->orWhereRaw('LOWER(COALESCE(phone, \'\')) LIKE ?', ["%{$lowerSearch}%"])
                    ->orWhereHas('trainerProfile', function (Builder $profileQ) use ($lowerSearch): void {
                        $profileQ->whereRaw('LOWER(COALESCE(specialization, \'\')) LIKE ?', ["%{$lowerSearch}%"])
                            ->orWhereRaw('LOWER(COALESCE(bio, \'\')) LIKE ?', ["%{$lowerSearch}%"]);
                    });
            });
        }

        if (in_array($status, ['active', 'inactive'], true)) {
            $query->where('status', $status);
        }

        if (in_array($shift, ['pagi', 'sore', 'fleksibel'], true)) {
            $query->where('shift', $shift);
        }

        if ($specialization !== 'all' && $specialization !== '') {
            $query->whereHas('trainerProfile', function (Builder $profileQ) use ($specialization): void {
                $profileQ->where('specialization', $specialization);
            });
        }

        return $query;
    }

    /**
     * Menyimpan data akun Personal Trainer baru dan mengirimkan kredensial melalui email.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:20'],
            'shift' => ['required', 'string', 'in:pagi,sore,fleksibel'],
            'specialization' => ['required', 'string', 'max:100'],
            'experience' => ['required', 'integer', 'min:0', 'max:50'],
            'commission_rate' => ['required', 'integer', 'min:0'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'password' => ['nullable', 'string', 'min:8'],
            'send_email' => ['nullable'],
        ], [
            'name.required' => 'Nama lengkap pelatih wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email yang dimasukkan tidak valid.',
            'email.unique' => 'Email sudah digunakan oleh akun lain. Silakan gunakan email yang berbeda.',
            'phone.required' => 'Nomor telepon/WhatsApp wajib diisi.',
            'shift.required' => 'Shift kerja pelatih wajib dipilih.',
            'shift.in' => 'Pilihan shift tidak valid (pilih: pagi, sore, atau fleksibel).',
            'specialization.required' => 'Spesialisasi keahlian wajib dipilih atau diisi.',
            'experience.required' => 'Pengalaman kerja kepelatihan wajib diisi.',
            'experience.integer' => 'Pengalaman harus berupa angka tahun.',
            'commission_rate.required' => 'Tarif komisi per sesi wajib diisi.',
            'commission_rate.integer' => 'Tarif komisi harus berupa nominal angka rupiah.',
            'password.min' => 'Kata sandi minimal harus 8 karakter.',
        ]);

        $plainPassword = ! empty($validated['password'])
            ? $validated['password']
            : Str::random(10);

        $shouldSendEmail = $request->boolean('send_email', true);

        /** @var User $trainer */
        $trainer = null;

        DB::transaction(function () use ($validated, $plainPassword, &$trainer) {
            $trainer = User::create([
                'name' => $validated['name'],
                'email' => strtolower(trim($validated['email'])),
                'phone' => PhoneNumberHelper::normalize($validated['phone']),
                'password' => Hash::make($plainPassword),
                'role' => 'trainer',
                'shift' => $validated['shift'],
                'status' => 'active',
            ]);

            $trainer->forceFill([
                'email_verified_at' => now(),
            ])->save();

            TrainerProfile::create([
                'user_id' => $trainer->id,
                'specialization' => trim($validated['specialization']),
                'experience' => (int) $validated['experience'],
                'commission_rate' => (int) $validated['commission_rate'],
                'bio' => $validated['bio'] ?? null,
                'status' => 'active',
            ]);
        });

        // Kirim email kredensial ke pelatih baru secara terpisah agar kegagalan SMTP tidak memicu error 500
        $emailSent = false;
        $emailWarningMessage = null;

        if ($shouldSendEmail) {
            try {
                if (config('mail.default') === 'smtp' && config('mail.mailers.smtp.timeout') === null) {
                    config(['mail.mailers.smtp.timeout' => 10]);
                }

                $trainer->load('trainerProfile');

                Mail::to($trainer->email)->send(new TrainerCredentialsMail($trainer, $plainPassword, route('login')));
                $emailSent = true;
            } catch (TransportExceptionInterface|\Throwable $e) {
                Log::error('Gagal mengirimkan email kredensial trainer via SMTP: '.$e->getMessage(), [
                    'trainer_id' => $trainer->id,
                    'email' => $trainer->email,
                    'mailer' => config('mail.default'),
                    'host' => config('mail.mailers.smtp.host'),
                    'port' => config('mail.mailers.smtp.port'),
                    'exception' => $e::class,
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                    'trace' => $e->getTraceAsString(),
                ]);

                $emailWarningMessage = "Data trainer berhasil disimpan, tetapi email kredensial ke {$trainer->email} gagal dikirim karena kendala server SMTP. Silakan periksa konfigurasi mail server atau sampaikan kata sandi awal secara manual.";
            }
        }

        $successMessage = $emailSent
            ? "Akun pelatih {$trainer->name} berhasil disimpan ke database. Informasi akses dan kredensial telah dikirimkan ke email {$trainer->email}."
            : "Akun pelatih {$trainer->name} berhasil disimpan ke database.";

        $redirect = redirect()->route('admin.trainers.index')
            ->with('success', $successMessage);

        if ($emailWarningMessage !== null) {
            $redirect->with('warning', $emailWarningMessage);
        }

        return $redirect;
    }

    /**
     * Mengambil data detail akun pelatih dalam format JSON untuk kebutuhan form modal/drawer.
     */
    public function show(User $trainer)
    {
        if ($trainer->role !== 'trainer') {
            abort(404);
        }

        $trainer->load(['trainerProfile', 'trainerSessions' => function ($q) {
            $q->latest()->take(5);
        }]);

        $totalEarnings = (int) $trainer->trainerSessions()
            ->whereIn('status', [PtSessionStatus::Completed->value, PtSessionStatus::Done->value])
            ->sum('trainer_earnings');

        $completedSessionsCount = $trainer->trainerSessions()
            ->whereIn('status', [PtSessionStatus::Completed->value, PtSessionStatus::Done->value])
            ->count();

        if (request()->wantsJson() || request()->ajax()) {
            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $trainer->id,
                    'name' => $trainer->name,
                    'email' => $trainer->email,
                    'phone' => $trainer->phone,
                    'status' => $trainer->status,
                    'shift' => $trainer->shift ?? 'pagi',
                    'shift_label' => $trainer->shift_label,
                    'shift_hours_text' => $trainer->shift_hours_text,
                    'avatar' => $trainer->avatar,
                    'specialization' => $trainer->trainerProfile?->specialization ?? '-',
                    'experience' => $trainer->trainerProfile?->experience ?? 0,
                    'commission_rate' => $trainer->trainerProfile?->commission_rate ?? config('pt_booking.default_commission_rate', 60000),
                    'total_earnings' => $totalEarnings,
                    'completed_sessions' => $completedSessionsCount,
                    'bio' => $trainer->trainerProfile?->bio ?? '',
                    'total_sessions' => $trainer->trainerSessions()->count(),
                    'created_at' => $trainer->created_at?->format('d M Y'),
                ],
            ]);
        }

        return redirect()->route('admin.trainers.index', ['detail' => $trainer->id]);
    }

    /**
     * Memperbarui data akun Personal Trainer.
     */
    public function update(Request $request, User $trainer): RedirectResponse
    {
        if ($trainer->role !== 'trainer') {
            abort(404);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,'.$trainer->id],
            'phone' => ['required', 'string', 'max:20'],
            'shift' => ['required', 'string', 'in:pagi,sore,fleksibel'],
            'specialization' => ['required', 'string', 'max:100'],
            'experience' => ['required', 'integer', 'min:0', 'max:50'],
            'commission_rate' => ['required', 'integer', 'min:0'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'password' => ['nullable', 'string', 'min:8'],
            'status' => ['required', 'in:active,inactive'],
        ], [
            'name.required' => 'Nama lengkap pelatih wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email yang dimasukkan tidak valid.',
            'email.unique' => 'Email sudah digunakan oleh akun lain. Silakan gunakan email yang berbeda.',
            'phone.required' => 'Nomor telepon/WhatsApp wajib diisi.',
            'shift.required' => 'Shift kerja pelatih wajib dipilih.',
            'shift.in' => 'Pilihan shift tidak valid (pilih: pagi, sore, atau fleksibel).',
            'specialization.required' => 'Spesialisasi keahlian wajib dipilih atau diisi.',
            'experience.required' => 'Pengalaman kerja kepelatihan wajib diisi.',
            'commission_rate.required' => 'Tarif komisi per sesi wajib diisi.',
            'commission_rate.integer' => 'Tarif komisi harus berupa nominal angka rupiah.',
            'status.in' => 'Status akun harus aktif atau non-aktif.',
            'password.min' => 'Kata sandi minimal harus 8 karakter jika ingin diubah.',
        ]);

        DB::transaction(function () use ($trainer, $validated) {
            $userPayload = [
                'name' => $validated['name'],
                'email' => strtolower(trim($validated['email'])),
                'phone' => PhoneNumberHelper::normalize($validated['phone']),
                'shift' => $validated['shift'],
                'status' => $validated['status'],
            ];

            if (! empty($validated['password'])) {
                $userPayload['password'] = Hash::make($validated['password']);
            }

            $trainer->update($userPayload);

            $trainer->trainerProfile()->updateOrCreate(
                ['user_id' => $trainer->id],
                [
                    'specialization' => trim($validated['specialization']),
                    'experience' => (int) $validated['experience'],
                    'commission_rate' => (int) $validated['commission_rate'],
                    'bio' => $validated['bio'] ?? null,
                    'status' => $validated['status'],
                ]
            );
        });

        if ($validated['status'] === 'inactive') {
            $this->invalidateTrainerSessions($trainer);
        }

        return redirect()->route('admin.trainers.index')
            ->with('success', "Perubahan data akun pelatih {$trainer->name} berhasil disimpan.");
    }

    /**
     * Mengubah status aktif/non-aktif akun pelatih.
     */
    public function toggleStatus(User $trainer): RedirectResponse
    {
        if ($trainer->role !== 'trainer') {
            abort(404);
        }

        $newStatus = ($trainer->status === 'active') ? 'inactive' : 'active';

        DB::transaction(function () use ($trainer, $newStatus) {
            $trainer->update(['status' => $newStatus]);
            $trainer->trainerProfile()->update(['status' => $newStatus]);
        });

        if ($newStatus === 'inactive') {
            $this->invalidateTrainerSessions($trainer);
        }

        $statusLabel = $newStatus === 'active' ? 'diaktifkan kembali' : 'dinonaktifkan';

        return redirect()->route('admin.trainers.index')
            ->with('success', "Status akun pelatih {$trainer->name} berhasil {$statusLabel}.");
    }

    /**
     * Menghapus sesi aktif dan remember token trainer saat status diubah menjadi nonaktif.
     */
    private function invalidateTrainerSessions(User $trainer): void
    {
        $trainer->forceFill([
            'remember_token' => null,
        ])->save();

        if (config('session.driver') === 'database' && Schema::hasTable((string) config('session.table', 'sessions'))) {
            DB::table((string) config('session.table', 'sessions'))
                ->where('user_id', $trainer->id)
                ->delete();
        }
    }

    /**
     * Menghapus akun pelatih secara permanen dari database.
     */
    public function destroy(User $trainer): RedirectResponse
    {
        if ($trainer->role !== 'trainer') {
            abort(404);
        }

        // Cek apakah pelatih masih memiliki sesi PT yang sedang berjalan atau aktif
        $hasActiveSessions = $trainer->trainerSessions()
            ->whereIn('status', ['pending', 'confirmed'])
            ->exists();

        if ($hasActiveSessions) {
            return redirect()->route('admin.trainers.index')
                ->with('error', "Pelatih {$trainer->name} tidak dapat dihapus permanen karena masih memiliki jadwal sesi PT aktif/mendatang. Silakan nonaktifkan akun sebagai gantinya.");
        }

        $trainerName = $trainer->name;

        DB::transaction(function () use ($trainer) {
            $trainer->trainerProfile()->delete();
            $trainer->delete();
        });

        return redirect()->route('admin.trainers.index')
            ->with('success', "Akun pelatih {$trainerName} berhasil dihapus secara permanen dari database.");
    }
}
