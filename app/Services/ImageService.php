<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class ImageService
{
    /**
     * @return array{path: string, width: int, height: int}
     */
    public function storeWebp(UploadedFile $file, string $directory, int $maxWidth = 1600, int $maxHeight = 2000, int $quality = 82): array
    {
        $contents = file_get_contents($file->getRealPath());

        if ($contents === false) {
            throw new RuntimeException('File gambar tidak dapat dibaca.');
        }

        $source = @imagecreatefromstring($contents);

        if (! $source) {
            throw new RuntimeException('Format gambar tidak didukung.');
        }

        $sourceWidth = imagesx($source);
        $sourceHeight = imagesy($source);
        $scale = min(1, $maxWidth / $sourceWidth, $maxHeight / $sourceHeight);
        $width = max(1, (int) round($sourceWidth * $scale));
        $height = max(1, (int) round($sourceHeight * $scale));

        $canvas = imagecreatetruecolor($width, $height);
        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);
        $transparent = imagecolorallocatealpha($canvas, 255, 255, 255, 127);
        imagefill($canvas, 0, 0, $transparent);
        imagealphablending($canvas, true);

        imagecopyresampled($canvas, $source, 0, 0, 0, 0, $width, $height, $sourceWidth, $sourceHeight);

        $directory = trim($directory, '/');
        Storage::disk('public')->makeDirectory($directory);
        $path = $directory.'/'.Str::random(32).'.webp';
        $absolute = Storage::disk('public')->path($path);

        if (! imagewebp($canvas, $absolute, $quality)) {
            imagedestroy($canvas);
            imagedestroy($source);

            throw new RuntimeException('Gambar gagal dikonversi ke WebP.');
        }

        $result = ['path' => $path, 'width' => $width, 'height' => $height];

        imagedestroy($canvas);
        imagedestroy($source);

        return $result;
    }

    /**
     * @return array{path: string, width: int, height: int}
     */
    public function storeFavicon(UploadedFile $file): array
    {
        $contents = file_get_contents($file->getRealPath());
        $source = $contents !== false ? @imagecreatefromstring($contents) : false;

        if (! $source) {
            throw new RuntimeException('Format favicon tidak didukung.');
        }

        $size = 256;
        $sourceWidth = imagesx($source);
        $sourceHeight = imagesy($source);
        $side = min($sourceWidth, $sourceHeight);
        $srcX = (int) (($sourceWidth - $side) / 2);
        $srcY = (int) (($sourceHeight - $side) / 2);

        $canvas = imagecreatetruecolor($size, $size);
        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);
        imagefill($canvas, 0, 0, imagecolorallocatealpha($canvas, 255, 255, 255, 127));
        imagealphablending($canvas, true);
        imagecopyresampled($canvas, $source, 0, 0, $srcX, $srcY, $size, $size, $side, $side);

        Storage::disk('public')->makeDirectory('branding');
        $path = 'branding/favicon-'.Str::random(24).'.png';

        if (! imagepng($canvas, Storage::disk('public')->path($path), 9)) {
            imagedestroy($canvas);
            imagedestroy($source);

            throw new RuntimeException('Favicon gagal diproses.');
        }

        $result = ['path' => $path, 'width' => $size, 'height' => $size];

        imagedestroy($canvas);
        imagedestroy($source);

        return $result;
    }

    public function delete(?string $path): void
    {
        if (blank($path) || Str::startsWith($path, ['http://', 'https://', 'assets/', '/'])) {
            return;
        }

        Storage::disk('public')->delete($path);
    }
}
