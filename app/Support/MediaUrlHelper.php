<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaUrlHelper
{
    public static function url(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://', '/'])) {
            return $path;
        }

        return Storage::disk('public')->url($path);
    }

    public static function safeExternalUrl(?string $url): ?string
    {
        if (blank($url)) {
            return null;
        }

        $trimmed = trim($url);
        $scheme = parse_url($trimmed, PHP_URL_SCHEME);

        if (! in_array(strtolower((string) $scheme), ['http', 'https'], true)) {
            return null;
        }

        return $trimmed;
    }
}
