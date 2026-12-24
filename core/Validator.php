<?php
declare(strict_types=1);

/**
 * Input Sanitization & Validation Helper
 */
final class Validator
{
    public static function cleanString(?string $value, int $maxLen = 255): string
    {
        $val = trim((string)($value ?? ''));
        $val = strip_tags($val);
        if (mb_strlen($val) > $maxLen) {
            $val = mb_substr($val, 0, $maxLen);
        }
        return $val;
    }

    public static function cleanText(?string $value): string
    {
        return trim((string)($value ?? ''));
    }

    public static function cleanEmail(?string $value): ?string
    {
        $val = trim((string)($value ?? ''));
        if ($val === '') {
            return null;
        }
        return filter_var($val, FILTER_VALIDATE_EMAIL) ? strtolower($val) : null;
    }

    public static function cleanFloat(mixed $value, float $default = 0.0): float
    {
        if ($value === null || $value === '') {
            return $default;
        }
        return is_numeric($value) ? (float)$value : $default;
    }

    public static function cleanInt(mixed $value, ?int $default = null): ?int
    {
        if ($value === null || $value === '') {
            return $default;
        }
        return filter_var($value, FILTER_VALIDATE_INT) !== false ? (int)$value : $default;
    }

    public static function inEnum(?string $value, array $allowed, string $default): string
    {
        return in_array($value, $allowed, true) ? $value : $default;
    }
}
