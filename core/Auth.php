<?php
declare(strict_types=1);

/**
 * Authentication & Session Security (Module 01)
 */
final class Auth
{
    private static ?array $cachedUser = null;

    public static function startSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            ini_set('session.use_strict_mode', '1');
            session_set_cookie_params([
                'lifetime' => 0,
                'path'     => '/',
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
            session_start();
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

    public static function attempt(string $email, string $password): bool
    {
        self::startSession();
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([strtolower(trim($email))]);
        $user = $stmt->fetch();

        if (!$user || !(int)$user['is_active'] || !password_verify($password, $user['password_hash'])) {
            self::logSecurityEvent($user['id'] ?? null, 'login_failed', 'Failed login attempt for ' . $email);
            return false;
        }

        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$user['id'];
        $_SESSION['user_role'] = $user['role'];
        self::$cachedUser = null;

        $pdo->prepare('UPDATE users SET last_login_at = NOW() WHERE id = ?')->execute([$user['id']]);
        self::logSecurityEvent((int)$user['id'], 'login_success', 'User signed in successfully');

        return true;
    }

    public static function logout(): void
    {
        self::startSession();
        $uid = self::id();
        if ($uid) {
            self::logSecurityEvent($uid, 'logout', 'User signed out');
        }
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'] ?? '', (bool)$params['secure'], (bool)$params['httponly']);
        }
        session_destroy();
        self::$cachedUser = null;
    }

    public static function requireAuth(): array
    {
        $user = self::user();
        if (!$user) {
            Response::flash('error', 'Please sign in to access the CRM.');
            Response::redirect(route_url('login'));
        }
        return $user;
    }

    public static function logSecurityEvent(?int $userId, string $eventType, string $details = ''): void
    {
        try {
            $pdo = Database::getInstance();
            $stmt = $pdo->prepare(
                'INSERT INTO security_logs (user_id, event_type, ip_address, user_agent, details)
                 VALUES (?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $userId,
                $eventType,
                $_SERVER['REMOTE_ADDR'] ?? null,
                substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 250),
                $details,
            ]);
        } catch (Throwable) {
            // Do not break auth flow if logging fails
        }
    }
}
