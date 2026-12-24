<?php
declare(strict_types=1);

/**
 * Application Configuration & Global Helpers
 */

define('APP_NAME', 'Social Amplifiers CRM');
define('APP_VERSION', '2.0.0');
define('ROOT_PATH', dirname(__DIR__));
define('VIEWS_PATH', ROOT_PATH . DIRECTORY_SEPARATOR . 'views');
define('CACHE_PATH', ROOT_PATH . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'views');
define('BACKUPS_PATH', ROOT_PATH . DIRECTORY_SEPARATOR . 'backups');

// Auto-detect base URL dynamically for XAMPP (/crm) or root virtual host
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
$baseUrl = rtrim($scriptDir, '/');
define('BASE_URL', $baseUrl === '' ? '' : $baseUrl);

// Role Hierarchy Constants (Blueprint Section 1)
define('ROLE_ADMIN', 'admin');     // Level 1: Full System Control
define('ROLE_MANAGER', 'manager'); // Level 2: Team Leader
define('ROLE_MEMBER', 'member');   // Level 3: Sales Executive

/**
 * Generate a route URL that works reliably with or without mod_rewrite.
 */
function route_url(string $path = '', array $query = []): string
{
    $clean = trim($path, '/');
    $params = $clean !== '' ? array_merge(['r' => $clean], $query) : $query;
    $qs = $params ? '?' . http_build_query($params) : '';
    return BASE_URL . '/index.php' . $qs;
}

/**
 * Generate an asset URL.
 */
function asset_url(string $path): string
{
    return BASE_URL . '/assets/' . ltrim($path, '/');
}

/**
 * Escape HTML safely.
 */
function e(?string $value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Format currency consistently.
 */
function format_money(float|int|string|null $amount, string $symbol = '$'): string
{
    $num = (float)($amount ?? 0);
    return $symbol . number_format($num, 2);
}

/**
 * Format datetime in a readable way.
 */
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

/**
 * Generate a safe avatar URL if the user has uploaded a profile image.
 */
function user_avatar_url(?array $user): ?string
{
    $path = trim((string)($user['avatar_path'] ?? ''));
    if ($path === '') {
        return null;
    }
    $clean = ltrim(str_replace('\\', '/', $path), '/');
    return BASE_URL . '/' . $clean;
}

/**
 * Return human-readable role label.
 */
function role_label(string $role): string
{
    return match ($role) {
        ROLE_ADMIN   => 'Level 1 · Administrator',
        ROLE_MANAGER => 'Level 2 · Manager',
        ROLE_MEMBER  => 'Level 3 · Team Member',
        default      => ucfirst($role),
    };
}
