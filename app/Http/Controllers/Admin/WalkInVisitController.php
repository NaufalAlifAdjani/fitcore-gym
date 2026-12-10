<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\WalkInPaymentMethod;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreWalkInVisitRequest;
use App\Models\Setting;
use App\Models\WalkInVisit;
use App\Services\AdminActivityLogger;
use App\Support\CsvExportHelper;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class WalkInVisitController extends Controller
{
    /**
     * Display the Walk-In / Daily Guest Visit management page.
     */
    public function index(Request $request): View
    {
        $today = now('Asia/Jakarta')->toDateString();
        $monthStart = now('Asia/Jakarta')->startOfMonth()->toDateString();
        $monthEnd = now('Asia/Jakarta')->endOfMonth()->toDateString();

        $todayCount = WalkInVisit::whereDate('visit_date', $today)->count();
        $todayRevenue = (int) WalkInVisit::whereDate('visit_date', $today)->sum('amount');
        $monthCount = WalkInVisit::whereBetween('visit_date', [$monthStart, $monthEnd])->count();
        $monthRevenue = (int) WalkInVisit::whereBetween('visit_date', [$monthStart, $monthEnd])->sum('amount');

        $defaultPrice = (int) Setting::get('walk_in_default_price', 50000);
        $paymentMethods = WalkInPaymentMethod::cases();

        $visits = $this->buildFilteredQuery($request)
            ->with('recordedBy:id,name,role')
            ->latest('checked_in_at')
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        return view('admin.walk-in.index', compact(
            'visits',
            'todayCount',
            'todayRevenue',
            'monthCount',
            'monthRevenue',
            'defaultPrice',
            'paymentMethods',
        ));
    }

    /**
     * Record a new walk-in / daily guest visit.
     */
    public function store(StoreWalkInVisitRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $now = now('Asia/Jakarta');

        $visit = WalkInVisit::create([
            'invoice_code' => WalkInVisit::generateInvoiceCode(),
            'guest_name' => trim($validated['guest_name']),
            'phone' => isset($validated['phone']) && trim((string) $validated['phone']) !== '' ? trim((string) $validated['phone']) : null,
            'gender' => $validated['gender'] ?? null,
            'amount' => (int) $validated['amount'],
            'payment_method' => $validated['payment_method'],
            'visit_date' => $now->toDateString(),
            'checked_in_at' => $now,
            'notes' => isset($validated['notes']) && trim((string) $validated['notes']) !== '' ? trim((string) $validated['notes']) : null,
            'recorded_by' => $request->user()?->id,
        ]);

        AdminActivityLogger::log(
            $request->user(),
            'walk_in_recorded',
            'walk_in',
            "Mencatat tamu harian {$visit->guest_name} ({$visit->invoice_code}) - Rp ".number_format($visit->amount, 0, ',', '.').' via '.($visit->payment_method?->label() ?? '-').'.',
            $visit,
            [
                'invoice_code' => $visit->invoice_code,
                'amount' => $visit->amount,
                'payment_method' => $visit->payment_method?->value,
            ],
            $request,
        );

        return redirect()
            ->route('admin.walk-in.index')
            ->with('success', "Tamu harian {$visit->guest_name} ({$visit->invoice_code}) berhasil dicatat.");
    }

    /**
     * Export filtered walk-in visits as CSV.
     */
    public function export(Request $request): StreamedResponse
    {
        $visits = $this->buildFilteredQuery($request)
            ->with('recordedBy:id,name')
            ->latest('checked_in_at')
            ->get();

        $fileName = 'laporan-tamu-harian-walkin-'.now('Asia/Jakarta')->format('Ymd-His').'.csv';

        return CsvExportHelper::streamDownload($fileName, function ($handle) use ($visits): void {
            fputcsv($handle, [
                'Kode Struk',
                'Tanggal Kunjungan',
                'Waktu Check-in',
                'Nama Tamu',
                'No. HP',
                'Jenis Kelamin',
                'Metode Pembayaran',
                'Nominal (IDR)',
                'Catatan',
                'Dicatat Oleh',
            ]);

            foreach ($visits as $visit) {
                fputcsv($handle, [
                    CsvExportHelper::sanitizeCell($visit->invoice_code),
                    $visit->visit_date?->format('d/m/Y') ?? '-',
                    $visit->checked_in_at?->format('H:i').' WIB',
                    CsvExportHelper::sanitizeCell($visit->guest_name),
                    CsvExportHelper::sanitizeCell($visit->phone ?? '-'),
                    CsvExportHelper::sanitizeCell($visit->gender ?? '-'),
                    CsvExportHelper::sanitizeCell($visit->payment_method?->label() ?? '-'),
                    (string) $visit->amount,
                    CsvExportHelper::sanitizeCell($visit->notes ?? '-'),
                    CsvExportHelper::sanitizeCell($visit->recordedBy?->name ?? 'System'),
                ]);
            }
        });
    }

    /**
     * Delete/void a walk-in visit record (Owner-only via gate).
     */
    public function destroy(Request $request, WalkInVisit $walkInVisit): RedirectResponse
    {
        $code = $walkInVisit->invoice_code;
        $guestName = $walkInVisit->guest_name;
        $amount = $walkInVisit->amount;

        AdminActivityLogger::log(
            $request->user(),
            'walk_in_deleted',
            'walk_in',
            "Menghapus catatan tamu harian {$guestName} ({$code}) senilai Rp ".number_format($amount, 0, ',', '.').'.',
            $walkInVisit,
            ['invoice_code' => $code, 'amount' => $amount],
            $request,
        );

        $walkInVisit->delete();

        return redirect()
            ->route('admin.walk-in.index')
            ->with('success', "Catatan tamu harian {$guestName} ({$code}) berhasil dihapus.");
    }

    /**
     * Build the filtered walk-in visits query from request parameters.
     *
     * @return Builder<WalkInVisit>
     */
    private function buildFilteredQuery(Request $request): Builder
    {
        $query = WalkInVisit::query();

        if ($request->filled('search')) {
            $search = mb_strtolower(trim($request->string('search')->toString()));
            $query->where(function (Builder $q) use ($search): void {
                $q->whereRaw('LOWER(guest_name) LIKE ?', ["%{$search}%"])
                    ->orWhereRaw('LOWER(invoice_code) LIKE ?', ["%{$search}%"])
                    ->orWhereRaw('LOWER(COALESCE(phone, \'\')) LIKE ?', ["%{$search}%"]);
            });
        }

        if ($request->filled('payment_method') && in_array($request->string('payment_method')->toString(), WalkInPaymentMethod::values(), true)) {
            $query->where('payment_method', $request->string('payment_method')->toString());
        }

        if ($request->filled('start_date')) {
            try {
                $startDate = Carbon::parse($request->string('start_date')->toString())->toDateString();
                $query->whereDate('visit_date', '>=', $startDate);
            } catch (\Throwable) {
                // Ignore invalid date input
            }
        }

        if ($request->filled('end_date')) {
            try {
                $endDate = Carbon::parse($request->string('end_date')->toString())->toDateString();
                $query->whereDate('visit_date', '<=', $endDate);
            } catch (\Throwable) {
                // Ignore invalid date input
            }
        }

        return $query;
    }
}
