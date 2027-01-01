<?php
declare(strict_types=1);

/**
 * Application Configuration & Global Helpers
 */

$__envPath = __DIR__ . DIRECTORY_SEPARATOR . 'env.php';
$__env = is_file($__envPath) ? (array)require $__envPath : [];

define('APP_ENV', $__env);
define('APP_NAME', (string)($__env['APP_NAME'] ?? 'Social Amplifiers CRM'));
define('APP_VERSION', '3.0.0');
define('APP_DEBUG', (bool)($__env['APP_DEBUG'] ?? false));
define('ROOT_PATH', dirname(__DIR__));
define('VIEWS_PATH', ROOT_PATH . DIRECTORY_SEPARATOR . 'views');
define('CACHE_PATH', ROOT_PATH . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'views');
define('BACKUPS_PATH', ROOT_PATH . DIRECTORY_SEPARATOR . 'backups');

date_default_timezone_set((string)($__env['APP_TIMEZONE'] ?? 'UTC'));

if (APP_DEBUG) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE);
}

// Auto-detect base URL dynamically for XAMPP (/crm) or root virtual host
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
$baseUrl = rtrim($scriptDir, '/');
define('BASE_URL', $baseUrl === '' ? '' : $baseUrl);

// Role Hierarchy Constants
define('ROLE_ADMIN', 'admin');     // Level 1: Full System Control
define('ROLE_MANAGER', 'manager'); // Level 2: Team Leader
define('ROLE_MEMBER', 'member');   // Level 3: Sales Executive

function env_value(string $key, mixed $default = null): mixed
{
    return APP_ENV[$key] ?? $default;
}

function route_url(string $path = '', array $query = []): string
{
    $clean = trim($path, '/');
    $params = $clean !== '' ? array_merge(['r' => $clean], $query) : $query;
    $qs = $params ? '?' . http_build_query($params) : '';
    return BASE_URL . '/index.php' . $qs;
}

function e(?string $value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Validate external/internal URLs before rendering in href/src attributes.
 * Blocks javascript:, vbscript:, data:, and protocol-relative (//) URLs.
 */
function safe_url(?string $url, string $fallback = '#'): string
{
    $raw = trim((string)($url ?? ''));
    if ($raw === '') {
        return $fallback;
    }
    // Disallow control characters / whitespace tricks
    if (preg_match('/[\x00-\x1f\x7f]/', $raw)) {
        return $fallback;
    }
    // Allow same-site relative paths (but reject protocol-relative //evil.com)
    if (str_starts_with($raw, '/') && !str_starts_with($raw, '//')) {
        return $raw;
    }
    if (preg_match('/^index\.php(\?|$)/i', $raw)) {
        return $raw;
    }
    $parts = parse_url($raw);
    $scheme = strtolower((string)($parts['scheme'] ?? ''));
    if (in_array($scheme, ['http', 'https'], true) && !empty($parts['host'])) {
        return $raw;
    }
    return $fallback;
}

/**
 * Validate redirect targets against Open Redirect attacks (same-origin only).
 */
function safe_redirect_url(?string $url, string $fallback = ''): string
{
    $default = $fallback !== '' ? $fallback : route_url('dashboard');
    $raw = trim((string)($url ?? ''));
    if ($raw === '' || preg_match('/[\x00-\x1f\x7f\\\\]/', $raw)) {
        return $default;
    }
    // Allow clean relative paths starting with a single /
    if (str_starts_with($raw, '/') && !str_starts_with($raw, '//')) {
        return $raw;
    }
    $parts = parse_url($raw);
    if (!$parts || empty($parts['host'])) {
        return $default;
    }
    $scheme = strtolower((string)($parts['scheme'] ?? ''));
    if (!in_array($scheme, ['http', 'https'], true)) {
        return $default;
    }
    $currentHost = strtolower((string)($_SERVER['HTTP_HOST'] ?? ''));
    $currentHostOnly = strtolower((string)(explode(':', $currentHost)[0] ?? ''));
    $targetHost = strtolower((string)$parts['host']);
    if ($currentHostOnly !== '' && hash_equals($currentHostOnly, $targetHost)) {
        $path = $parts['path'] ?? '/';
        $query = isset($parts['query']) ? '?' . $parts['query'] : '';
        return $path . $query;
    }
    return $default;
}

/**
 * Neutralize CSV formula injection (Excel/Sheets) for values starting with =, +, -, @, tab, or CR.
 */
function csv_safe(mixed $value): string
{
    $str = (string)($value ?? '');
    if ($str !== '' && in_array($str[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
        return "'" . $str;
    }
    return $str;
}

function format_money(float|int|string|null $amount, string $symbol = '$'): string
{
    return $symbol . number_format((float)($amount ?? 0), 2);
}

function format_date(?string $date, string $format = 'M d, Y'): string
{
    if (!$date) {
        return '—';
    }
    $ts = strtotime($date);
    return $ts ? date($format, $ts) : '—';
}

function format_datetime(?string $date): string
{
    return format_date($date, 'M d, Y · h:i A');
}

function time_ago(?string $datetime): string
{
    if (!$datetime) {
        return 'just now';
    }
    $ts = strtotime($datetime);
    if (!$ts) {
        return '—';
    }
    $diff = time() - $ts;
    if ($diff < 60) return 'just now';
    if ($diff < 3600) return floor($diff / 60) . 'm ago';
    if ($diff < 86400) return floor($diff / 3600) . 'h ago';
    if ($diff < 604800) return floor($diff / 86400) . 'd ago';
    return date('M d, Y', $ts);
}

function user_avatar_url(?array $user): ?string
{
    $path = trim((string)($user['avatar_path'] ?? ''));
    if ($path === '') {
        return null;
    }
    $clean = ltrim(str_replace('\\', '/', $path), '/');
    return BASE_URL . '/' . $clean;
}

function role_label(string $role): string
{
    return match ($role) {
        ROLE_ADMIN   => 'Level 1 · Administrator',
        ROLE_MANAGER => 'Level 2 · Manager',
        ROLE_MEMBER  => 'Level 3 · Team Member',
        default      => ucfirst($role),
    };
}
