<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\AdminActivityLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class AdminActivityLogger
{
    /**
     * Record an operational activity performed by an Admin or Owner.
     *
     * @param  array<string, mixed>|null  $metadata
     */
    public static function log(
        ?User $actor,
        string $action,
        string $category,
        string $description,
        ?Model $subject = null,
        ?array $metadata = null,
        ?Request $request = null,
    ): ?AdminActivityLog {
        if (! $actor || ! $actor->isAdminOrOwner()) {
            return null;
        }

        $now = now('Asia/Jakarta');

        return AdminActivityLog::create([
            'user_id' => $actor->id,
            'actor_role' => $actor->role,
            'action' => $action,
            'category' => $category,
            'description' => $description,
            'subject_type' => $subject ? $subject::class : null,
            'subject_id' => $subject?->getKey(),
            'metadata' => $metadata,
            'ip_address' => $request?->ip() ?? request()?->ip(),
            'activity_date' => $now->toDateString(),
            'logged_at' => $now,
        ]);
    }
}
