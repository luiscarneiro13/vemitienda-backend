<?php

namespace App\Core\Media\Services;

use GdImage;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class SquareWebpImageProcessor
{
    public function store(
        TemporaryUploadedFile $file,
        string $directory,
        int $targetSize = 800,
        int $quality = 82,
        string $disk = 'public',
    ): string {
        if (! function_exists('imagecreatefromstring') || ! function_exists('imagewebp')) {
            return $file->store($directory, $disk);
        }

        $realPath = $file->getRealPath();

        if ($realPath === false || ! is_readable($realPath)) {
            return $file->store($directory, $disk);
        }

        $bytes = @file_get_contents($realPath);

        if ($bytes === false || $bytes === '') {
            return $file->store($directory, $disk);
        }

        $source = @imagecreatefromstring($bytes);

        if ($source === false) {
            return $file->store($directory, $disk);
        }

        $source = $this->fixExifOrientation($source, $realPath, $bytes);

        if (! imageistruecolor($source)) {
            imagepalettetotruecolor($source);
        }

        $width = imagesx($source);
        $height = imagesy($source);
        $side = min($width, $height);

        if ($side <= 0) {
            imagedestroy($source);

            return $file->store($directory, $disk);
        }

        $srcX = (int) floor(($width - $side) / 2);
        $srcY = (int) floor(($height - $side) / 2);
        $finalSize = min($side, max(1, $targetSize));

        $canvas = imagecreatetruecolor($finalSize, $finalSize);

        if ($canvas === false) {
            imagedestroy($source);

            return $file->store($directory, $disk);
        }

        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);
        $transparent = imagecolorallocatealpha($canvas, 0, 0, 0, 127);

        if ($transparent !== false) {
            imagefilledrectangle($canvas, 0, 0, $finalSize, $finalSize, $transparent);
        }

        imagecopyresampled(
            $canvas,
            $source,
            0,
            0,
            $srcX,
            $srcY,
            $finalSize,
            $finalSize,
            $side,
            $side,
        );

        ob_start();
        $encoded = imagewebp($canvas, null, $quality);
        $webpBytes = ob_get_clean();

        imagedestroy($source);
        imagedestroy($canvas);

        if (! $encoded || $webpBytes === false || $webpBytes === '') {
            return $file->store($directory, $disk);
        }

        $prefix = trim($directory, '/');
        $filename = Str::ulid()->toString() . '.webp';
        $path = $prefix !== '' ? "{$prefix}/{$filename}" : $filename;

        Storage::disk($disk)->put($path, $webpBytes, 'public');

        return $path;
    }

    private function fixExifOrientation(GdImage $image, string $realPath, string $bytes): GdImage
    {
        if (! function_exists('exif_read_data')) {
            return $image;
        }

        $info = @getimagesizefromstring($bytes);

        if (! is_array($info) || ($info[2] ?? null) !== IMAGETYPE_JPEG) {
            return $image;
        }

        $exif = @exif_read_data($realPath);

        if (! is_array($exif) || empty($exif['Orientation'])) {
            return $image;
        }

        $angle = match ((int) $exif['Orientation']) {
            3 => 180,
            6 => -90,
            8 => 90,
            default => null,
        };

        if ($angle === null) {
            return $image;
        }

        $rotated = imagerotate($image, $angle, 0);

        if ($rotated === false) {
            return $image;
        }

        imagedestroy($image);

        return $rotated;
    }
}
