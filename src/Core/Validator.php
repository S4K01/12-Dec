<?php
declare(strict_types=1);

namespace App\Core;

final class Validator
{
    public static function cleanString(mixed $val, int $maxLen = 255): string
    {
        $s = trim((string) ($val ?? ''));
        $s = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/u', '', $s) ?? '';
        return mb_substr($s, 0, $maxLen, 'UTF-8');
    }

    public static function cleanSlug(mixed $val, int $maxLen = 64): string
    {
        $s = strtolower(trim((string) ($val ?? '')));
        $s = preg_replace('/[^a-z0-9_\-]+/', '_', $s) ?? '';
        return substr(trim($s, '_-'), 0, $maxLen);
    }

    public static function cleanCode(mixed $val, int $maxLen = 24): string
    {
        $s = strtoupper(trim((string) ($val ?? '')));
        $s = preg_replace('/[^A-Z0-9_\-]+/', '', $s) ?? '';
        return substr($s, 0, $maxLen);
    }

    public static function cleanHex(mixed $val, string $fallback = '#D4AF37'): string
    {
        $s = trim((string) ($val ?? ''));
        return preg_match('/^#[0-9A-Fa-f]{6}$/', $s) === 1 ? strtoupper($s) : $fallback;
    }

    public static function safeUrl(mixed $val, string $fallback = ''): string
    {
        $s = trim((string) ($val ?? ''));
        if ($s === '') {
            return $fallback;
        }
        if (str_starts_with($s, '/') || str_starts_with($s, '#')) {
            return $s;
        }
        $lower = strtolower($s);
        if (str_starts_with($lower, 'http://') || str_starts_with($lower, 'https://')) {
            return filter_var($s, FILTER_VALIDATE_URL) !== false ? $s : $fallback;
        }
        return $fallback;
    }

    public static function clampInt(mixed $val, int $min, int $max, int $default): int
    {
        if (!is_numeric($val)) {
            return $default;
        }
        return max($min, min($max, (int) $val));
    }

    public static function clampFloat(mixed $val, float $min, float $max, float $default): float
    {
        if (!is_numeric($val)) {
            return $default;
        }
        return max($min, min($max, (float) $val));
    }

    public static function safeJsonArray(mixed $val): array
    {
        if (is_array($val)) {
            return $val;
        }
        if (is_string($val) && trim($val) !== '') {
            $d = json_decode($val, true);
            return is_array($d) ? $d : [];
        }
        return [];
    }

    public static function csvToArray(mixed $csv, bool $sanitizeUrls = false): array
    {
        if (is_array($csv)) {
            return array_values(array_filter(array_map('trim', array_map('strval', $csv))));
        }
        $raw = trim((string) ($csv ?? ''));
        if ($raw === '') {
            return [];
        }
        $parts = array_map('trim', explode(',', $raw));
        if ($sanitizeUrls) {
            $parts = array_map(static fn(string $u): string => self::safeUrl($u, ''), $parts);
        }
        return array_values(array_filter($parts, static fn(string $v): bool => $v !== ''));
    }

    public static function linesToArray(mixed $lines): array
    {
        if (is_array($lines)) {
            return array_values(array_filter(array_map('trim', array_map('strval', $lines))));
        }
        $raw = trim((string) ($lines ?? ''));
        if ($raw === '') {
            return [];
        }
        $split = preg_split('/\r?\n/', $raw) ?: [];
        return array_values(array_filter(array_map('trim', $split), static fn(string $v): bool => $v !== ''));
    }
}
