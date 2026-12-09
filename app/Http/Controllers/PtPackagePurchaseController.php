<?php

namespace App\Http\Controllers;

use App\Http\Requests\BuyPtPackageRequest;
use App\Models\Bank;
use App\Models\MemberPtQuota;
use App\Models\Membership;
use App\Models\Payment;
use App\Models\PtPackage;
use App\Models\User;
use App\Notifications\AdminNewPaymentNotification;
use App\Services\ImageUploadService;
use App\Services\PtPackageEligibilityService;
use Carbon\CarbonImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PtPackagePurchaseController extends Controller
{
    public function __construct(
        private readonly PtPackageEligibilityService $eligibilityService,
        private readonly ImageUploadService $imageUploadService,
    ) {}

    /**
     * Display the list of available PT packages for members.
     * Evaluates active membership, inclusive remaining days, and active quota threshold.
     */
    public function index(Request $request): View|JsonResponse
    {
        $user = $request->user();
        $membershipStatus = $this->eligibilityService->getMembershipStatus($user);
        $activeMembership = $membershipStatus['activeMembership'];
        $remainingDays = $membershipStatus['remainingDays'];
        $effectiveEndDate = $membershipStatus['effectiveEndDate'];

        $activeRemainingSessions = $this->eligibilityService->getActiveRemainingSessions($user);
        $isQuotaThresholdBlocked = $activeRemainingSessions > PtPackageEligibilityService::MAX_ACTIVE_REMAINING_SESSIONS_FOR_PURCHASE;

        $allPackages = PtPackage::where('status', 'active')
            ->orderBy('pt_session_count')
            ->get();

        $packageStatuses = $allPackages->mapWithKeys(
            fn (PtPackage $pkg): array => [
                $pkg->id => $this->eligibilityService->evaluatePackage($pkg, $membershipStatus, $activeRemainingSessions),
            ]
        );

        $packages = $allPackages
            ->filter(fn (PtPackage $pkg): bool => (bool) ($packageStatuses[$pkg->id]['eligible'] ?? false))
            ->values();

        $hasHiddenPackages = $allPackages->count() > $packages->count();
        $noEligiblePackages = $allPackages->isNotEmpty() && $packages->isEmpty();

        $banks = Bank::where('status', 'active')
            ->orderBy('name')
            ->get();

        $myQuotas = $user->ptQuotas()
            ->with(['ptPackage', 'trainer.trainerProfile'])
            ->latest()
            ->get();

        $currentTrainer = $user->getCurrentPtTrainer();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'active_membership' => $activeMembership,
                'remaining_days' => $remainingDays,
                'effective_end_date' => $effectiveEndDate?->toDateString(),
                'packages' => $packages,
                'all_packages' => $allPackages,
                'package_statuses' => $packageStatuses,
                'has_hidden_packages' => $hasHiddenPackages,
                'no_eligible_packages' => $noEligiblePackages,
                'banks' => $banks,
                'my_quotas' => $myQuotas,
                'active_remaining_sessions' => $activeRemainingSessions,
                'is_quota_threshold_blocked' => $isQuotaThresholdBlocked,
                'current_trainer' => $currentTrainer ? [
                    'id' => $currentTrainer->id,
                    'name' => $currentTrainer->name,
                    'specialization' => $currentTrainer->trainerProfile?->specialization ?? 'Personal Trainer',
                    'photo' => $currentTrainer->avatar_url,
                ] : null,
            ]);
        }

        return view('member.pt-packages', compact(
            'packages',
            'allPackages',
            'packageStatuses',
            'hasHiddenPackages',
            'noEligiblePackages',
            'banks',
            'activeMembership',
            'remainingDays',
            'effectiveEndDate',
            'myQuotas',
            'currentTrainer',
            'activeRemainingSessions',
            'isQuotaThresholdBlocked',
        ));
    }

    /**
     * Langkah 2: Pilih Personal Trainer
     */
    public function selectTrainer(Request $request): View|RedirectResponse
    {
        $resolved = $this->resolveEligiblePackage($request, $request->query('package_id'));
        if ($resolved instanceof RedirectResponse) {
            return $resolved;
        }

        $selectedPackage = $resolved['package'];
        $packageId = $selectedPackage->id;
        $sessionCount = (int) $selectedPackage->pt_session_count;

        $dbTrainers = User::where('role', 'trainer')
            ->where('status', 'active')
            ->whereHas('trainerProfile')
            ->with(['trainerProfile'])
            ->get();

        if ($dbTrainers->isEmpty()) {
            $trainers = [
                ['id' => 1, 'name' => 'Coach Rama Prasetya', 'title' => 'Coach Rama Prasetya', 'specialization' => 'Hypertrophy & Strength Conditioning', 'photo' => asset('images/trainers/coach-rama.jpg'), 'is_active_highlight' => true, 'days_label' => 'Senin – Sabtu', 'periods' => ['morning', 'afternoon', 'evening'], 'periods_label' => 'Pagi – Malam', 'experience' => 8, 'bio' => 'Head Coach dengan spesialisasi hipertrofi dan kekuatan atletik tingkat lanjut.'],
                ['id' => 2, 'name' => 'Coach Sarah Jenkins', 'title' => 'Coach Sarah Jenkins', 'specialization' => 'Fat Loss & Functional Mobility', 'photo' => asset('images/trainers/coach-sarah.jpg'), 'is_active_highlight' => false, 'days_label' => 'Senin – Sabtu', 'periods' => ['morning', 'afternoon'], 'periods_label' => 'Pagi – Siang', 'experience' => 5, 'bio' => 'Spesialis penurunan lemak tubuh, mobilitas fungsional, dan program pasca cedera.'],
                ['id' => 3, 'name' => 'Coach Dimas Pratama', 'title' => 'Coach Dimas Pratama', 'specialization' => 'Powerlifting & Athletic Performance', 'photo' => asset('images/trainers/coach-dimas.jpg'), 'is_active_highlight' => false, 'days_label' => 'Senin – Sabtu', 'periods' => ['afternoon', 'evening'], 'periods_label' => 'Siang – Malam', 'experience' => 6, 'bio' => 'Fokus pada teknik powerlifting presisi, performa daya ledak, dan kekuatan maksimal.'],
                ['id' => 4, 'name' => 'Coach Maya Anindita', 'title' => 'Coach Maya Anindita', 'specialization' => 'Calisthenics, Yoga & Flexibility', 'photo' => asset('images/trainers/coach-maya.jpg'), 'is_active_highlight' => false, 'days_label' => 'Senin – Sabtu', 'periods' => ['morning', 'afternoon', 'evening'], 'periods_label' => 'Pagi – Malam', 'experience' => 4, 'bio' => 'Pendampingan fleksibilitas, calisthenics, keseimbangan tubuh, dan teknik yoga dinamis.'],
            ];
        } else {
            $trainers = $dbTrainers->map(function (User $trainer, int $index): array {
                $cFirstName = strtolower(explode(' ', trim(str_replace('Coach ', '', $trainer->name)))[0]);
                $cPhoto = file_exists(public_path("images/trainers/coach-{$cFirstName}.jpg"))
                    ? asset("images/trainers/coach-{$cFirstName}.jpg")
                    : ($trainer->avatar_url ?? null);

                $summary = $trainer->getWorkingScheduleSummary();

                return [
                    'id' => $trainer->id,
                    'name' => $trainer->name,
                    'title' => $trainer->name,
                    'specialization' => $trainer->trainerProfile?->specialization ?? 'Personal Trainer',
                    'photo' => $cPhoto,
                    'is_active_highlight' => $index === 0,
                    'days_label' => $summary['days_label'],
                    'periods' => $summary['periods'],
                    'periods_label' => $summary['periods_label'],
                    'experience' => $trainer->trainerProfile?->experience ?? 1,
                    'bio' => $trainer->trainerProfile?->bio ?? 'Berpengalaman mendampingi member mencapai target kebugaran dan kekuatan atletik secara optimal.',
                ];
            })->values()->all();
        }

        $currentTrainer = $request->user()?->getCurrentPtTrainer();

        return view('member.pt-select-trainer', compact('trainers', 'packageId', 'sessionCount', 'selectedPackage', 'currentTrainer'));
    }

    /**
     * Langkah 3: Rincian Pesanan & Pembayaran (Checkout)
     */
    public function checkout(Request $request): View|RedirectResponse
    {
        $resolved = $this->resolveEligiblePackage($request, $request->query('package_id'));
        if ($resolved instanceof RedirectResponse) {
            return $resolved;
        }

        $user = $request->user();
        $selectedPackage = $resolved['package'];
        $packageId = $selectedPackage->id;
        $trainerId = (int) $request->query('trainer_id');
        $currentTrainer = $user?->getCurrentPtTrainer();

        if ($trainerId <= 0 && $currentTrainer) {
            $trainerId = $currentTrainer->id;
        }

        $trainer = $trainerId > 0
            ? User::where('role', 'trainer')->where('id', $trainerId)->first()
            : null;

        if (! $trainer) {
            $trainer = $currentTrainer
                ?? User::where('role', 'trainer')->where('email', 'rama@gym.test')->first()
                ?? User::where('role', 'trainer')->first();
        }

        $selectedTrainerName = $trainer?->name ?? 'Coach Rama Prasetya';
        $trainerId = $trainer?->id ?? 1;

        $packageName = $selectedPackage->name;
        $sessionCount = (int) $selectedPackage->pt_session_count;
        $validityDays = (int) $selectedPackage->validity_days;
        $subtotal = (float) $selectedPackage->price;

        $uniqueCode = random_int(100, 999);
        $totalAmount = (int) ($subtotal + $uniqueCode);

        $banks = Bank::where('status', 'active')->orderBy('id')->get();
        if ($banks->isEmpty()) {
            $banks = collect([
                (object) ['id' => 1, 'name' => 'Bank BCA', 'account_number' => '8271 0812 3456 7890', 'account_holder' => 'FitCore Athletic Indonesia'],
                (object) ['id' => 2, 'name' => 'Bank Mandiri', 'account_number' => '1370 0192 8374 6500', 'account_holder' => 'FitCore Athletic Indonesia'],
                (object) ['id' => 3, 'name' => 'Bank BNI', 'account_number' => '0912 3847 5610 2938', 'account_holder' => 'FitCore Athletic Indonesia'],
            ]);
        }

        return view('member.pt-checkout', compact(
            'packageId',
            'trainerId',
            'selectedTrainerName',
            'packageName',
            'sessionCount',
            'validityDays',
            'subtotal',
            'uniqueCode',
            'totalAmount',
            'banks',
            'currentTrainer'
        ));
    }

    /**
     * Proses submit checkout (Langkah 3 -> Langkah 4)
     */
    public function processCheckout(Request $request): RedirectResponse
    {
        $request->validate([
            'package_id' => ['required', 'integer'],
            'bank_id' => ['required'],
        ]);

        $resolved = $this->resolveEligiblePackage($request, $request->input('package_id'));
        if ($resolved instanceof RedirectResponse) {
            return $resolved;
        }

        $user = $request->user();
        $ptPackage = $resolved['package'];
        $activeMembership = $resolved['membershipStatus']['activeMembership'];
        $packageId = $ptPackage->id;
        $trainerInputId = (int) $request->input('trainer_id', 1);
        $bankId = $request->input('bank_id');

        $selectedTrainer = User::where('role', 'trainer')->where('id', $trainerInputId)->first()
            ?? User::where('role', 'trainer')->where('email', 'rama@gym.test')->first()
            ?? User::where('role', 'trainer')->first();
        $trainerId = $selectedTrainer?->id ?? $trainerInputId;

        $uniqueCode = (int) $request->input('unique_code', 0);
        if ($uniqueCode < 100 || $uniqueCode > 999) {
            $uniqueCode = random_int(100, 999);
        }
        $subtotal = (float) $ptPackage->price;
        $totalAmount = (int) ($subtotal + $uniqueCode);

        $bank = Bank::where('status', 'active')->find($bankId) ?? Bank::where('status', 'active')->first();
        if (! $bank) {
            $bank = Bank::create([
                'name' => 'BCA',
                'account_number' => '8271 0812 3456 7890',
                'account_holder' => 'FitCore Athletic Indonesia',
                'status' => 'active',
            ]);
        }

        do {
            $invoiceId = 'INV-PT-'.strtoupper(Str::random(8));
        } while (Payment::where('invoice_id', $invoiceId)->exists());

        $bankDestination = "{$bank->name} ({$bank->account_number} a.n. {$bank->account_holder})";

        $payment = Payment::create([
            'invoice_id' => $invoiceId,
            'member_id' => $user->id,
            'trainer_id' => $trainerId,
            'membership_id' => $activeMembership?->id,
            'package_id' => $ptPackage->id,
            'pt_package_id' => $ptPackage->id,
            'package_type' => 'pt_session',
            'payment_type' => 'pt_package',
            'bank_id' => $bank->id,
            'bank_destination' => $bankDestination,
            'amount' => $totalAmount,
            'status' => 'pending',
        ]);

        $targetRoute = $this->isMobileFlow($request)
            ? 'mobile.member.pt-packages.upload-payment'
            : 'member.pt-packages.upload-payment';

        return redirect()->route($targetRoute, [
            'payment' => $payment->id,
            'trainer_id' => $trainerId,
            'package_id' => $packageId,
        ])->with('success', 'Pesanan berhasil dibuat. Silakan transfer dan unggah bukti pembayaran.');
    }

    /**
     * Langkah 4: Halaman Upload Bukti Pembayaran
     */
    public function uploadPayment(Request $request, $paymentId = null): View
    {
        $payment = null;
        if ($paymentId && is_numeric($paymentId)) {
            $payment = Payment::with(['bank', 'ptPackage'])->findOrFail($paymentId);
            if ($payment->member_id !== $request->user()?->id && $request->user()?->role !== 'admin') {
                abort(403, 'Anda tidak memiliki akses ke transaksi ini.');
            }
        }

        $orderNumber = $payment?->invoice_id ?? ('#PT-'.date('Y').'-0000');
        $trainerId = (int) $request->query('trainer_id', $payment?->trainer_id ?? 0);
        $trainer = User::where('role', 'trainer')->where('id', $trainerId)->first()
            ?? ($payment?->trainer_id ? User::find($payment->trainer_id) : null)
            ?? User::where('role', 'trainer')->where('email', 'rama@gym.test')->first()
            ?? User::where('role', 'trainer')->first();
        $trainerName = $trainer?->name ?? 'Pelatih FitCore';

        $packageName = $payment?->ptPackage?->name ?? 'Paket Personal Trainer FitCore';
        $packageSubtext = $payment?->ptPackage?->pt_session_count
            ? "{$payment->ptPackage->pt_session_count} Sesi Personal Trainer FitCore"
            : 'Paket Sesi Personal Trainer FitCore';
        $uniqueCode = (int) $request->query('unique_code', 0);
        if ($payment) {
            $basePrice = $payment->ptPackage ? (float) $payment->ptPackage->price : (float) $payment->amount;
            $uniqueCode = max(0, (int) ($payment->amount - $basePrice));
        }
        if ($uniqueCode <= 0) {
            $uniqueCode = random_int(100, 999);
        }
        $totalAmount = $payment ? $payment->amount : $uniqueCode;
        $packagePrice = $payment ? max(0, $payment->amount - $uniqueCode) : 0;

        $bank = $payment?->bank ?? (object) [
            'name' => 'Bank BCA',
            'account_number' => '8271 0812 3456 7890',
            'account_holder' => 'FitCore Athletic Indonesia',
            'code' => 'BCA 014',
        ];

        return view('member.pt-upload-payment', compact(
            'payment',
            'orderNumber',
            'trainerName',
            'packageName',
            'packageSubtext',
            'packagePrice',
            'uniqueCode',
            'totalAmount',
            'bank'
        ));
    }

    /**
     * Proses kirim bukti pembayaran (Langkah 4)
     */
    public function submitPaymentProof(Request $request, $paymentId = null): RedirectResponse|JsonResponse
    {
        $limits = ImageUploadService::getUploadLimits();

        $request->validate([
            'proof_image' => ['required', 'file', 'image', 'mimes:jpeg,jpg,png,webp', 'max:'.$limits['effective_max_kb']],
            'sender_name' => ['required', 'string', 'max:255'],
            'sender_bank' => ['nullable', 'string', 'max:255'],
        ], [
            'proof_image.required' => 'Foto atau berkas bukti transfer wajib diunggah.',
            'proof_image.image' => 'Berkas bukti pembayaran harus berupa gambar.',
            'proof_image.mimes' => 'Format berkas bukti pembayaran harus berupa JPG, JPEG, PNG, atau WEBP.',
            'proof_image.max' => "Ukuran berkas bukti pembayaran maksimal {$limits['effective_max_label']}.",
            'proof_image.uploaded' => "Berkas bukti pembayaran gagal diunggah karena melebihi batas maksimal server ({$limits['effective_max_label']}).",
            'sender_name.required' => 'Nama pengirim / pemilik rekening wajib diisi.',
        ]);

        $payment = null;
        if ($paymentId && is_numeric($paymentId)) {
            $payment = Payment::findOrFail($paymentId);
            if ($payment->member_id !== $request->user()?->id && $request->user()?->role !== 'admin') {
                abort(403, 'Anda tidak memiliki akses ke transaksi ini.');
            }
            if ($payment->status !== 'pending') {
                $statusMsg = 'Bukti pembayaran hanya dapat diunggah untuk transaksi yang berstatus menunggu verifikasi.';
                if ($request->expectsJson()) {
                    return response()->json(['status' => 'error', 'message' => $statusMsg], 422);
                }

                return back()->with('error', $statusMsg);
            }
        }

        $file = $request->file('proof_image');
        $proofPath = $file
            ? $this->imageUploadService->storeCompressedPaymentProof(
                file: $file,
                directory: 'payment-proofs',
                oldProofPath: $payment?->proof_image_path,
                fallbackToRawStore: true
            )
            : null;
        $proofUrl = $proofPath ? Storage::url($proofPath) : null;
        $bankSender = $request->filled('sender_bank')
            ? $request->input('sender_name').' ('.$request->input('sender_bank').')'
            : $request->input('sender_name');

        if ($payment) {
            $payment->update([
                'proof_image_path' => $proofPath,
                'proof_image_url' => $proofUrl,
                'bank_sender' => $bankSender,
                'transfer_date' => now('Asia/Jakarta'),
            ]);

            $admins = User::where('role', 'admin')->get();
            if ($admins->isNotEmpty()) {
                Notification::send($admins, new AdminNewPaymentNotification($payment));
            }
        }

        $isMobile = $this->isMobileFlow($request);
        $successMessage = 'Bukti pembayaran berhasil diunggah! Tim admin akan memverifikasi dalam maksimal 1x24 jam.';
        $redirectUrl = $payment
            ? route($isMobile ? 'mobile.member.packages.payment-status' : 'member.membership.payment-status', $payment->id)
            : route($this->ptPackagesIndexRoute($request));

        if ($request->expectsJson()) {
            $request->session()->flash('success', $successMessage);

            return response()->json([
                'status' => 'success',
                'message' => $successMessage,
                'redirect' => $redirectUrl,
            ]);
        }

        return redirect()->to($redirectUrl)->with('success', $successMessage);
    }

    /**
     * Process the purchase of a PT package.
     * Validates active membership, quota threshold, and package validity duration.
     */
    public function buy(BuyPtPackageRequest $request): JsonResponse|RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validated();

        $ptPackage = PtPackage::where('id', $validated['pt_package_id'])
            ->where('status', 'active')
            ->first();

        if (! $ptPackage) {
            $msg = 'Paket PT yang dipilih tidak ditemukan atau sedang tidak aktif.';
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $msg], 404);
            }

            return back()->with('error', $msg);
        }

        $bank = Bank::where('id', $validated['bank_id'])
            ->where('status', 'active')
            ->first();

        if (! $bank) {
            $msg = 'Bank tujuan pembayaran tidak aktif.';
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $msg], 422);
            }

            return back()->with('error', $msg);
        }

        $membershipStatus = $this->eligibilityService->getMembershipStatus($user);
        $activeRemainingSessions = $this->eligibilityService->getActiveRemainingSessions($user);
        $eligibility = $this->eligibilityService->evaluatePackage($ptPackage, $membershipStatus, $activeRemainingSessions);

        if (! $eligibility['eligible']) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $eligibility['reason'],
                    'required_days' => $eligibility['required_days'],
                    'remaining_days' => $eligibility['remaining_days'],
                ], 422);
            }

            return back()->with('error', $eligibility['reason']);
        }

        $activeMembership = $membershipStatus['activeMembership'];
        $today = now(PtPackageEligibilityService::TIMEZONE)->startOfDay();

        $proofPath = null;
        if ($request->hasFile('proof_image')) {
            $proofPath = $this->imageUploadService->storeCompressedPaymentProof(
                file: $request->file('proof_image'),
                directory: 'payment-proofs',
                fallbackToRawStore: true
            );
        }

        [$payment, $quota] = DB::transaction(function () use (
            $user,
            $activeMembership,
            $ptPackage,
            $bank,
            $today,
            $proofPath,
            $validated
        ) {
            do {
                $invoiceId = 'INV-PT-'.strtoupper(Str::random(8));
            } while (Payment::where('invoice_id', $invoiceId)->exists());

            $bankDestination = "{$bank->name} ({$bank->account_number} a.n. {$bank->account_holder})";
            $proofUrl = $proofPath ? Storage::url($proofPath) : null;

            $payment = Payment::create([
                'invoice_id' => $invoiceId,
                'member_id' => $user->id,
                'trainer_id' => $validated['trainer_id'] ?? User::where('role', 'trainer')->first()?->id,
                'membership_id' => $activeMembership?->id,
                'package_id' => $ptPackage->id,
                'pt_package_id' => $ptPackage->id,
                'package_type' => 'pt_session',
                'payment_type' => 'pt_package',
                'bank_id' => $bank->id,
                'bank_destination' => $bankDestination,
                'bank_sender' => $user->name,
                'amount' => $ptPackage->price,
                'proof_image_path' => $proofPath,
                'proof_image_url' => $proofUrl,
                'transfer_date' => now('Asia/Jakarta'),
                'status' => 'pending',
            ]);

            $quota = MemberPtQuota::create([
                'member_id' => $user->id,
                'membership_id' => $activeMembership?->id,
                'pt_package_id' => $ptPackage->id,
                'trainer_id' => $payment->trainer_id,
                'source' => 'purchase',
                'total_sessions' => $ptPackage->pt_session_count,
                'used_sessions' => 0,
                'remaining_sessions' => $ptPackage->pt_session_count,
                'start_date' => $today->toDateString(),
                'end_date' => $today->copy()->addDays(max(0, $ptPackage->validity_days - 1))->toDateString(),
                'status' => 'active',
            ]);

            if ($payment->trainer_id && ! $user->memberProfile?->trainer_id) {
                $user->assignPtTrainer((int) $payment->trainer_id);
            }

            return [$payment, $quota];
        });

        $successMessage = "Pembelian paket {$ptPackage->name} berhasil! Kuota {$ptPackage->pt_session_count} sesi PT telah ditambahkan.";

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $successMessage,
                'payment' => $payment->load(['bank', 'ptPackage']),
                'quota' => $quota->load('ptPackage'),
            ], 201);
        }

        return back()->with('success', $successMessage);
    }

    /**
     * Resolve and validate the requested PT package, active membership, and quota threshold across checkout steps.
     *
     * @return array{package: PtPackage, membershipStatus: array{activeMembership: ?Membership, remainingDays: int, effectiveEndDate: ?CarbonImmutable}}|RedirectResponse
     */
    private function resolveEligiblePackage(Request $request, mixed $packageId): array|RedirectResponse
    {
        $indexRoute = $this->ptPackagesIndexRoute($request);

        if (! $packageId || ! is_numeric($packageId)) {
            return redirect()->route($indexRoute)
                ->with('error', 'Paket PT tidak valid. Silakan pilih paket sesi PT yang tersedia.');
        }

        $package = PtPackage::find((int) $packageId);
        if (! $package) {
            return redirect()->route($indexRoute)
                ->with('error', 'Paket PT yang dipilih tidak ditemukan.');
        }

        if ($package->status !== 'active') {
            return redirect()->route($indexRoute)
                ->with('error', 'Paket PT yang dipilih sedang tidak aktif dan tidak dapat dibeli.');
        }

        $user = $request->user();
        $membershipStatus = $this->eligibilityService->getMembershipStatus($user);
        $activeRemainingSessions = $this->eligibilityService->getActiveRemainingSessions($user);
        $eligibility = $this->eligibilityService->evaluatePackage($package, $membershipStatus, $activeRemainingSessions);

        if (! $eligibility['eligible']) {
            return redirect()->route($indexRoute)
                ->with('error', $eligibility['reason']);
        }

        return [
            'package' => $package,
            'membershipStatus' => $membershipStatus,
        ];
    }

    /**
     * Determine whether the current request belongs to the mobile portal flow.
     */
    private function isMobileFlow(Request $request): bool
    {
        return $request->is('m/*')
            || $request->routeIs('mobile.*')
            || $request->boolean('is_mobile')
            || str_contains(url()->previous(), '/m/');
    }

    /**
     * Resolve the PT packages index route name for desktop or mobile flow.
     */
    private function ptPackagesIndexRoute(Request $request): string
    {
        return $this->isMobileFlow($request)
            ? 'mobile.member.pt-packages.index'
            : 'member.pt-packages.index';
    }
}
