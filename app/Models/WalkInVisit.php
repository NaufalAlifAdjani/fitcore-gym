<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\WalkInPaymentMethod;
use Database\Factories\WalkInVisitFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class WalkInVisit extends Model
{
    /** @use HasFactory<WalkInVisitFactory> */
    use HasFactory;

    protected $fillable = [
        'invoice_code',
        'guest_name',
        'phone',
        'gender',
        'amount',
        'payment_method',
        'visit_date',
        'checked_in_at',
        'notes',
        'recorded_by',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'payment_method' => WalkInPaymentMethod::class,
            'visit_date' => 'date',
            'checked_in_at' => 'datetime',
        ];
    }

    public function recordedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    /**
     * Generate kode struk walk-in unik (WLK-YYYYMMDD-XXXX).
     */
    public static function generateInvoiceCode(): string
    {
        $datePrefix = now('Asia/Jakarta')->format('Ymd');

        do {
            $code = 'WLK-'.$datePrefix.'-'.strtoupper(Str::random(4));
        } while (self::query()->where('invoice_code', $code)->exists());

        return $code;
    }
}
