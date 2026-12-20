<?php

namespace App\Support;

class WhatsAppHelper
{
    public static function normalize(?string $number): ?string
    {
        if (blank($number)) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $number);
        if (! is_string($digits) || $digits === '') {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        } elseif (str_starts_with($digits, '8')) {
            $digits = '62' . $digits;
        }

        if (! preg_match('/^62\d{8,13}$/', $digits)) {
            return null;
        }

        return $digits;
    }

    public static function url(?string $number, ?string $message = null): ?string
    {
        $normalized = self::normalize($number);
        if ($normalized === null) {
            return null;
        }

        $baseUrl = 'https://wa.me/' . $normalized;
        if (filled($message)) {
            return $baseUrl . '?text=' . rawurlencode($message);
        }

        return $baseUrl;
    }

    public static function format(?string $number): string
    {
        $normalized = self::normalize($number);
        if ($normalized === null) {
            return (string) $number;
        }

        return '+' . $normalized;
    }
}
