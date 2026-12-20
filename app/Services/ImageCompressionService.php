<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;

class ImageCompressionService
{
    public const MAX_SIZE_KB = 2048;

    /**
     * Validate, auto-orient, resize, compress to WebP (or JPEG fallback), and store on public disk.
     */
    public function storeCompressed(
        UploadedFile $file,
        string $directory,
        int $maxWidth = 1400,
        int $maxHeight = 1400,
        int $quality = 80
    ): string {
        $bytes = $file->get();
        if (! is_string($bytes) || $bytes === '') {
            throw new InvalidArgumentException('Berkas gambar kosong atau gagal dibaca.');
        }

        if (strlen($bytes) > self::MAX_SIZE_KB * 1024) {
            throw new InvalidArgumentException('Ukuran foto melebihi batas maksimal 2 MB.');
        }

        $info = @getimagesizefromstring($bytes);
        if ($info === false || ! isset($info[0], $info[1], $info['mime'])) {
            throw new InvalidArgumentException('Berkas yang diunggah bukan gambar yang valid.');
        }

        $mime = strtolower((string) $info['mime']);
        if (! in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
            throw new InvalidArgumentException('Format foto harus JPG, PNG, atau WebP.');
        }

        $source = @imagecreatefromstring($bytes);
        if ($source === false) {
            throw new InvalidArgumentException('Gambar rusak atau tidak dapat diproses.');
        }

        try {
            $source = $this->applyExifOrientation($source, $file->getRealPath(), $mime);

            $origWidth = imagesx($source);
            $origHeight = imagesy($source);

            [$targetWidth, $targetHeight] = $this->calculateTargetDimensions(
                $origWidth,
                $origHeight,
                $maxWidth,
                $maxHeight
            );

            $canvas = imagecreatetruecolor($targetWidth, $targetHeight);
            if ($canvas === false) {
                throw new InvalidArgumentException('Gagal membuat kanvas gambar.');
            }

            try {
                imagealphablending($canvas, false);
                imagesavealpha($canvas, true);
                $transparent = imagecolorallocatealpha($canvas, 0, 0, 0, 127);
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

                [$encoded, $extension] = $this->encodeImage($canvas, $quality);
            } finally {
                imagedestroy($canvas);
            }
        } finally {
            imagedestroy($source);
        }

        $cleanDir = trim($directory, '/');
        $path = ($cleanDir !== '' ? $cleanDir . '/' : '') . Str::uuid()->toString() . '.' . $extension;

        Storage::disk('public')->put($path, $encoded);

        return $path;
    }

    /**
     * @return array{0: int, 1: int}
     */
    private function calculateTargetDimensions(int $width, int $height, int $maxWidth, int $maxHeight): array
    {
        if ($width <= $maxWidth && $height <= $maxHeight) {
            return [$width, $height];
        }

        $ratio = min($maxWidth / max(1, $width), $maxHeight / max(1, $height));

        return [
            max(1, (int) round($width * $ratio)),
            max(1, (int) round($height * $ratio)),
        ];
    }

    private function applyExifOrientation($image, ?string $realPath, string $mime)
    {
        if ($mime !== 'image/jpeg' || ! $realPath || ! function_exists('exif_read_data')) {
            return $image;
        }

        $exif = @exif_read_data($realPath);
        $orientation = $exif['Orientation'] ?? null;

        $angle = match ($orientation) {
            3 => 180,
            6 => -90,
            8 => 90,
            default => 0,
        };

        if ($angle === 0) {
            return $image;
        }

        $rotated = @imagerotate($image, $angle, 0);
        if ($rotated !== false) {
            imagedestroy($image);

            return $rotated;
        }

        return $image;
    }

    /**
     * @return array{0: string, 1: string}
     */
    private function encodeImage($canvas, int $quality): array
    {
        ob_start();
        if (function_exists('imagewebp')) {
            imagewebp($canvas, null, $quality);
            $extension = 'webp';
        } else {
            imagejpeg($canvas, null, $quality);
            $extension = 'jpg';
        }
        $data = ob_get_clean();

        if (! is_string($data) || $data === '') {
            throw new InvalidArgumentException('Gagal mengompresi foto.');
        }

        return [$data, $extension];
    }
}
