<?php
declare(strict_types=1);

/**
 * Base Model with PDO access
 */
abstract class BaseModel
{
    protected static function db(): PDO
    {
        return Database::getInstance();
    }
}
