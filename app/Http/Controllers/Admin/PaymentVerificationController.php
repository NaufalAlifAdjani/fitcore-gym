<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\PaymentAlreadyProcessedException;
use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Services\AdminActivityLogger;
use App\Services\PaymentVerificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PaymentVerificationController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', Rule::in(['pending', 'verified', 'rejected'])],
            'start_date' => ['nullable', 'date_format:Y-m-d'],
            'end_date' => [
                'nullable',
                'date_format:Y-m-d',
                Rule::when($request->filled('start_date'), ['after_or_equal:start_date']),
            ],
        ]);

        $payments = Payment::query()
            ->with([
                'member:id,name,email',
                'admin:id,name',
                'membershipPackage:id,name',
                'ptPackage:id,name',
            ])
            ->when(
                filled($filters['search'] ?? null),
                function ($query) use ($filters): void {
                    $search = mb_strtolower(trim($filters['search']));

                    $query->where(function ($query) use ($search): void {
                        $query->whereRaw('LOWER(invoice_id) LIKE ?', ["%{$search}%"])
                            ->orWhereHas('member', function ($memberQuery) use ($search): void {
                                $memberQuery->whereRaw('LOWER(name) LIKE ?', ["%{$search}%"])
                                    ->orWhereRaw('LOWER(email) LIKE ?', ["%{$search}%"]);
                            });
                    });
                },
            )
            ->when(
                filled($filters['status'] ?? null),
                fn ($query) => $query->where('status', $filters['status']),
            )
            ->when(
                filled($filters['start_date'] ?? null),
                fn ($query) => $query->whereDate('transfer_date', '>=', $filters['start_date']),
            )
            ->when(
                filled($filters['end_date'] ?? null),
                fn ($query) => $query->whereDate('transfer_date', '<=', $filters['end_date']),
            )
            ->orderByRaw('CASE WHEN transfer_date IS NULL THEN 1 ELSE 0 END, transfer_date DESC')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        if ($request->expectsJson()) {
            $payments->through(fn (Payment $payment): array => $this->paymentSummary($payment));

            return response()->json($payments);
        }

        return view('admin.verifikasi-pembayaran.index', compact('payments'));
    }

    public function show(int $id): JsonResponse
    {
        $payment = Payment::query()
            ->with([
                'member:id,name,email',
                'admin:id,name',
                'membershipPackage:id,name',
                'ptPackage:id,name',
                'verificationLogs' => fn ($query) => $query->latest(),
                'verificationLogs.admin:id,name',
            ])
            ->findOrFail($id);

        return response()->json([
            'data' => [
                ...$this->paymentSummary($payment),
                'bank_sender' => $payment->bank_sender,
                'bank_destination' => $payment->bank_destination,
                'proof_image_url' => $payment->proof_image_url,
                'rejection_reason' => $payment->rejection_reason,
                'verified_at' => $payment->verified_at?->toISOString(),
                'verified_by' => $payment->admin,
                'verification_logs' => $payment->verificationLogs->map(fn ($log): array => [
                    'action' => $log->action,
                    'notes' => $log->notes,
                    'created_at' => $log->created_at?->toISOString(),
                    'admin' => $log->admin,
                ]),
            ],
        ]);
    }

    public function approve(
        Request $request,
        PaymentVerificationService $service,
        int $id,
    ): JsonResponse|RedirectResponse {
        try {
            $payment = Payment::query()->with('member:id,name')->findOrFail($id);
            $service->approvePayment(
                $payment,
                (int) $request->user()->getAuthIdentifier(),
            );
        } catch (PaymentAlreadyProcessedException $exception) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $exception->getMessage(),
                ], 409);
            }

            return back()->with('error', $exception->getMessage());
        }

        AdminActivityLogger::log(
            $request->user(),
            'payment_approved',
            'payment',
            'Menyetujui pembayaran '.($payment->invoice_id ?? '#'.$payment->id).' milik '.($payment->member?->name ?? 'Member').' (Rp '.number_format((float) $payment->amount, 0, ',', '.').').',
            $payment,
            ['invoice_id' => $payment->invoice_id, 'amount' => (float) $payment->amount],
            $request,
        );

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Pembayaran berhasil diverifikasi.',
            ]);
        }

        return back()->with('success', 'Pembayaran berhasil diverifikasi.');
    }

    public function reject(
        Request $request,
        PaymentVerificationService $service,
        int $id,
    ): JsonResponse|RedirectResponse {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:2000'],
        ]);

        try {
            $payment = Payment::query()->with('member:id,name')->findOrFail($id);
            $service->rejectPayment(
                $payment,
                $validated['reason'],
                (int) $request->user()->getAuthIdentifier(),
            );
        } catch (PaymentAlreadyProcessedException $exception) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $exception->getMessage(),
                ], 409);
            }

            return back()->with('error', $exception->getMessage());
        }

        AdminActivityLogger::log(
            $request->user(),
            'payment_rejected',
            'payment',
            'Menolak pembayaran '.($payment->invoice_id ?? '#'.$payment->id).' milik '.($payment->member?->name ?? 'Member').'. Alasan: '.$validated['reason'],
            $payment,
            ['invoice_id' => $payment->invoice_id, 'reason' => $validated['reason']],
            $request,
        );

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Pembayaran berhasil ditolak.',
            ]);
        }

        return back()->with('success', 'Pembayaran berhasil ditolak.');
    }

    /**
     * @return array<string, mixed>
     */
    private function paymentSummary(Payment $payment): array
    {
        return [
            'id' => $payment->id,
            'invoice_id' => $payment->invoice_id,
            'member' => $payment->member,
            'package' => [
                'id' => $payment->package_id,
                'type' => $payment->package_type,
                'name' => $payment->package_type === 'membership'
                    ? $payment->membershipPackage?->name
                    : $payment->ptPackage?->name,
            ],
            'amount' => $payment->amount,
            'transfer_date' => $payment->transfer_date?->toISOString(),
            'status' => $payment->status,
        ];
    }
}
