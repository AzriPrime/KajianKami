<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class GoogleMapsUrl implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || ! self::isValid($value)) {
            $fail('Tautan lokasi harus menggunakan HTTPS Google Maps yang valid.');
        }
    }

    public static function isValid(?string $value): bool
    {
        if (! $value || ! filter_var($value, FILTER_VALIDATE_URL)) {
            return false;
        }

        $parts = parse_url($value);
        if ($parts === false || strtolower($parts['scheme'] ?? '') !== 'https'
            || isset($parts['user']) || isset($parts['pass']) || isset($parts['port'])) {
            return false;
        }

        $host = strtolower($parts['host'] ?? '');
        $path = $parts['path'] ?? '';

        return match ($host) {
            'maps.google.com' => true,
            'google.com', 'www.google.com' => $path === '/maps' || str_starts_with($path, '/maps/'),
            'maps.app.goo.gl' => $path !== '' && $path !== '/',
            default => false,
        };
    }
}
