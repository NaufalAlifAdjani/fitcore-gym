<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Encoders\JpegEncoder;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\ImageManager;
use Throwable;

class ImageUploadService
{
    public const MAX_APP_UPLOAD_BYTES = 2 * 1024 * 1024;

    private const POST_OVERHEAD_BYTES = 65536;

    /**
     * Get effective PHP and application upload limits for uploaded images.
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
        $uploadMaxBytes = self::parseIniSize(ini_get('upload_max_filesize'));
        $postMaxBytes = self::parseIniSize(ini_get('post_max_size'));

        $effectiveMaxBytes = self::MAX_APP_UPLOAD_BYTES;

        if ($uploadMaxBytes > 0) {
            $effectiveMaxBytes = min($effectiveMaxBytes, $uploadMaxBytes);
        }

        if ($postMaxBytes > self::POST_OVERHEAD_BYTES) {
            $effectiveMaxBytes = min($effectiveMaxBytes, $postMaxBytes - self::POST_OVERHEAD_BYTES);
        } elseif ($postMaxBytes > 0) {
            $effectiveMaxBytes = min($effectiveMaxBytes, $postMaxBytes);
        }

        $effectiveMaxBytes = max(1024, $effectiveMaxBytes);
        $effectiveMaxKb = max(1, (int) floor($effectiveMaxBytes / 1024));

        return [
            'upload_max_bytes' => $uploadMaxBytes,
            'post_max_bytes' => $postMaxBytes,
            'effective_max_bytes' => $effectiveMaxBytes,
            'effective_max_kb' => $effectiveMaxKb,
            'effective_max_label' => self::formatBytesLabel($effectiveMaxBytes),
        ];
    }

    /**
     * Parse PHP ini shorthand size values (e.g., 2M, 8M, 512K) into bytes.
     */
    public static function parseIniSize(string|false $value): int
    {
        if ($value === false) {
            return 0;
        }

        $trimmed = trim($value);
        if ($trimmed === '' || $trimmed === '-1' || $trimmed === '0') {
            return 0;
        }

        if (! preg_match('/^(\d+(?:\.\d+)?)\s*([kmgtp]?)(?:b)?$/i', $trimmed, $matches)) {
            return (int) $trimmed;
        }

        $number = (float) $matches[1];
        $unit = strtolower($matches[2]);

        $multiplier = match ($unit) {
            'k' => 1024,
            'm' => 1024 ** 2,
            'g' => 1024 ** 3,
            't' => 1024 ** 4,
            'p' => 1024 ** 5,
            default => 1,
        };

        return (int) round($number * $multiplier);
    }

    /**
     * Format byte count into a human-readable label (e.g., "2 MB" or "1.5 MB").
     */
    public static function formatBytesLabel(int $bytes): string
    {
        if ($bytes >= 1024 * 1024) {
            $mb = $bytes / (1024 * 1024);
            $formatted = fmod($mb, 1.0) < 0.05
                ? (string) (int) round($mb)
                : number_format($mb, 1, '.', '');

            return $formatted.' MB';
        }

        return max(1, (int) round($bytes / 1024)).' KB';
    }

    /**
     * Compress, resize, and store an uploaded image on the public disk.
     *
     * @throws Throwable
     */
    public function storeCompressedImage(
        UploadedFile $file,
        string $directory,
        int $maxWidth = 800,
        ?int $maxHeight = 800,
        int $quality = 82,
        ?string $oldPath = null,
        bool $fallbackToRawStore = true
    ): string {
        $directory = trim($directory, '/');

        try {
            $manager = new ImageManager(new Driver);
            $image = method_exists($manager, 'read')
                ? $manager->read($file)
                : $manager->decode($file);
            $image->orient();
            $image->scaleDown(width: $maxWidth, height: $maxHeight);

            if (class_exists(WebpEncoder::class)) {
                $encoded = $image->encode(new WebpEncoder(quality: $quality));
                $extension = 'webp';
            } elseif (method_exists($image, 'toWebp')) {
                $encoded = $image->toWebp($quality);
                $extension = 'webp';
            } elseif (class_exists(JpegEncoder::class)) {
                $encoded = $image->encode(new JpegEncoder(quality: $quality));
                $extension = 'jpg';
            } else {
                $encoded = method_exists($image, 'toJpeg')
                    ? $image->toJpeg($quality)
                    : $image->encode();
                $extension = 'jpg';
            }

            $path = $directory.'/'.Str::uuid().'.'.$extension;
            Storage::disk('public')->put($path, (string) $encoded);
            $this->deleteExistingPublicFile($oldPath);

            return $path;
        } catch (Throwable $e) {
            report($e);

            if (! $fallbackToRawStore) {
                throw $e;
            }

            $path = $file->store($directory, 'public');
            $this->deleteExistingPublicFile($oldPath);

            return $path;
        }
    }

    /**
     * Compress, resize, and store an uploaded profile photo.
     */
    public function storeCompressedAvatar(UploadedFile $file, ?string $oldAvatarPath = null): string
    {
        return $this->storeCompressedImage(
            file: $file,
            directory: 'avatars',
            maxWidth: 800,
            maxHeight: 800,
            quality: 82,
            oldPath: $oldAvatarPath,
            fallbackToRawStore: true
        );
    }

    /**
     * Compress, scale down, and store a payment proof screenshot/photo.
     *
     * @throws Throwable
     */
    public function storeCompressedPaymentProof(
        UploadedFile $file,
        string $directory = 'payments',
        ?string $oldProofPath = null,
        bool $fallbackToRawStore = false
    ): string {
        return $this->storeCompressedImage(
            file: $file,
            directory: $directory,
            maxWidth: 800,
            maxHeight: null,
            quality: 80,
            oldPath: $oldProofPath,
            fallbackToRawStore: $fallbackToRawStore
        );
    }

    private function deleteExistingPublicFile(?string $path): void
    {
        if ($path && ! str_starts_with($path, 'http') && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
