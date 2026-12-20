<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;

class SampleImageGenerator
{
    /**
     * Generate a lightweight local WebP sample image into public storage if missing.
     */
    public function ensureImage(
        string $relativePath,
        string $label,
        string $theme = 'green',
        int $width = 1200,
        int $height = 675
    ): string {
        $disk = Storage::disk('public');

        if ($disk->exists($relativePath)) {
            return $relativePath;
        }

        if (! function_exists('imagecreatetruecolor')) {
            return $relativePath;
        }

        $image = imagecreatetruecolor($width, $height);
        if ($image === false) {
            return $relativePath;
        }

        $palettes = [
            'green' => [
                'top' => [20, 83, 45],       // #14532D
                'bottom' => [27, 127, 71],   // #1B7F47
                'accent' => [245, 184, 46],  // #F5B82E
                'soft' => [232, 245, 236],   // #E8F5EC
            ],
            'blue' => [
                'top' => [11, 58, 107],      // #0B3A6B
                'bottom' => [30, 111, 184],  // #1E6FB8
                'accent' => [245, 184, 46],  // #F5B82E
                'soft' => [232, 245, 236],   // #E8F5EC
            ],
            'portrait' => [
                'top' => [20, 83, 45],
                'bottom' => [11, 58, 107],
                'accent' => [245, 184, 46],
                'soft' => [232, 245, 236],
            ],
        ];

        $palette = $palettes[$theme] ?? $palettes['green'];

        // Vertical gradient background
        for ($y = 0; $y < $height; $y++) {
            $ratio = $y / max(1, $height - 1);
            $r = (int) round($palette['top'][0] + ($palette['bottom'][0] - $palette['top'][0]) * $ratio);
            $g = (int) round($palette['top'][1] + ($palette['bottom'][1] - $palette['top'][1]) * $ratio);
            $b = (int) round($palette['top'][2] + ($palette['bottom'][2] - $palette['top'][2]) * $ratio);
            $lineColor = imagecolorallocate($image, $r, $g, $b);
            imageline($image, 0, $y, $width, $y, $lineColor);
        }

        $accentColor = imagecolorallocate($image, $palette['accent'][0], $palette['accent'][1], $palette['accent'][2]);
        $softColor = imagecolorallocate($image, $palette['soft'][0], $palette['soft'][1], $palette['soft'][2]);
        $darkOverlay = imagecolorallocatealpha($image, 11, 58, 107, 85);
        $lightOverlay = imagecolorallocatealpha($image, 255, 255, 255, 105);

        imagealphablending($image, true);

        if ($theme === 'portrait') {
            // Stylized avatar silhouette on clean village backdrop
            imagefilledellipse($image, (int) ($width * 0.5), (int) ($height * 0.36), (int) ($width * 0.32), (int) ($width * 0.32), $softColor);
            imagefilledellipse($image, (int) ($width * 0.5), (int) ($height * 0.88), (int) ($width * 0.72), (int) ($height * 0.65), $softColor);
            imagefilledellipse($image, (int) ($width * 0.82), (int) ($height * 0.18), (int) ($width * 0.22), (int) ($width * 0.22), $lightOverlay);
        } else {
            // Stylized hills & sun village landscape
            imagefilledellipse($image, (int) ($width * 0.82), (int) ($height * 0.22), (int) ($height * 0.24), (int) ($height * 0.24), $accentColor);
            imagefilledellipse($image, (int) ($width * 0.25), (int) ($height * 0.92), (int) ($width * 0.95), (int) ($height * 0.65), $darkOverlay);
            imagefilledellipse($image, (int) ($width * 0.78), (int) ($height * 0.95), (int) ($width * 0.85), (int) ($height * 0.55), $lightOverlay);
        }

        // Badge pill in top-left marking sample image
        $badgeBg = imagecolorallocate($image, $palette['accent'][0], $palette['accent'][1], $palette['accent'][2]);
        $badgeText = imagecolorallocate($image, 20, 83, 45);
        $textWhite = imagecolorallocate($image, 255, 255, 255);

        imagefilledrectangle($image, 28, 28, 236, 62, $badgeBg);
        imagestring($image, 4, 42, 37, '[CONTOH FOTO]', $badgeText);

        // Centered bottom caption bar
        $barBg = imagecolorallocatealpha($image, 15, 23, 42, 65);
        imagefilledrectangle($image, 0, $height - 64, $width, $height, $barBg);
        imagestring($image, 5, 28, $height - 42, mb_strimwidth($label, 0, 70, '...'), $textWhite);

        ob_start();
        if (function_exists('imagewebp')) {
            imagewebp($image, null, 82);
        } else {
            imagejpeg($image, null, 82);
        }
        $binary = ob_get_clean();
        imagedestroy($image);

        if (is_string($binary) && $binary !== '') {
            $disk->put($relativePath, $binary);
        }

        return $relativePath;
    }
}
