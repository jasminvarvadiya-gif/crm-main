<?php
declare(strict_types=1);

final class CustomField extends BaseModel
{
    public static function all(): array
    {
        return self::db()->query('SELECT * FROM custom_fields ORDER BY entity_type, sort_order, id')->fetchAll();
    }

    public static function forEntity(string $entityType): array
    {
        $stmt = self::db()->prepare('SELECT * FROM custom_fields WHERE entity_type = ? AND is_active = 1 ORDER BY sort_order, id');
        $stmt->execute([$entityType]);
        return $stmt->fetchAll();
    }

    public static function valuesFor(string $entityType, int $entityId): array
    {
        $stmt = self::db()->prepare(
            'SELECT cf.id, cf.field_key, cf.field_label, cf.field_type, cfv.field_value
             FROM custom_fields cf
             LEFT JOIN custom_field_values cfv
               ON cfv.custom_field_id = cf.id AND cfv.entity_type = ? AND cfv.entity_id = ?
             WHERE cf.entity_type = ? AND cf.is_active = 1
             ORDER BY cf.sort_order, cf.id'
        );
        $stmt->execute([$entityType, $entityId, $entityType]);
        $map = [];
        foreach ($stmt->fetchAll() as $row) {
            $map[(int)$row['id']] = $row['field_value'];
        }
        return $map;
    }

    public static function saveValues(string $entityType, int $entityId, array $submitted): void
    {
        if (empty($submitted)) {
            return;
        }
        $stmt = self::db()->prepare(
            'INSERT INTO custom_field_values (custom_field_id, entity_type, entity_id, field_value)
             VALUES (?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE field_value = VALUES(field_value)'
        );
        foreach ($submitted as $fieldId => $value) {
            if (!is_numeric($fieldId)) {
                continue;
            }
            $stmt->execute([(int)$fieldId, $entityType, $entityId, trim((string)$value)]);
        }
    }

    public static function create(array $data): void
    {
        $key = preg_replace('/[^a-z0-9_]+/', '_', strtolower(trim($data['field_label'])));
        $key = trim($key, '_') ?: ('field_' . time());

        $optionsJson = null;
        if ($data['field_type'] === 'select' && !empty($data['options_raw'])) {
            $opts = array_values(array_filter(array_map('trim', explode(',', $data['options_raw']))));
            $optionsJson = json_encode($opts);
        }

        $stmt = self::db()->prepare(
            'INSERT INTO custom_fields (entity_type, field_label, field_key, field_type, options_json, is_required, is_active, sort_order)
             VALUES (?, ?, ?, ?, ?, ?, 1, ?)'
        );
        $stmt->execute([
            $data['entity_type'],
            $data['field_label'],
            $key,
            $data['field_type'],
            $optionsJson,
            (int)($data['is_required'] ?? 0),
            (int)($data['sort_order'] ?? 0),
        ]);
    }

    public static function delete(int $id): void
    {
        self::db()->prepare('DELETE FROM custom_fields WHERE id = ?')->execute([$id]);
    }
}
