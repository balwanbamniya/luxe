<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;

class ImageOptimizationService
{
    /**
     * Validates, strips EXIF/embedded payloads by re-encoding on a clean GD canvas,
     * downscales proportionally if needed, and stores as an optimized WebP image.
     *
     * @return array{image_path: string, webp_path: string}
     */
    public function storeOptimizedWebp(UploadedFile $file, string $directory = 'products', ?int $maxWidth = null): array
    {
        $rawBytes = file_get_contents($file->getRealPath());
        if ($rawBytes === false || $rawBytes === '') {
            throw new InvalidArgumentException('Uploaded image file could not be read.');
        }

        $source = @imagecreatefromstring($rawBytes);
        if ($source === false) {
            throw new InvalidArgumentException('Uploaded file is not a valid image.');
        }

        $origWidth = imagesx($source);
        $origHeight = imagesy($source);

        if ($origWidth < 10 || $origHeight < 10) {
            imagedestroy($source);
            throw new InvalidArgumentException('Image dimensions are too small.');
        }

        $limitWidth = $maxWidth ?? (int) config('luxe.media.product_max_width', 1400);
        $targetWidth = $origWidth > $limitWidth ? $limitWidth : $origWidth;
        $targetHeight = $origWidth > $limitWidth
            ? (int) max(1, round(($origHeight / $origWidth) * $limitWidth))
            : $origHeight;

        $canvas = imagecreatetruecolor($targetWidth, $targetHeight);
        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);
        $transparent = imagecolorallocatealpha($canvas, 247, 245, 240, 127);
        imagefilledrectangle($canvas, 0, 0, $targetWidth, $targetHeight, $transparent);

        imagecopyresampled(
            $canvas,
            $source,
            0,
            0,
            0,
            0,
            $targetWidth,
            $targetHeight,
            $origWidth,
            $origHeight
        );

        ob_start();
        $quality = (int) config('luxe.media.webp_quality', 86);
        imagewebp($canvas, null, $quality);
        $webpBytes = (string) ob_get_clean();

        imagedestroy($source);
        imagedestroy($canvas);

        $filename = trim($directory, '/').'/'.Str::uuid()->toString().'.webp';
        Storage::disk('public')->put($filename, $webpBytes);

        return [
            'image_path' => $filename,
            'webp_path' => $filename,
        ];
    }

    public function deleteIfStored(?string $path): void
    {
        if (! $path || str_starts_with($path, 'images/') || str_starts_with($path, '/images/') || str_starts_with($path, 'http')) {
            return;
        }

        Storage::disk('public')->delete($path);
    }
}
