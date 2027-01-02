<?php
declare(strict_types=1);

/**
 * CSRF Protection (Module 01: Authentication & Security)
 */
final class Csrf
{
    private const SESSION_KEY = '_csrf_token';

    public static function token(): string
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            if (class_exists('Auth')) {
                Auth::startSession();
            } elseif (!headers_sent()) {
                @session_start();
            }
        }
        if (empty($_SESSION[self::SESSION_KEY])) {
            $_SESSION[self::SESSION_KEY] = bin2hex(random_bytes(32));
        }
        return $_SESSION[self::SESSION_KEY];
    }

    public static function field(): string
    {
        return '<input type="hidden" name="_csrf_token" value="' . e(self::token()) . '">';
    }

    public static function verify(?string $submittedToken = null): bool
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            if (class_exists('Auth')) {
                Auth::startSession();
            } elseif (!headers_sent()) {
                @session_start();
            }
        }
        $token = $submittedToken
            ?? ($_POST['_csrf_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? ''));
        $stored = $_SESSION[self::SESSION_KEY] ?? '';

        return $stored !== '' && is_string($token) && hash_equals($stored, $token);
    }

    public static function verifyOrAbort(): void
    {
        if (!self::verify()) {
            if (class_exists('Auth')) {
                Auth::logSecurityEvent(Auth::id(), 'csrf_failed', 'Invalid or missing CSRF token on ' . ($_SERVER['REQUEST_URI'] ?? ''));
            }
            http_response_code(403);
            if (self::isAjax()) {
                header('Content-Type: application/json');
                echo json_encode(['error' => 'Invalid or expired CSRF token.']);
                exit;
            }
            Response::flash('error', 'Security check failed (CSRF). Please try again.');
            Response::redirect($_SERVER['HTTP_REFERER'] ?? route_url('dashboard'));
        }
    }

    private static function isAjax(): bool
    {
        return strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest'
            || str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');
    }
}
