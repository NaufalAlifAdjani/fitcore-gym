<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\AdminActivityLogFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdminActivityLog extends Model
{
    /** @use HasFactory<AdminActivityLogFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'actor_role',
        'action',
        'category',
        'description',
        'subject_type',
        'subject_id',
        'metadata',
        'ip_address',
        'activity_date',
        'logged_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'metadata' => 'array',
            'activity_date' => 'date',
            'logged_at' => 'datetime',
        ];
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Label Bahasa Indonesia untuk kategori aktivitas.
     */
    public function categoryLabel(): string
    {
        return match ($this->category) {
            'auth' => 'Shift / Login',
            'checkin' => 'Check-in',
            'walk_in' => 'Walk-In',
            'payment' => 'Verifikasi Bayar',
            'member' => 'Manajemen Member',
            default => ucfirst($this->category),
        };
    }

    /**
     * Label Bahasa Indonesia untuk jenis aksi.
     */
    public function actionLabel(): string
    {
        return match ($this->action) {
            'login' => 'Login (Mulai Jaga)',
            'logout' => 'Logout (Selesai Jaga)',
            'checkin_member' => 'Check-in Member',
            'checkin_trainer' => 'Check-in Trainer',
            'walk_in_recorded' => 'Catat Tamu Harian',
            'walk_in_deleted' => 'Hapus Tamu Harian',
            'payment_approved' => 'Setujui Pembayaran',
            'payment_rejected' => 'Tolak Pembayaran',
            'member_created' => 'Tambah Member',
            'member_updated' => 'Edit Member',
            'member_deactivated' => 'Nonaktifkan Member',
            'member_deleted' => 'Hapus Member',
            default => str_replace('_', ' ', ucfirst($this->action)),
        };
    }
}
