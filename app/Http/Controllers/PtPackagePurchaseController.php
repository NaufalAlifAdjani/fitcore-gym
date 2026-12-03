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
    ) {}

    /**
     * Display the list of available PT packages for members.
     * Evaluates member's active membership status and inclusive remaining days.
     */
    public function index(Request $request): View|JsonResponse
    {
        $user = $request->user();
        $membershipStatus = $this->eligibilityService->getMembershipStatus($user);
        $activeMembership = $membershipStatus['activeMembership'];
        $remainingDays = $membershipStatus['remainingDays'];
        $effectiveEndDate = $membershipStatus['effectiveEndDate'];

        // Ambil seluruh paket aktif beserta evaluasi kelayakannya terhadap sisa masa aktif membership
        $allPackages = PtPackage::where('status', 'active')
            ->orderBy('pt_session_count')
            ->get();

        $packageStatuses = $allPackages->mapWithKeys(
            fn (PtPackage $pkg): array => [$pkg->id => $this->eligibilityService->evaluatePackage($pkg, $membershipStatus)]
        );

        $packages = $allPackages
            ->filter(fn (PtPackage $pkg): bool => (bool) ($packageStatuses[$pkg->id]['eligible'] ?? false))
            ->values();

        $hasHiddenPackages = $allPackages->count() > $packages->count();

        $banks = Bank::where('status', 'active')
            ->orderBy('name')
            ->get();

        $myQuotas = $user->ptQuotas()
            ->with('ptPackage')
            ->latest()
            ->get();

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
                'banks' => $banks,
                'my_quotas' => $myQuotas,
            ]);
        }

        return view('member.pt-packages', compact(
            'packages',
            'allPackages',
            'packageStatuses',
            'hasHiddenPackages',
            'banks',
            'activeMembership',
            'remainingDays',
            'effectiveEndDate',
            'myQuotas',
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

        $trainers = [
            [
                'id' => 1,
                'name' => 'Coach Rama Prasetya',
                'title' => 'Coach Rama Prasetya, CSCS',
                'specialization' => 'Hypertrophy & Strength Conditioning',
                'photo' => asset('images/trainers/coach-rama.jpg'),
                'is_active_highlight' => true,
            ],
            [
                'id' => 2,
                'name' => 'Coach Sarah Jenkins',
                'title' => 'Coach Sarah Jenkins, CPT',
                'specialization' => 'Fat Loss & Functional Mobility',
                'photo' => asset('images/trainers/coach-sarah.jpg'),
                'is_active_highlight' => false,
            ],
            [
                'id' => 3,
                'name' => 'Coach Dimas Pratama',
                'title' => 'Coach Dimas Pratama, CSCS',
                'specialization' => 'Powerlifting & Athletic Performance',
                'photo' => asset('images/trainers/coach-dimas.jpg'),
                'is_active_highlight' => false,
            ],
            [
                'id' => 4,
                'name' => 'Coach Maya Anindita',
                'title' => 'Coach Maya Anindita, RYT',
                'specialization' => 'Calisthenics, Yoga & Flexibility',
                'photo' => asset('images/trainers/coach-maya.jpg'),
                'is_active_highlight' => false,
            ],
        ];

        $dbTrainers = User::where('role', 'trainer')
            ->with(['trainerProfile'])
            ->get()
            ->keyBy('id');

        foreach ($trainers as &$trainerItem) {
            $dbTrainer = $dbTrainers->get($trainerItem['id']);
            if ($dbTrainer) {
                $summary = $dbTrainer->getWorkingScheduleSummary();
            } else {
                $summary = [
                    'days_label' => 'Senin – Sabtu',
                    'periods' => ['morning', 'afternoon', 'evening'],
                    'periods_label' => 'Pagi – Malam',
                    'has_custom_schedule' => false,
                ];
            }
            $trainerItem['days_label'] = $summary['days_label'];
            $trainerItem['periods'] = $summary['periods'];
            $trainerItem['periods_label'] = $summary['periods_label'];
        }
        unset($trainerItem);

        return view('member.pt-select-trainer', compact('trainers', 'packageId', 'sessionCount', 'selectedPackage'));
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

        $selectedPackage = $resolved['package'];
        $packageId = $selectedPackage->id;
        $trainerId = (int) $request->query('trainer_id', 1);

        $trainers = [
            1 => 'Coach Rama Prasetya',
            2 => 'Coach Sarah Jenkins',
            3 => 'Coach Dimas Pratama',
            4 => 'Coach Maya Anindita',
        ];
        $selectedTrainerName = $trainers[$trainerId] ?? 'Coach Rama Prasetya';

        $packageName = $selectedPackage->name;
        $sessionCount = (int) $selectedPackage->pt_session_count;
        $validityDays = (int) $selectedPackage->validity_days;
        $subtotal = (float) $selectedPackage->price;

        $uniqueCode = random_int(100, 999);
        $totalAmount = (int) ($subtotal + $uniqueCode);

        $banks = Bank::where('status', 'active')->orderBy('id')->get();
        if ($banks->isEmpty()) {
            $banks = collect([
                (object) ['id' => 1, 'name' => 'Bank BCA', 'account_number' => '8271 0812 3456 7890', 'account_holder' => 'PT MAXFIT INDONESIA PERFORMA'],
                (object) ['id' => 2, 'name' => 'Bank Mandiri', 'account_number' => '1370 0192 8374 6500', 'account_holder' => 'PT MAXFIT INDONESIA PERFORMA'],
                (object) ['id' => 3, 'name' => 'Bank BNI', 'account_number' => '0912 3847 5610 2938', 'account_holder' => 'PT MAXFIT INDONESIA PERFORMA'],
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
            'banks'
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
        $trainerId = (int) $request->input('trainer_id', 1);
        $bankId = $request->input('bank_id');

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
                'account_holder' => 'PT MAXFIT INDONESIA PERFORMA',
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

        $targetRoute = ($request->routeIs('mobile.*') || str_contains(url()->previous(), '/m/'))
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
            $payment = Payment::with(['bank', 'ptPackage'])->find($paymentId);
        }

        $orderNumber = $payment?->invoice_id ?? ($payment ? ('#PT-'.date('Y').'-'.str_pad($payment->id, 4, '0', STR_PAD_LEFT)) : '#PT-2024-8849');
        $trainerId = (int) $request->query('trainer_id', 1);
        $trainers = [
            1 => 'Coach Rama Prasetya',
            2 => 'Coach Sarah Jenkins',
            3 => 'Coach Dimas Pratama',
            4 => 'Coach Maya Anindita',
        ];
        $trainerName = $trainers[$trainerId] ?? 'Coach Rama Prasetya';

        $packageName = $payment?->ptPackage?->name ?? 'Paket Performance Pro';
        $packageSubtext = '12 Sesi Pelatihan Terstruktur + Monitoring InBody Bulanan';
        $uniqueCode = (int) $request->query('unique_code', 0);
        if ($payment) {
            $basePrice = $payment->ptPackage ? (float) $payment->ptPackage->price : 3000000;
            $uniqueCode = max(0, (int) ($payment->amount - $basePrice));
        }
        if ($uniqueCode <= 0) {
            $uniqueCode = random_int(100, 999);
        }
        $totalAmount = $payment ? $payment->amount : (3000000 + $uniqueCode);
        $packagePrice = $payment ? max(0, $payment->amount - $uniqueCode) : 3000000;

        $bank = $payment?->bank ?? (object) [
            'name' => 'BANK CENTRAL ASIA (BCA)',
            'account_number' => '8271 0812 3456 7890',
            'account_holder' => 'PT MAXFIT INDONESIA PERFORMA',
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
    public function submitPaymentProof(Request $request, $paymentId = null): RedirectResponse
    {
        $request->validate([
            'proof_image' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'sender_name' => ['required', 'string', 'max:255'],
            'sender_bank' => ['required', 'string', 'max:255'],
        ]);

        $file = $request->file('proof_image');
        $proofPath = $file ? $file->store('payment-proofs', 'public') : null;
        $proofUrl = $proofPath ? Storage::url($proofPath) : null;
        $bankSender = $request->input('sender_name').' ('.$request->input('sender_bank').')';

        $payment = null;
        if ($paymentId && is_numeric($paymentId)) {
            $payment = Payment::find($paymentId);
            if ($payment) {
                $payment->update([
                    'proof_image_path' => $proofPath,
                    'proof_image_url' => $proofUrl,
                    'bank_sender' => $bankSender,
                    'transfer_date' => now(),
                ]);

                $admins = User::where('role', 'admin')->get();
                if ($admins->isNotEmpty()) {
                    Notification::send($admins, new AdminNewPaymentNotification($payment));
                }
            }
        }

        return redirect()->route($this->ptPackagesIndexRoute($request))
            ->with('success', 'Bukti pembayaran berhasil diunggah! Tim finance akan memverifikasi dalam 1×24 jam.');
    }

    /**
     * Process the purchase of a PT package.
     * Validates active membership and package validity duration against remaining membership days.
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
        $eligibility = $this->eligibilityService->evaluatePackage($ptPackage, $membershipStatus);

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
            $proofPath = $request->file('proof_image')->store('payment-proofs', 'public');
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
                'transfer_date' => now(),
                'status' => 'pending',
            ]);

            $quota = MemberPtQuota::create([
                'member_id' => $user->id,
                'membership_id' => $activeMembership?->id,
                'pt_package_id' => $ptPackage->id,
                'source' => 'purchase',
                'total_sessions' => $ptPackage->pt_session_count,
                'used_sessions' => 0,
                'remaining_sessions' => $ptPackage->pt_session_count,
                'start_date' => $today->toDateString(),
                'end_date' => $today->copy()->addDays(max(0, $ptPackage->validity_days - 1))->toDateString(),
                'status' => 'active',
            ]);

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
     * Resolve and validate the requested PT package and member eligibility across checkout steps.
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

        $membershipStatus = $this->eligibilityService->getMembershipStatus($request->user());
        $eligibility = $this->eligibilityService->evaluatePackage($package, $membershipStatus);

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
     * Resolve the PT packages index route name for desktop or mobile flow.
     */
    private function ptPackagesIndexRoute(Request $request): string
    {
        return ($request->routeIs('mobile.*') || str_contains(url()->previous(), '/m/'))
            ? 'mobile.member.pt-packages.index'
            : 'member.pt-packages.index';
    }
}
