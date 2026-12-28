<?php
declare(strict_types=1);

/**
 * Authentication, Hardened Cookies & Sessions, and Brute-Force Protection
 */
final class Auth
{
    private const COOKIE_NAME            = 'AMPLIFY_CRM_SID';
    private const MAX_FAILED_ATTEMPTS    = 5;
    private const LOCKOUT_MINUTES        = 15;
    private const DEFAULT_IDLE_MINUTES   = 120;
    private const ABSOLUTE_MAX_SECONDS   = 43200; // 12 hours
    private const ROTATE_INTERVAL_SECOND = 1800;  // 30 minutes

    private static ?array $cachedUser = null;

    /**
     * Detect whether the current request is over HTTPS (including reverse proxies).
     */
    private static function isHttps(): bool
    {
        if (!empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off') {
            return true;
        }
        return strtolower((string)($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https';
    }

    /**
     * Start a hardened PHP session with strict cookie attributes.
     */
    public static function startSession(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        if (PHP_SAPI !== 'cli' && !headers_sent()) {
            ini_set('session.use_strict_mode', '1');
            ini_set('session.use_only_cookies', '1');
            ini_set('session.use_trans_sid', '0');
            ini_set('session.sid_length', '48');
            ini_set('session.sid_bits_per_character', '6');

            session_name(self::COOKIE_NAME);
            session_set_cookie_params([
                'lifetime' => 0,
                'path'     => '/',
                'domain'   => '',
                'secure'   => self::isHttps(),
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
        }

        @session_start();

        // Enforce lifecycle checks on active authenticated sessions
        if (!empty($_SESSION['user_id'])) {
            self::enforceSessionSecurity();
        }
    }

    /**
     * Read idle timeout (minutes) from system_settings, with safe fallback.
     */
    private static function idleTimeoutSeconds(): int
    {
        try {
            $stmt = Database::getInstance()->prepare("SELECT setting_value FROM system_settings WHERE setting_key = 'session_timeout_minutes' LIMIT 1");
            $stmt->execute();
            $mins = (int)$stmt->fetchColumn();
            if ($mins >= 5 && $mins <= 1440) {
                return $mins * 60;
            }
        } catch (Throwable) {
        }
        return self::DEFAULT_IDLE_MINUTES * 60;
    }

    /**
     * Validate User-Agent binding, idle timeout, absolute lifetime, and periodic ID rotation.
     */
    private static function enforceSessionSecurity(): void
    {
        $now = time();
        $uid = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;

        // 1. User-Agent fingerprint check (session hijacking defense)
        $currentUaHash = hash('sha256', (string)($_SERVER['HTTP_USER_AGENT'] ?? 'cli'));
        if (!empty($_SESSION['_ua_hash']) && !hash_equals((string)$_SESSION['_ua_hash'], $currentUaHash)) {
            self::logSecurityEvent($uid, 'session_hijack_blocked', 'Session User-Agent mismatch');
            self::destroySessionData();
            return;
        }

        // 2. Idle inactivity timeout
        $idleLimit = self::idleTimeoutSeconds();
        if (!empty($_SESSION['_last_activity']) && ($now - (int)$_SESSION['_last_activity']) > $idleLimit) {
            self::logSecurityEvent($uid, 'session_timeout', 'Session expired after inactivity');
            self::destroySessionData();
            $_SESSION['_expired_notice'] = 'Your session expired due to inactivity. Please sign in again.';
            return;
        }

        // 3. Absolute session lifetime (12 hours)
        if (!empty($_SESSION['_created_at']) && ($now - (int)$_SESSION['_created_at']) > self::ABSOLUTE_MAX_SECONDS) {
            self::logSecurityEvent($uid, 'session_expired', 'Absolute session lifetime reached');
            self::destroySessionData();
            $_SESSION['_expired_notice'] = 'For your security, please sign in again.';
            return;
        }

        // 4. Periodic session ID rotation (every 30 minutes)
        if (empty($_SESSION['_rotated_at']) || ($now - (int)$_SESSION['_rotated_at']) > self::ROTATE_INTERVAL_SECOND) {
            if (!headers_sent()) {
                @session_regenerate_id(true);
            }
            $_SESSION['_rotated_at'] = $now;
        }

        $_SESSION['_last_activity'] = $now;
    }

    /**
     * Wipe session data & expire cookie safely, starting a fresh empty session for flash notices.
     */
    private static function destroySessionData(): void
    {
        $_SESSION = [];
        if (PHP_SAPI !== 'cli' && ini_get('session.use_cookies') && !headers_sent()) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires'  => time() - 42000,
                'path'     => $params['path'] ?: '/',
                'domain'   => $params['domain'] ?? '',
                'secure'   => (bool)$params['secure'],
                'httponly' => (bool)$params['httponly'],
                'samesite' => $params['samesite'] ?? 'Lax',
            ]);
        }
        @session_destroy();
        self::$cachedUser = null;
        if (PHP_SAPI !== 'cli' && !headers_sent()) {
            @session_start();
        }
    }

    public static function check(): bool
    {
        self::startSession();
        return !empty($_SESSION['user_id']);
    }

    public static function id(): ?int
    {
        self::startSession();
        return isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;
    }

    public static function user(): ?array
    {
        if (!self::check()) {
            return null;
        }
        if (self::$cachedUser !== null && (int)self::$cachedUser['id'] === self::id()) {
            return self::$cachedUser;
        }

        $pdo = Database::getInstance();
        $stmt = $pdo->prepare(
            'SELECT u.*, m.name AS manager_name
             FROM users u
             LEFT JOIN users m ON m.id = u.manager_id
             WHERE u.id = ? AND u.is_active = 1
             LIMIT 1'
        );
        $stmt->execute([self::id()]);
        $user = $stmt->fetch();

        if (!$user) {
            self::logout();
            return null;
        }

        self::$cachedUser = $user;
        return $user;
    }

    public static function isThrottled(string $email): bool
    {
        $pdo = Database::getInstance();
        $ip = $_SERVER['REMOTE_ADDR'] ?? '';
        $stmt = $pdo->prepare(
            "SELECT COUNT(*) FROM security_logs
             WHERE event_type = 'login_failed'
               AND (email = ? OR ip_address = ?)
               AND created_at >= DATE_SUB(NOW(), INTERVAL ? MINUTE)"
        );
        $stmt->execute([strtolower(trim($email)), $ip, self::LOCKOUT_MINUTES]);
        return (int)$stmt->fetchColumn() >= self::MAX_FAILED_ATTEMPTS;
    }

    public static function attemptStatus(string $email, string $password): string
    {
        self::startSession();
        $cleanEmail = strtolower(trim($email));

        if (self::isThrottled($cleanEmail)) {
            return 'throttled';
        }

        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$cleanEmail]);
        $user = $stmt->fetch();

        if (!$user || !(int)$user['is_active'] || !password_verify($password, $user['password_hash'])) {
            self::logSecurityEvent($user['id'] ?? null, 'login_failed', 'Failed login attempt', $cleanEmail);
            return 'invalid';
        }

        $now = time();
        if (!headers_sent()) {
            @session_regenerate_id(true);
        }
        $_SESSION['user_id']        = (int)$user['id'];
        $_SESSION['user_role']      = $user['role'];
        $_SESSION['_created_at']    = $now;
        $_SESSION['_last_activity'] = $now;
        $_SESSION['_rotated_at']    = $now;
        $_SESSION['_ua_hash']       = hash('sha256', (string)($_SERVER['HTTP_USER_AGENT'] ?? 'cli'));
        unset($_SESSION['_expired_notice']);
        self::$cachedUser = null;

        $pdo->prepare('UPDATE users SET last_login_at = NOW() WHERE id = ?')->execute([$user['id']]);
        self::logSecurityEvent((int)$user['id'], 'login_success', 'User signed in', $cleanEmail);

        return 'ok';
    }

    public static function attempt(string $email, string $password): bool
    {
        return self::attemptStatus($email, $password) === 'ok';
    }

    public static function logout(): void
    {
        self::startSession();
        $uid = self::id();
        if ($uid) {
            self::logSecurityEvent($uid, 'logout', 'User signed out');
        }
        self::destroySessionData();
    }

    /**
     * Return safe, non-sensitive metadata about the active session & cookie.
     */
    public static function sessionInfo(): array
    {
        self::startSession();
        $sid = session_id();
        $idleSecs = self::idleTimeoutSeconds();
        $lastAct = (int)($_SESSION['_last_activity'] ?? time());
        $created = (int)($_SESSION['_created_at'] ?? time());
        $expiresInMins = max(0, (int)ceil(($idleSecs - (time() - $lastAct)) / 60));

        return [
            'cookie_name'     => session_name(),
            'masked_sid'      => $sid ? '••••' . substr($sid, -6) : '—',
            'httponly'        => true,
            'samesite'        => 'Lax',
            'secure'          => self::isHttps(),
            'started_at'      => date('M d, Y · h:i A', $created),
            'timeout_minutes' => (int)($idleSecs / 60),
            'expires_in_mins' => $expiresInMins,
            'ip_address'      => $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1',
        ];
    }

    public static function requireAuth(): array
    {
        $user = self::user();
        if (!$user) {
            $notice = $_SESSION['_expired_notice'] ?? 'Please sign in to access the CRM.';
            unset($_SESSION['_expired_notice']);
            Response::flash('error', $notice);
            Response::redirect(route_url('login'));
        }
        return $user;
    }

    public static function logSecurityEvent(?int $userId, string $eventType, string $details = '', ?string $email = null): void
    {
        try {
            $pdo = Database::getInstance();
            $stmt = $pdo->prepare(
                'INSERT INTO security_logs (user_id, email, event_type, ip_address, user_agent, details)
                 VALUES (?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $userId,
                $email ? strtolower(trim($email)) : null,
                $eventType,
                $_SERVER['REMOTE_ADDR'] ?? null,
                substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 250),
                $details,
            ]);
        } catch (Throwable) {
        }
    }
}
