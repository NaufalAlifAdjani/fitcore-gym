<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'invoice_id',
    'member_id',
    'trainer_id',
    'membership_id',
    'pt_package_id',
    'bank_id',
    'payment_type',
    'package_id',
    'package_type',
    'amount',
    'gym_revenue',
    'trainer_revenue',
    'bank_sender',
    'bank_destination',
    'proof_image_path',
    'proof_image_url',
    'transfer_date',
    'status',
    'rejection_reason',
    'verified_by',
    'verified_at',
])]
class Payment extends Model
{
    use HasFactory;

    protected static function booted(): void
    {
        static::saving(function (Payment $payment): void {
            $isPt = $payment->package_type === 'pt_session'
                || $payment->payment_type === 'pt_package'
                || $payment->pt_package_id !== null;

            if ($payment->status === 'verified' && $isPt && (float) $payment->trainer_revenue == 0 && (float) $payment->amount > 0) {
                $amount = (float) $payment->amount;
                $payment->trainer_revenue = round($amount * 0.70, 2);
                $payment->gym_revenue = round($amount * 0.30, 2);
            }
        });
    }

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'gym_revenue' => 'decimal:2',
            'trainer_revenue' => 'decimal:2',
            'transfer_date' => 'datetime',
            'verified_at' => 'datetime',
        ];
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(User::class, 'member_id');
    }

    public function trainer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'trainer_id');
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function membership(): BelongsTo
    {
        return $this->belongsTo(Membership::class);
    }

    public function ptPackage(): BelongsTo
    {
        return $this->belongsTo(PtPackage::class);
    }

    public function bank(): BelongsTo
    {
        return $this->belongsTo(Bank::class);
    }

    public function verificationLogs(): HasMany
    {
        return $this->hasMany(VerificationLog::class);
    }

    public function activatedMembership(): HasOne
    {
        return $this->hasOne(Membership::class);
    }

    public function membershipPackage(): BelongsTo
    {
        return $this->belongsTo(MembershipPackage::class, 'package_id');
    }

    public function getProofImageAttribute(): ?string
    {
        return $this->proof_image_path;
    }

    public function getProofImageUrlAttribute(?string $value): ?string
    {
        if ($this->proof_image_path) {
            return Storage::url($this->proof_image_path);
        }

        if ($value) {
            return (str_starts_with($value, 'http') || str_starts_with($value, '/storage'))
                ? $value
                : Storage::url($value);
        }

        return null;
    }

    /**
     * Menentukan apakah pembayaran ini untuk paket Personal Trainer.
     */
    public function isPersonalTrainerPayment(): bool
    {
        return $this->package_type === 'pt_session'
            || $this->payment_type === 'pt_package'
            || $this->pt_package_id !== null;
    }

    /**
     * Mengembalikan label kategori paket transaksi.
     */
    public function resolvedPackageCategory(): string
    {
        return $this->isPersonalTrainerPayment()
            ? 'Personal Trainer'
            : 'Paket Membership';
    }

    /**
     * Mengembalikan nama paket dari relasi yang tersedia tanpa memicu query baru.
     */
    public function resolvedPackageName(): string
    {
        if ($this->isPersonalTrainerPayment()) {
            return $this->ptPackage?->name ?? 'Paket Sesi Personal Trainer';
        }

        return $this->membershipPackage?->name
            ?? $this->activatedMembership?->package?->name
            ?? $this->membership?->package?->name
            ?? 'Paket Membership FitCore';
    }

    /**
     * Mengembalikan rentang masa berlaku aktif untuk transaksi terverifikasi.
     */
    public function resolvedActivePeriodText(string $format = 'd M Y'): ?string
    {
        if ($this->isPersonalTrainerPayment()) {
            if ($this->status !== 'verified') {
                return null;
            }

            $baseDate = ($this->verified_at ?? $this->transfer_date ?? $this->created_at ?? now('Asia/Jakarta'))
                ->copy()
                ->timezone('Asia/Jakarta');
            $validityDays = max(1, (int) ($this->ptPackage?->validity_days ?? 30));

            return $baseDate->copy()->locale('id')->translatedFormat($format)
                .' - '
                .$baseDate->copy()->addDays($validityDays - 1)->locale('id')->translatedFormat($format);
        }

        if ($this->activatedMembership?->start_date && $this->activatedMembership?->end_date) {
            return $this->activatedMembership->start_date->copy()->locale('id')->translatedFormat($format)
                .' - '
                .$this->activatedMembership->end_date->copy()->locale('id')->translatedFormat($format);
        }

        if ($this->membership?->start_date && $this->membership?->end_date) {
            return $this->membership->start_date->copy()->locale('id')->translatedFormat($format)
                .' - '
                .$this->membership->end_date->copy()->locale('id')->translatedFormat($format);
        }

        if ($this->status !== 'verified') {
            return null;
        }

        $baseDate = ($this->verified_at ?? $this->transfer_date ?? $this->created_at ?? now('Asia/Jakarta'))
            ->copy()
            ->timezone('Asia/Jakarta');
        $durationDays = max(1, (int) ($this->membershipPackage?->duration_days ?? 30));

        return $baseDate->copy()->locale('id')->translatedFormat($format)
            .' - '
            .$baseDate->copy()->addDays($durationDays - 1)->locale('id')->translatedFormat($format);
    }

    /**
     * Mengembalikan URL lanjutan pembayaran untuk transaksi pending tanpa bukti transfer.
     */
    public function resolvedResumePaymentUrl(bool $isMobile = false): string
    {
        if ($this->isPersonalTrainerPayment()) {
            return route($isMobile ? 'mobile.member.pt-packages.upload-payment' : 'member.pt-packages.upload-payment', [
                'payment' => $this->id,
            ]);
        }

        if (! $this->package_id) {
            return route($isMobile ? 'mobile.member.packages' : 'member.membership.packages');
        }

        if ($isMobile) {
            return route('mobile.member.packages.checkout', $this->package_id);
        }

        $basePrice = (int) ($this->membershipPackage?->promo_price && $this->membershipPackage->promo_price < $this->membershipPackage->price
            ? $this->membershipPackage->promo_price
            : ($this->membershipPackage?->price ?? 0));
        $uniqueCode = ($basePrice > 0 && (int) $this->amount > $basePrice)
            ? ((int) $this->amount - $basePrice)
            : ((int) $this->amount % 1000);

        return route('member.membership.upload-proof', [
            'package' => $this->package_id,
            'bank_id' => $this->bank_id,
            'unique_code' => $uniqueCode > 0 ? $uniqueCode : 0,
            'payment_id' => $this->id,
        ]);
    }

    /**
     * Mengembalikan URL pembelian ulang sesuai kategori paket (PT atau Membership).
     */
    public function resolvedRepurchaseUrl(bool $isMobile = false): string
    {
        if ($this->isPersonalTrainerPayment()) {
            return route($isMobile ? 'mobile.member.pt-packages.index' : 'member.pt-packages.index');
        }

        return route($isMobile ? 'mobile.member.packages' : 'member.membership.packages');
    }
}
