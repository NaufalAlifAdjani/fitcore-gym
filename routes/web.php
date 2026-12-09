<?php

use App\Enums\PtSessionStatus;
use App\Http\Controllers\Admin\AdminActivityLogController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminManagementController;
use App\Http\Controllers\Admin\DashboardExportController;
use App\Http\Controllers\Admin\MemberManagementController;
use App\Http\Controllers\Admin\MembershipPackageController;
use App\Http\Controllers\Admin\PaymentVerificationController;
use App\Http\Controllers\Admin\PtManagementController;
use App\Http\Controllers\Admin\PtPackageController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\WalkInVisitController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\CheckInController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\Member\DashboardController as MemberDashboardController;
use App\Http\Controllers\Member\MembershipPackageController as MemberMembershipPackageController;
use App\Http\Controllers\Member\TransactionHistoryController;
use App\Http\Controllers\MemberCardController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PtPackagePurchaseController;
use App\Http\Controllers\PtSessionController;
use App\Http\Controllers\PtSessionSlotController;
use App\Http\Controllers\PushSubscriptionController;
use App\Http\Controllers\QrTokenController;
use App\Http\Controllers\Trainer\CardController as TrainerCardController;
use App\Http\Controllers\Trainer\ClientController as TrainerClientController;
use App\Http\Controllers\Trainer\CommissionController as TrainerCommissionController;
use App\Http\Controllers\Trainer\DashboardController as TrainerDashboardController;
use App\Livewire\Trainer\Sessions\Index as TrainerSessionsIndex;
use App\Models\MemberPtQuota;
use App\Models\MembershipPackage;
use App\Models\Payment;
use App\Models\PtSession;
use App\Support\RedirectUrlHelper;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

Route::get('/', [LandingController::class, 'index'])->name('landing.index');
Route::get('/packages', [LandingController::class, 'packages'])->name('landing.packages');
Route::get('/pt-pricing', [LandingController::class, 'ptPricing'])->name('landing.pt-pricing');
Route::get('/trainers', [LandingController::class, 'trainers'])->name('landing.trainers');
Route::get('/about', [LandingController::class, 'about'])->name('landing.about');

Route::get('/dashboard', function (Request $request) {
    $role = auth()->user()?->role;

    $targetRoute = match ($role) {
        'owner' => 'admin.dashboard',
        'admin' => 'admin.checkin.index',
        'trainer' => 'trainer.dashboard',
        default => 'member.dashboard',
    };

    $redirect = redirect()->route($targetRoute, $request->query());

    if ($request->has('verified') || session('verified')) {
        $redirect->with('verified', true)
            ->with('success', session('success') ?? 'Email Anda berhasil diverifikasi! Selamat datang di FitCore Gym.');
    }

    return $redirect;
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Notifications
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])
        ->name('notifications.mark-all-read');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])
        ->name('notifications.read');

    // Push Subscriptions
    Route::get('/push-subscriptions/vapid-public-key', [PushSubscriptionController::class, 'vapidPublicKey'])
        ->name('push-subscriptions.vapid-public-key');
    Route::post('/push-subscriptions', [PushSubscriptionController::class, 'store'])
        ->name('push-subscriptions.store');
    Route::delete('/push-subscriptions', [PushSubscriptionController::class, 'destroy'])
        ->name('push-subscriptions.destroy');

    // Member Dashboard
    Route::get('/member/dashboard', [MemberDashboardController::class, 'index'])
        ->middleware('can:access-member-dashboard')
        ->name('member.dashboard');

    // Member Membership Package, Checkout, Upload Proof, and Payment Status routes
    Route::prefix('membership')->name('member.membership.')->controller(MemberMembershipPackageController::class)->group(function () {
        Route::get('/packages', 'index')->name('packages');
        Route::get('/checkout/{package}', 'checkout')->middleware('profile.complete')->name('checkout');
        Route::get('/upload-proof/{package}', 'uploadProof')->middleware('profile.complete')->name('upload-proof');
        Route::post('/upload-proof/{package}', 'processPayment')->middleware('profile.complete')->name('upload-proof.store');
        Route::post('/checkout/{package}', 'processPayment')->middleware('profile.complete')->name('process-payment');
        Route::get('/payment-status/{payment}', 'paymentStatus')->name('payment-status');
    });

    // PT Session Booking routes
    Route::get('/pt-sessions/slots', [PtSessionSlotController::class, 'slots'])
        ->name('pt-sessions.slots');
    Route::get('/pt-sessions/availability', [PtSessionSlotController::class, 'availability'])
        ->name('pt-sessions.availability');
    Route::get('/pt-sessions/trainers-availability', [PtSessionSlotController::class, 'trainersAvailability'])
        ->name('pt-sessions.trainers-availability');

    Route::get('/pt-sessions', [PtSessionController::class, 'index'])
        ->name('pt-sessions.index');
    Route::get('/pt-sessions/create', [PtSessionController::class, 'create'])
        ->name('pt-sessions.create');
    Route::post('/pt-sessions', [PtSessionController::class, 'store'])
        ->name('pt-sessions.store');

    Route::get('/pt-sessions/{ptSession}', function (PtSession $ptSession) {
        return redirect()->route('pt-sessions.index');
    })->name('pt-sessions.show');

    Route::get('/pt-sessions/{ptSession}/edit', [PtSessionController::class, 'edit'])
        ->name('pt-sessions.edit');
    Route::put('/pt-sessions/{ptSession}', [PtSessionController::class, 'update'])
        ->name('pt-sessions.update');
    Route::patch('/pt-sessions/{ptSession}/cancel', [PtSessionController::class, 'cancel'])
        ->name('pt-sessions.cancel');

    // Member Transaction History
    Route::prefix('member/riwayat-transaksi')->name('member.riwayat-transaksi.')->controller(TransactionHistoryController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/{payment}/invoice', 'invoice')->name('invoice');
    });

    Route::get('/member/payments/{payment}/invoice/download', [TransactionHistoryController::class, 'invoice'])
        ->name('member.payments.invoice.download');
});

Route::middleware(['auth', 'role:trainer'])->prefix('trainer')->name('trainer.')->group(function () {
    Route::get('/dashboard', [TrainerDashboardController::class, 'index'])->name('dashboard');
    Route::post('/sessions/{ptSession}/confirm', [TrainerDashboardController::class, 'confirmSession'])->name('sessions.confirm');
    Route::post('/sessions/{ptSession}/reject', [TrainerDashboardController::class, 'rejectSession'])->name('sessions.reject');
    Route::get('/jadwal-sesi', TrainerSessionsIndex::class)->name('sessions.index');
    Route::get('/klien-saya', [TrainerClientController::class, 'index'])->name('clients.index');
    Route::get('/klien-saya/{member}', [TrainerClientController::class, 'show'])->whereNumber('member')->name('clients.show');
    Route::post('/sessions/{ptSession}/complete', [TrainerClientController::class, 'completeSession'])->whereNumber('ptSession')->name('sessions.complete');
    Route::get('/pendapatan-komisi', [TrainerCommissionController::class, 'index'])->name('commissions.index');
    Route::get('/card', [TrainerCardController::class, 'show'])->name('card');
    Route::post('/card/qr-token', [QrTokenController::class, 'generate'])->name('card.qr-token');
    Route::get('/card/qr-svg', [QrTokenController::class, 'svg'])->name('card.qr-svg');
});

// ── Owner-Only Routes ────────────────────────────────────────────────────────
Route::middleware(['auth', 'can:access-admin-dashboard'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/export', DashboardExportController::class)->name('dashboard.export');
});

Route::middleware(['auth', 'can:manage-membership-packages'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/packages', [MembershipPackageController::class, 'index'])->name('packages.index');
    Route::post('/packages', [MembershipPackageController::class, 'store'])->name('packages.store');
    Route::put('/packages/{package}', [MembershipPackageController::class, 'update'])->name('packages.update');
    Route::patch('/packages/{package}/toggle-status', [MembershipPackageController::class, 'toggleStatus'])->name('packages.toggle-status');
});

Route::middleware(['auth', 'can:manage-pt-packages'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/pt-packages', [PtPackageController::class, 'index'])->name('pt-packages.index');
    Route::post('/pt-packages', [PtPackageController::class, 'store'])->name('pt-packages.store');
    Route::put('/pt-packages/{ptPackage}', [PtPackageController::class, 'update'])->name('pt-packages.update');
    Route::patch('/pt-packages/{ptPackage}/toggle-status', [PtPackageController::class, 'toggleStatus'])->name('pt-packages.toggle-status');
    Route::get('/pt-sessions', [PtPackageController::class, 'index'])->name('pt-sessions.index');
});

Route::middleware(['auth', 'can:manage-trainers'])->prefix('admin')->name('admin.')->group(function () {
    // Manajemen Personal Trainer
    Route::prefix('pt-management')->name('trainers.')->controller(PtManagementController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::get('/export', 'export')->name('export');
        Route::get('/{trainer}', 'show')->name('show');
        Route::put('/{trainer}', 'update')->name('update');
        Route::patch('/{trainer}/toggle-status', 'toggleStatus')->name('toggle-status');
        Route::delete('/{trainer}', 'destroy')->name('destroy');
    });
});

Route::middleware(['auth', 'can:manage-admins'])->prefix('admin')->name('admin.')->group(function () {
    // Manajemen Akun Admin (Khusus Owner)
    Route::prefix('admin-management')->name('admins.')->controller(AdminManagementController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::put('/{admin}', 'update')->whereNumber('admin')->name('update');
        Route::patch('/{admin}/toggle-status', 'toggleStatus')->whereNumber('admin')->name('toggle-status');
        Route::delete('/{admin}', 'destroy')->whereNumber('admin')->name('destroy');
    });

    // Log Aktivitas & Shift Jaga Admin (Khusus Owner)
    Route::prefix('activity-logs')->name('activity-logs.')->controller(AdminActivityLogController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/export', 'export')->name('export');
    });
});

Route::middleware(['auth', 'can:manage-settings'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('/settings/operational', [SettingController::class, 'updateOperational'])->name('settings.operational.update');
    Route::put('/settings/profile', [SettingController::class, 'updateGymProfile'])->name('settings.profile.update');
    Route::post('/settings/banks', [SettingController::class, 'storeBank'])->name('settings.banks.store');
    Route::put('/settings/banks/{bank}', [SettingController::class, 'updateBank'])->name('settings.banks.update');
    Route::delete('/settings/banks/{bank}', [SettingController::class, 'destroyBank'])->name('settings.banks.destroy');
});

// ── Operational Routes (Owner & Admin) ───────────────────────────────────────
Route::middleware(['auth', 'can:verify-payments'])->prefix('admin')->name('admin.')->group(function () {
    Route::prefix('verifikasi-pembayaran')
        ->name('payments.')
        ->controller(PaymentVerificationController::class)
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/{id}', 'show')->whereNumber('id')->name('show');
            Route::post('/{id}/approve', 'approve')->whereNumber('id')->name('approve');
            Route::post('/{id}/reject', 'reject')->whereNumber('id')->name('reject');
        });
});

Route::middleware(['auth', 'can:manage-members'])->prefix('admin')->name('admin.')->group(function () {
    // Manajemen Member
    Route::prefix('member-management')->name('members.')->controller(MemberManagementController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::get('/export', 'export')->name('export');
        Route::get('/{member}', 'show')->whereNumber('member')->name('show');
        Route::put('/{member}', 'update')->whereNumber('member')->name('update');
        Route::patch('/{member}/deactivate', 'deactivate')->whereNumber('member')->name('deactivate');
        Route::delete('/{member}', 'destroy')->whereNumber('member')->name('destroy');
    });
    Route::view('/help', 'admin.placeholder', ['title' => 'Bantuan & SOP'])->name('help.index');
});

Route::middleware(['auth', 'can:manage-walk-in'])->prefix('admin')->name('admin.')->group(function () {
    // Tamu Harian / Walk-In (Owner & Admin)
    Route::prefix('walk-in')->name('walk-in.')->controller(WalkInVisitController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::get('/export', 'export')->name('export');
    });
});

Route::middleware(['auth', 'can:delete-walk-in'])->prefix('admin')->name('admin.')->group(function () {
    Route::delete('/walk-in/{walkInVisit}', [WalkInVisitController::class, 'destroy'])
        ->whereNumber('walkInVisit')
        ->name('walk-in.destroy');
});

/*
|--------------------------------------------------------------------------
| Member Routes
|--------------------------------------------------------------------------
| The Digital Member Card and PT Package Purchase are accessible by members.
*/
Route::middleware(['auth', 'role:member'])->name('member.')->group(function () {
    Route::get('/member/card', [MemberCardController::class, 'show'])->name('card');
    // Dynamic QR token endpoints — POST to prevent caching; GET for SVG render
    Route::post('/member/card/qr-token', [QrTokenController::class, 'generate'])->name('card.qr-token');
    Route::get('/member/card/qr-svg', [QrTokenController::class, 'svg'])->name('card.qr-svg');
    Route::get('/member/pt-packages', [PtPackagePurchaseController::class, 'index'])->name('pt-packages.index');
    Route::get('/member/pt-packages/select-trainer', [PtPackagePurchaseController::class, 'selectTrainer'])->name('pt-packages.select-trainer');
    Route::get('/member/pt-packages/checkout', [PtPackagePurchaseController::class, 'checkout'])->name('pt-packages.checkout');
    Route::post('/member/pt-packages/checkout', [PtPackagePurchaseController::class, 'processCheckout'])->name('pt-packages.process-checkout');
    Route::get('/member/pt-packages/upload-payment/{payment?}', [PtPackagePurchaseController::class, 'uploadPayment'])->name('pt-packages.upload-payment');
    Route::post('/member/pt-packages/upload-payment/{payment?}', [PtPackagePurchaseController::class, 'submitPaymentProof'])->name('pt-packages.submit-proof');
    Route::post('/member/pt-packages/buy', [PtPackagePurchaseController::class, 'buy'])->name('pt-packages.buy');
});

/*
|--------------------------------------------------------------------------
| Scanner Check-in Routes (Owner & Admin Only)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'can:access-checkin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/check-in', [CheckInController::class, 'index'])->name('check-in.index');
    Route::get('/checkin', [CheckInController::class, 'index'])->name('checkin.index');
    Route::post('/checkin', [CheckInController::class, 'store'])->name('checkin.store');
});

Route::prefix('m')->middleware(['auth', 'role:member'])->group(function () {
    Route::get('/dashboard', function (Request $request) {
        $today = now('Asia/Jakarta')->toDateString();
        $user = $request->user()->load([
            'memberProfile',
            'memberships' => fn ($q) => $q->where('status', 'active')
                ->where('start_date', '<=', $today)
                ->where('end_date', '>=', $today)
                ->with('package')
                ->latest('end_date'),
        ]);

        $activeMembership = $user->memberships->first();
        $maxEndDate = $user->memberships()
            ->where('status', 'active')
            ->where('end_date', '>=', $today)
            ->max('end_date');

        $quota = MemberPtQuota::with('trainer.trainerProfile')
            ->where('member_id', $user->id)
            ->where('status', 'active')
            ->where('end_date', '>=', now()->toDateString())
            ->first();

        $currentTrainer = $quota?->trainer ?? $user->getCurrentPtTrainer();

        $upcomingSession = PtSession::with('trainer.trainerProfile')
            ->where('member_id', $user->id)
            ->whereIn('status', [PtSessionStatus::Confirmed->value, PtSessionStatus::Pending->value])
            ->where('session_date', '>=', now()->toDateString())
            ->orderBy('session_date', 'asc')
            ->orderBy('start_time', 'asc')
            ->first();

        return view('mobile.member.dashboard', compact('user', 'activeMembership', 'maxEndDate', 'quota', 'upcomingSession', 'currentTrainer'));
    })->name('mobile.member.dashboard');

    Route::get('/card', function (Request $request, MemberCardController $controller) {
        $view = $controller->show($request);

        return view('mobile.member.card', $view->getData());
    })->name('mobile.member.card');

    Route::get('/packages', function (Request $request, MemberMembershipPackageController $controller) {
        $view = $controller->index();

        return view('mobile.member.packages.index', $view->getData());
    })->name('mobile.member.packages');

    Route::get('/packages-catalog', function (Request $request, MemberMembershipPackageController $controller) {
        $view = $controller->index();

        return view('mobile.member.packages.index', $view->getData());
    })->name('mobile.packages.index');

    Route::get('/pt-packages', function (Request $request, PtPackagePurchaseController $controller) {
        $view = $controller->index($request);
        if ($view instanceof JsonResponse) {
            return $view;
        }

        return view('mobile.member.pt-packages.index', $view->getData());
    })->name('mobile.member.pt-packages.index');

    Route::get('/pt-packages/select-trainer', function (Request $request, PtPackagePurchaseController $controller) {
        $view = $controller->selectTrainer($request);
        if ($view instanceof RedirectResponse) {
            return $view;
        }

        return view('mobile.member.pt-packages.select-trainer', $view->getData());
    })->name('mobile.member.pt-packages.select-trainer');

    Route::get('/pt-packages/checkout', function (Request $request, PtPackagePurchaseController $controller) {
        $view = $controller->checkout($request);
        if ($view instanceof RedirectResponse) {
            return $view;
        }

        return view('mobile.member.pt-packages.checkout', $view->getData());
    })->name('mobile.member.pt-packages.checkout');

    Route::post('/pt-packages/checkout', [PtPackagePurchaseController::class, 'processCheckout'])
        ->name('mobile.member.pt-packages.process-checkout');

    Route::get('/pt-packages/upload-payment/{payment?}', function (Request $request, PtPackagePurchaseController $controller, $payment = null) {
        $view = $controller->uploadPayment($request, $payment);
        if ($view instanceof RedirectResponse) {
            return $view;
        }

        return view('mobile.member.pt-packages.upload-payment', $view->getData());
    })->name('mobile.member.pt-packages.upload-payment');

    Route::post('/pt-packages/upload-payment/{payment?}', [PtPackagePurchaseController::class, 'submitPaymentProof'])
        ->name('mobile.member.pt-packages.submit-proof');

    Route::get('/packages/{package}/checkout', function (MembershipPackage $package, Request $request, MemberMembershipPackageController $controller) {
        $view = $controller->checkout($package);
        if ($view instanceof RedirectResponse) {
            return $view;
        }

        $data = $view->getData();
        $user = $request->user();
        if ($user) {
            $payment = Payment::where('member_id', $user->id)
                ->where('package_id', $package->id)
                ->where('package_type', 'membership')
                ->where('status', 'pending')
                ->whereNull('proof_image_path')
                ->latest('id')
                ->first();

            $bank = $data['banks']->first();
            $bankDestination = $bank ? "{$bank->name} ({$bank->account_number} a.n. {$bank->account_holder})" : null;
            $uniqueCode = $data['uniqueCode'] ?? 521;
            $effectivePrice = ($package->promo_price !== null && $package->promo_price < $package->price) ? $package->promo_price : $package->price;
            $totalAmount = $effectivePrice + $uniqueCode;

            if (! $payment) {
                do {
                    $invoiceId = 'INV-'.strtoupper(Str::random(8));
                } while (Payment::where('invoice_id', $invoiceId)->exists());

                $payment = Payment::create([
                    'invoice_id' => $invoiceId,
                    'member_id' => $user->id,
                    'package_id' => $package->id,
                    'package_type' => 'membership',
                    'payment_type' => 'membership',
                    'amount' => $totalAmount,
                    'bank_id' => $bank?->id,
                    'bank_destination' => $bankDestination,
                    'status' => 'pending',
                    'proof_image_path' => null,
                    'proof_image_url' => null,
                ]);
            }
            $data['payment'] = $payment;
        }

        return view('mobile.member.packages.checkout', $data);
    })->middleware('profile.complete')->name('mobile.member.packages.checkout');

    Route::get('/payment-status/{payment}', function (Payment $payment, Request $request, MemberMembershipPackageController $controller) {
        $view = $controller->paymentStatus($payment);

        return view('mobile.member.packages.payment-status', $view->getData());
    })->name('mobile.member.packages.payment-status');

    Route::get('/pt-sessions', function (Request $request, PtSessionController $controller) {
        $view = $controller->index($request);

        return view('mobile.member.pt-sessions.index', $view->getData());
    })->name('mobile.member.pt-sessions.index');

    Route::get('/pt-sessions/booking', function (Request $request, PtSessionController $controller) {
        $view = $controller->create($request);

        return view('mobile.member.pt-sessions.create', $view->getData());
    })->name('mobile.member.pt-sessions.create');

    Route::get('/pt-sessions/{ptSession}', function (PtSession $ptSession, Request $request) {
        if ($ptSession->member_id !== $request->user()->id && ! $request->user()->isAdminOrOwner()) {
            abort(403, 'Akses ditolak.');
        }

        $ptSession->load(['trainer.trainerProfile', 'quota']);

        return view('mobile.member.pt-sessions.show', compact('ptSession'));
    })->name('mobile.member.pt-sessions.show');

    Route::get('/riwayat-transaksi', function (Request $request, TransactionHistoryController $controller) {
        $view = $controller->index($request);

        return view('mobile.member.riwayat-transaksi.index', $view->getData());
    })->name('mobile.member.riwayat-transaksi.index');

    Route::get('/riwayat-transaksi/{payment}/invoice', [TransactionHistoryController::class, 'invoice'])
        ->name('mobile.member.riwayat-transaksi.invoice');

    Route::get('/profile', [ProfileController::class, 'mobileIndex'])->name('mobile.member.profile.index');
});

Route::prefix('m/trainer')->name('mobile.trainer.')->middleware(['auth', 'role:trainer'])->group(function () {
    Route::get('/dashboard', [TrainerDashboardController::class, 'mobileDashboard'])->name('dashboard');
    Route::get('/sessions', TrainerSessionsIndex::class)->name('sessions.index');
    Route::get('/sessions/{ptSession}', [TrainerDashboardController::class, 'mobileSessionShow'])->name('sessions.show');
    Route::post('/sessions/{ptSession}/confirm', [TrainerDashboardController::class, 'confirmSession'])->name('sessions.confirm');
    Route::post('/sessions/{ptSession}/reject', [TrainerDashboardController::class, 'rejectSession'])->name('sessions.reject');
    Route::get('/clients', [TrainerDashboardController::class, 'mobileClientsIndex'])->name('clients.index');
    Route::get('/commissions', [TrainerCommissionController::class, 'index'])->name('commissions.index');
    Route::get('/profile', [TrainerDashboardController::class, 'mobileProfileIndex'])->name('profile.index');
});

Route::prefix('m')->group(function () {
    Route::get('/', [LandingController::class, 'mobileIndex'])->name('mobile.landing.index');
    Route::get('/packages-info', [LandingController::class, 'mobilePackages'])->name('mobile.landing.packages');
    Route::get('/pt-pricing', [LandingController::class, 'mobilePtPricing'])->name('mobile.landing.pt-pricing');
    Route::get('/trainers', [LandingController::class, 'mobileTrainers'])->name('mobile.landing.trainers');
    Route::get('/about', [LandingController::class, 'mobileAbout'])->name('mobile.landing.about');
});

Route::prefix('m')->middleware('guest')->group(function () {
    Route::get('/login', function (Request $request) {
        RedirectUrlHelper::storeIntendedFromRequest($request);

        return view('mobile.guest.login');
    })->name('mobile.login');

    Route::get('/register', function (Request $request) {
        RedirectUrlHelper::storeIntendedFromRequest($request);

        return view('mobile.guest.register');
    })->name('mobile.register');

    Route::get('/forgot-password', [PasswordResetLinkController::class, 'mobileCreate'])
        ->name('mobile.password.request');

    Route::get('/reset-password/{token}', [NewPasswordController::class, 'mobileCreate'])
        ->name('mobile.password.reset');
});

require __DIR__.'/auth.php';

// Fallback untuk rute /m/* yang tidak terdaftar agar tetap diproses oleh AutoRedirectMobile
Route::get('/m/{any}', function (Request $request) {
    if ($request->user()) {
        return match ($request->user()->role) {
            'owner' => redirect()->route('admin.dashboard'),
            'admin' => redirect()->route('admin.checkin.index'),
            'trainer' => redirect()->route('mobile.trainer.dashboard'),
            default => redirect()->route('mobile.member.dashboard'),
        };
    }

    return redirect()->route('mobile.landing.index');
})->where('any', '.*')->name('mobile.fallback');
