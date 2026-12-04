<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;

class ProfilePhotoService
{
    public const MAX_APP_UPLOAD_BYTES = ImageUploadService::MAX_APP_UPLOAD_BYTES;

    public function __construct(
        private readonly ?ImageUploadService $imageUploadService = null
    ) {}

    /**
     * Get effective PHP and application upload limits for profile photos.
     *
     * @return array{
     *     upload_max_bytes: int,
     *     post_max_bytes: int,
     *     effective_max_bytes: int,
     *     effective_max_kb: int,
     *     effective_max_label: string
     * }
     */
    public static function getUploadLimits(): array
    {
        return ImageUploadService::getUploadLimits();
    }

    /**
     * Parse PHP ini shorthand size values (e.g., 2M, 8M, 512K) into bytes.
     */
    public static function parseIniSize(string|false $value): int
    {
        return ImageUploadService::parseIniSize($value);
    }

    /**
     * Format byte count into a human-readable label (e.g., "2 MB" or "1.5 MB").
     */
    public static function formatBytesLabel(int $bytes): string
    {
        return ImageUploadService::formatBytesLabel($bytes);
    }

    /**
     * Compress, resize, and store an uploaded profile photo on the public disk.
     */
    public function storeCompressedAvatar(UploadedFile $file, ?string $oldAvatarPath = null): string
    {
        $service = $this->imageUploadService ?? new ImageUploadService;

        return $service->storeCompressedAvatar($file, $oldAvatarPath);
    }
}
