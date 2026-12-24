<?php
declare(strict_types=1);

/**
 * Database Connection Singleton (PDO MySQL with Prepared Statements)
 * Reads all credentials exclusively from config/env.php (never hardcoded here).
 */

final class Database
{
    private static ?PDO $instance = null;

    private function __construct() {}

    private static function config(): array
    {
        if (defined('APP_ENV') && is_array(APP_ENV) && !empty(APP_ENV)) {
            return APP_ENV;
        }
        $envFile = __DIR__ . DIRECTORY_SEPARATOR . 'env.php';
        if (!is_file($envFile)) {
            throw new RuntimeException('Missing config/env.php. Copy config/env.example.php to config/env.php.');
        }
        return (array)require $envFile;
    }

    public static function getInstance(): PDO
    {
        if (self::$instance === null) {
            $cfg = self::config();
            $host = (string)($cfg['DB_HOST'] ?? '127.0.0.1');
            $port = (string)($cfg['DB_PORT'] ?? '3306');
            $name = (string)($cfg['DB_NAME'] ?? 'crm_db');
            $user = (string)($cfg['DB_USER'] ?? '');
            $pass = (string)($cfg['DB_PASS'] ?? '');

            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $host, $port, $name);
            self::$instance = new PDO($dsn, $user, $pass, $options);
        }
        return self::$instance;
    }
}
