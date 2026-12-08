<?php

namespace Tests\Feature\Media;

use App\Core\Media\Services\SquareWebpImageProcessor;
use Illuminate\Support\Facades\Storage;
use Livewire\Features\SupportFileUploads\FileUploadConfiguration;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Tests\TestCase;

class SquareWebpImageProcessorTest extends TestCase
{
    public function test_rectangular_png_is_cropped_to_square_and_converted_to_webp(): void
    {
        if (! function_exists('imagecreatetruecolor') || ! function_exists('imagepng')) {
            $this->markTestSkipped('GD PNG support is not available in this PHP runtime.');
        }

        Storage::fake('public');
        Storage::fake('local');

        $pngBytes = $this->makePngBytes(1200, 900);
        $tmpFile = $this->makeTemporaryUploadedFile('banner.png', $pngBytes);

        $processor = app(SquareWebpImageProcessor::class);
        $storedPath = $processor->store($tmpFile, 'products', 800, 82, 'public');

        Storage::disk('public')->assertExists($storedPath);
        $this->assertStringStartsWith('products/', $storedPath);

        if (! function_exists('imagewebp')) {
            $this->markTestSkipped('GD WebP support (--with-webp) is not enabled in this PHP runtime; fallback storage verified.');
        }

        $this->assertStringEndsWith('.webp', $storedPath);

        $storedBytes = Storage::disk('public')->get($storedPath);
        $info = @getimagesizefromstring($storedBytes);

        $this->assertIsArray($info);
        $this->assertSame(800, $info[0]);
        $this->assertSame(800, $info[1]);
        $this->assertSame(IMAGETYPE_WEBP, $info[2]);
    }

    public function test_smaller_rectangular_png_is_not_upscaled_beyond_shortest_side(): void
    {
        if (! function_exists('imagecreatetruecolor') || ! function_exists('imagepng') || ! function_exists('imagewebp')) {
            $this->markTestSkipped('GD PNG/WebP support is not available in this PHP runtime.');
        }

        Storage::fake('public');
        Storage::fake('local');

        $pngBytes = $this->makePngBytes(1200, 600);
        $tmpFile = $this->makeTemporaryUploadedFile('small-banner.png', $pngBytes);

        $processor = app(SquareWebpImageProcessor::class);
        $storedPath = $processor->store($tmpFile, 'logos', 800, 82, 'public');

        Storage::disk('public')->assertExists($storedPath);
        $this->assertStringStartsWith('logos/', $storedPath);
        $this->assertStringEndsWith('.webp', $storedPath);

        $info = @getimagesizefromstring(Storage::disk('public')->get($storedPath));

        $this->assertIsArray($info);
        $this->assertSame(600, $info[0]);
        $this->assertSame(600, $info[1]);
        $this->assertSame(IMAGETYPE_WEBP, $info[2]);
    }

    private function makePngBytes(int $width, int $height): string
    {
        $img = imagecreatetruecolor($width, $height);
        $color = imagecolorallocate($img, 42, 130, 210);
        imagefilledrectangle($img, 0, 0, $width, $height, $color);

        ob_start();
        imagepng($img);
        $bytes = ob_get_clean();
        imagedestroy($img);

        return (string) $bytes;
    }

    private function makeTemporaryUploadedFile(string $filename, string $bytes): TemporaryUploadedFile
    {
        $tmpPath = FileUploadConfiguration::path($filename, false);
        Storage::disk('local')->put($tmpPath, $bytes);

        return new TemporaryUploadedFile($filename, 'local');
    }
}
