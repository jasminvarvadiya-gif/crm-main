<?php
declare(strict_types=1);

final class AdminSettings extends BaseModel
{
    public static function leadSources(bool $onlyActive = false): array
    {
        $sql = $onlyActive
            ? 'SELECT * FROM lead_sources WHERE is_active = 1 ORDER BY sort_order, name'
            : 'SELECT * FROM lead_sources ORDER BY sort_order, name';
        return self::db()->query($sql)->fetchAll();
    }

    public static function createLeadSource(string $name, string $color): void
    {
        $stmt = self::db()->prepare('INSERT INTO lead_sources (name, color, is_active) VALUES (?, ?, 1)');
        $stmt->execute([$name, $color ?: '#0ea5e9']);
    }

    public static function deleteLeadSource(int $id): void
    {
        self::db()->prepare('DELETE FROM lead_sources WHERE id = ?')->execute([$id]);
    }

    public static function pipelineStages(bool $onlyActive = false): array
    {
        $sql = $onlyActive
            ? 'SELECT * FROM pipeline_stages WHERE is_active = 1 ORDER BY sort_order, id'
            : 'SELECT * FROM pipeline_stages ORDER BY sort_order, id';
        return self::db()->query($sql)->fetchAll();
    }

    public static function createPipelineStage(string $name, int $probability, string $color, string $stageType, int $sortOrder): void
    {
        $slug = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($name)), '-') ?: ('stage-' . time());
        $stmt = self::db()->prepare(
            'INSERT INTO pipeline_stages (name, slug, probability, color, stage_type, sort_order, is_active)
             VALUES (?, ?, ?, ?, ?, ?, 1)'
        );
        $stmt->execute([$name, $slug, $probability, $color ?: '#6366f1', $stageType, $sortOrder]);
    }

    public static function deletePipelineStage(int $id): void
    {
        // Only delete if no deals reference it
        $cnt = self::db()->prepare('SELECT COUNT(*) FROM deals WHERE stage_id = ?');
        $cnt->execute([$id]);
        if ((int)$cnt->fetchColumn() > 0) {
            throw new RuntimeException('Cannot delete stage that currently has deals assigned.');
        }
        self::db()->prepare('DELETE FROM pipeline_stages WHERE id = ?')->execute([$id]);
    }

    private static ?array $settingsCache = null;

    public static function getSettings(): array
    {
        if (self::$settingsCache !== null) {
            return self::$settingsCache;
        }
        $rows = self::db()->query('SELECT setting_key, setting_value FROM system_settings')->fetchAll();
        $out = [];
        foreach ($rows as $r) {
            $out[$r['setting_key']] = $r['setting_value'];
        }
        self::$settingsCache = $out;
        return $out;
    }

    public static function saveSetting(string $key, string $value): void
    {
        $stmt = self::db()->prepare(
            'INSERT INTO system_settings (setting_key, setting_value) VALUES (?, ?)
             ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)'
        );
        $stmt->execute([$key, $value]);
        if (self::$settingsCache !== null) {
            self::$settingsCache[$key] = $value;
        }
    }

    public static function backups(): array
    {
        return self::db()->query(
            'SELECT b.*, u.name AS created_by_name
             FROM database_backups b
             LEFT JOIN users u ON u.id = b.created_by
             ORDER BY b.created_at DESC'
        )->fetchAll();
    }

    public static function securityLogs(int $limit = 30): array
    {
        $safeLimit = max(1, min(500, $limit));
        $stmt = self::db()->prepare(
            'SELECT s.*, u.name AS user_name, u.email AS user_email
             FROM security_logs s
             LEFT JOIN users u ON u.id = s.user_id
             ORDER BY s.created_at DESC
             LIMIT ?'
        );
        $stmt->bindValue(1, $safeLimit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Pure-PHP SQL Backup Generator (works without external mysqldump binary)
     */
    public static function generateSqlBackup(int $userId, string $type = 'manual'): array
    {
        if (!is_dir(BACKUPS_PATH)) {
            mkdir(BACKUPS_PATH, 0775, true);
        }

        $pdo = self::db();
        $filename = 'crm_backup_' . date('Y-m-d_His') . '.sql';
        $fullPath = BACKUPS_PATH . DIRECTORY_SEPARATOR . $filename;

        $sqlDump = "-- Social Amplifiers CRM Database Backup\n";
        $sqlDump .= "-- Generated: " . date('Y-m-d H:i:s') . "\n";
        $sqlDump .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

        $tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
        foreach ($tables as $table) {
            if (!preg_match('/^[a-zA-Z0-9_]+$/', (string)$table)) {
                continue;
            }
            $createRow = $pdo->query("SHOW CREATE TABLE `{$table}`")->fetch(PDO::FETCH_ASSOC);
            $createSql = $createRow['Create Table'] ?? '';
            $sqlDump .= "DROP TABLE IF EXISTS `{$table}`;\n{$createSql};\n\n";

            $rows = $pdo->query("SELECT * FROM `{$table}`")->fetchAll(PDO::FETCH_ASSOC);
            foreach ($rows as $row) {
                $cols = array_map(static fn($c) => "`{$c}`", array_keys($row));
                $vals = array_map(static function ($v) use ($pdo) {
                    return $v === null ? 'NULL' : $pdo->quote((string)$v);
                }, array_values($row));
                $sqlDump .= "INSERT INTO `{$table}` (" . implode(', ', $cols) . ") VALUES (" . implode(', ', $vals) . ");\n";
            }
            $sqlDump .= "\n";
        }

        $sqlDump .= "SET FOREIGN_KEY_CHECKS=1;\n";
        file_put_contents($fullPath, $sqlDump);
        $size = filesize($fullPath) ?: 0;

        $stmt = $pdo->prepare(
            'INSERT INTO database_backups (filename, file_size_bytes, backup_type, created_by, status, notes)
             VALUES (?, ?, ?, ?, "completed", ?)'
        );
        $stmt->execute([$filename, $size, $type, $userId, 'Generated ' . count($tables) . ' tables']);

        return ['filename' => $filename, 'size' => $size];
    }
}
