<?php
declare(strict_types=1);

/**
 * Multi-Layer Web Application Firewall (WAF) & Security Headers
 * Protects against SQL Injection, XSS, Path Traversal, Null Bytes, Bad Methods,
 * Clickjacking, MIME-Sniffing, and Request Flooding (Rate Limiting).
 */
final class Firewall
{
    private const RATE_LIMIT_MAX_REQUESTS = 180;
    private const RATE_LIMIT_WINDOW_SEC   = 60;

    /** Keys excluded from strict SQLi regex (passwords & CSRF tokens). */
    private const SKIP_KEYS = [
        'password',
        'current_password',
        'new_password',
        'confirm_password',
        '_csrf_token',
    ];

    /** High-confidence SQL Injection signatures (avoids false positives on normal CRM text). */
    private const SQLI_PATTERNS = [
        '/\bunion\s+(?:all\s+)?select\b/i',
        '/\bselect\b.{0,80}\bfrom\s+information_schema\b/i',
        '/\b(?:sleep|benchmark|pg_sleep)\s*\(\s*\d+/i',
        '/\bwaitfor\s+delay\b/i',
        '/\b(?:load_file|extractvalue|updatexml)\s*\(/i',
        '/\binto\s+(?:outfile|dumpfile)\b/i',
        '/;\s*(?:drop|truncate|alter|delete|update|insert)\s+(?:table|database|from|into)\b/i',
        '/(?:\'|"|%27|%22)\s*(?:or|and)\s+(?:\d+\s*=\s*\d+|\'[^\']*\'\s*=\s*\'[^\']*\')/i',
        '/\b(?:or|and)\s+1\s*=\s*1\b/i',
        '/\/\*!?\d{0,5}\s*select\b/i',
        '/(?:\'|%27)\s*(?:--|#)/',
    ];

    /** High-confidence XSS / script injection signatures. */
    private const XSS_PATTERNS = [
        '/<\s*(?:script|iframe|object|embed|applet)\b/i',
        '/<\s*svg\b[^>]*\bon\w+\s*=/i',
        '/(?:javascript|vbscript)\s*:/i',
        '/data\s*:\s*text\/html/i',
        '/\bon(?:error|load|mouseover|onclick|focus|blur|animationstart)\s*=/i',
    ];

    /** Path traversal / LFI signatures. */
    private const TRAVERSAL_PATTERNS = [
        '/\.\.[\/\\\\]/',
        '/%2e%2e(?:%2f|%5c|\/|\\\\)/i',
        '/\x00|%00/i',
    ];

    /**
     * Enforce all firewall layers on the incoming request.
     */
    public static function enforce(): void
    {
        self::sendSecurityHeaders();

        if (PHP_SAPI === 'cli') {
            return;
        }

        // 1. HTTP Method allowlist
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        if (!in_array($method, ['GET', 'POST', 'HEAD'], true)) {
            self::block(405, 'invalid_method', 'Disallowed HTTP method: ' . $method);
        }

        // 1b. Basic Host Header sanity check (anti Host-header injection)
        $host = (string)($_SERVER['HTTP_HOST'] ?? '');
        if ($host !== '' && !preg_match('/^[a-zA-Z0-9.\-:\[\]]+$/', $host)) {
            self::block(400, 'waf_host', 'Invalid Host header');
        }

        // 1c. Request payload ceiling (30 MB hard cap against memory exhaustion)
        $contentLen = (int)($_SERVER['CONTENT_LENGTH'] ?? 0);
        if ($contentLen > 31457280) {
            self::block(413, 'waf_payload_size', 'Request payload too large');
        }

        // 2. Per-IP sliding-window rate limit
        self::enforceRateLimit();

        // 3. Inspect raw query string (single + double decoded) for traversal / null bytes / SQLi
        $rawQuery = urldecode((string)($_SERVER['QUERY_STRING'] ?? ''));
        $rawQueryDouble = urldecode($rawQuery);
        self::inspectValue('QUERY_STRING', $rawQuery, true);
        if ($rawQueryDouble !== $rawQuery) {
            self::inspectValue('QUERY_STRING', $rawQueryDouble, true);
        }

        // 4. Inspect GET & POST parameters
        self::inspectArray($_GET, 'GET');
        self::inspectArray($_POST, 'POST');
    }

    /**
     * Send hardened HTTP security headers.
     */
    public static function sendSecurityHeaders(): void
    {
        if (headers_sent()) {
            return;
        }
        @header_remove('X-Powered-By');
        header('X-Frame-Options: DENY');
        header('X-Content-Type-Options: nosniff');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        header('X-XSS-Protection: 1; mode=block');
        header('Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=()');
        header('Cross-Origin-Opener-Policy: same-origin');
        header('Cross-Origin-Resource-Policy: same-origin');
        header('X-Permitted-Cross-Domain-Policies: none');
        $isHttps = (!empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off')
            || strtolower((string)($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https';
        if ($isHttps) {
            header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
        }
        header(
            "Content-Security-Policy: " .
            "default-src 'self'; " .
            "script-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net; " .
            "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; " .
            "font-src 'self' https://fonts.gstatic.com data:; " .
            "img-src 'self' data: blob:; " .
            "connect-src 'self'; " .
            "frame-ancestors 'none'; " .
            "base-uri 'self'; " .
            "form-action 'self'"
        );
    }

    private static function inspectArray(array $data, string $source): void
    {
        foreach ($data as $key => $value) {
            $keyStr = (string)$key;
            if (in_array(strtolower($keyStr), self::SKIP_KEYS, true)) {
                continue;
            }
            if (is_array($value)) {
                self::inspectArray($value, "{$source}.{$keyStr}");
            } elseif (is_string($value)) {
                self::inspectValue("{$source}.{$keyStr}", $value, false);
            }
        }
    }

    private static function inspectValue(string $field, string $value, bool $isQueryString): void
    {
        if ($value === '') {
            return;
        }

        // Null-byte & Path Traversal check
        foreach (self::TRAVERSAL_PATTERNS as $pattern) {
            if (preg_match($pattern, $value)) {
                self::block(403, 'waf_traversal', "Blocked traversal/null-byte in {$field}");
            }
        }

        // SQL Injection signature check
        foreach (self::SQLI_PATTERNS as $pattern) {
            if (preg_match($pattern, $value)) {
                self::block(403, 'waf_sqli', "Blocked SQL injection attempt in {$field}");
            }
        }

        // XSS signature check
        foreach (self::XSS_PATTERNS as $pattern) {
            if (preg_match($pattern, $value)) {
                self::block(403, 'waf_xss', "Blocked XSS attempt in {$field}");
            }
        }

        // Extra check: route parameter `r` may only contain safe route chars
        if (!$isQueryString && $field === 'GET.r' && !preg_match('/^[a-zA-Z0-9_\/-]*$/', $value)) {
            self::block(400, 'waf_route', 'Invalid route characters');
        }
    }

    private static function enforceRateLimit(): void
    {
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        $dir = ROOT_PATH . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'ratelimit';
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }

        $file = $dir . DIRECTORY_SEPARATOR . md5($ip) . '.json';
        $now = time();
        $windowStart = $now - self::RATE_LIMIT_WINDOW_SEC;
        $hits = [];

        if (is_file($file)) {
            $decoded = json_decode((string)@file_get_contents($file), true);
            if (is_array($decoded)) {
                $hits = array_values(array_filter($decoded, static fn($t) => is_int($t) && $t >= $windowStart));
            }
        }

        $hits[] = $now;
        @file_put_contents($file, json_encode($hits), LOCK_EX);

        if (count($hits) > self::RATE_LIMIT_MAX_REQUESTS) {
            self::block(429, 'rate_limited', 'Rate limit exceeded for IP ' . $ip);
        }
    }

    private static function block(int $status, string $eventType, string $reason): never
    {
        // Log safely to security_logs (never break blocking if DB is down)
        try {
            if (class_exists('Auth')) {
                Auth::logSecurityEvent(Auth::id(), $eventType, $reason);
            }
        } catch (Throwable) {
        }

        http_response_code($status);
        $isAjax = strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest'
            || str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');

        if ($isAjax) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['ok' => false, 'error' => 'Request blocked by security firewall.']);
            exit;
        }

        echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Request Blocked</title></head>';
        echo '<body style="font-family:system-ui,sans-serif;background:#f8fafc;display:grid;place-items:center;min-height:100vh;margin:0;">';
        echo '<div style="max-width:440px;background:#fff;border:1px solid #fecaca;border-radius:14px;padding:28px;text-align:center;">';
        echo '<h2 style="margin:0 0 8px;color:#b91c1c;">Access Blocked (' . $status . ')</h2>';
        echo '<p style="margin:0;color:#475569;font-size:14px;">Your request was blocked by the Social Amplifiers CRM Security Firewall.</p>';
        echo '</div></body></html>';
        exit;
    }
}
