<?php
declare(strict_types=1);

/**
 * HTTP Response, Flash Messages & JSON Helpers
 */
final class Response
{
    public static function redirect(string $url): never
    {
        $safe = function_exists('safe_redirect_url')
            ? safe_redirect_url($url, function_exists('route_url') ? route_url('dashboard') : 'index.php')
            : $url;
        header('Location: ' . $safe);
        exit;
    }

    public static function json(array $data, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    public static function flash(string $type, string $message): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            if (class_exists('Auth')) {
                Auth::startSession();
            } elseif (!headers_sent()) {
                @session_start();
            }
        }
        $_SESSION['_flash'][$type][] = $message;
    }

    public static function consumeFlash(): array
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            if (class_exists('Auth')) {
                Auth::startSession();
            } elseif (!headers_sent()) {
                @session_start();
            }
        }
        $flash = $_SESSION['_flash'] ?? [];
        unset($_SESSION['_flash']);
        return $flash;
    }
}
