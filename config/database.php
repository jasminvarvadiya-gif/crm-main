<?php
declare(strict_types=1);

/**
 * Database Connection Singleton (PDO MySQL with Prepared Statements)
 */

define('DB_HOST', getenv('CRM_DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('CRM_DB_PORT') ?: '3306');
define('DB_NAME', getenv('CRM_DB_NAME') ?: 'crm_db');
define('DB_USER', getenv('CRM_DB_USER') ?: 'root');
define('DB_PASS', getenv('CRM_DB_PASS') !== false ? getenv('CRM_DB_PASS') : '');

final class Database
{
    private static ?PDO $instance = null;

    private function __construct() {}

    public static function getInstance(): PDO
    {
        if (self::$instance === null) {
            $dsn = sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
                DB_HOST,
                DB_PORT,
                DB_NAME
            );
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];
            self::$instance = new PDO($dsn, DB_USER, DB_PASS, $options);
        }
        return self::$instance;
    }

    /**
     * Connect without selecting a database (used by setup/installer).
     */
    public static function getServerConnection(): PDO
    {
        $dsn = sprintf('mysql:host=%s;port=%s;charset=utf8mb4', DB_HOST, DB_PORT);
        return new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }
}
