<?php
declare(strict_types=1);

/**
 * Base Model with PDO access & reusable pagination helper
 */
abstract class BaseModel
{
    protected static function db(): PDO
    {
        return Database::getInstance();
    }

    /**
     * Reusable server-side pagination helper.
     *
     * @return array{items: array, total: int, page: int, per_page: int, total_pages: int}
     */
    protected static function paginate(
        string $countSql,
        string $dataSql,
        array $params,
        int $page = 1,
        int $perPage = 15
    ): array {
        $pdo = self::db();
        $page = max(1, $page);
        $perPage = max(1, min(100, $perPage));

        $cStmt = $pdo->prepare($countSql);
        $cStmt->execute($params);
        $total = (int)$cStmt->fetchColumn();

        $totalPages = max(1, (int)ceil($total / $perPage));
        $page = min($page, $totalPages);
        $offset = ($page - 1) * $perPage;

        $dStmt = $pdo->prepare($dataSql . ' LIMIT ? OFFSET ?');
        $i = 1;
        foreach ($params as $val) {
            $dStmt->bindValue($i++, $val);
        }
        $dStmt->bindValue($i++, $perPage, PDO::PARAM_INT);
        $dStmt->bindValue($i, $offset, PDO::PARAM_INT);
        $dStmt->execute();

        return [
            'items'       => $dStmt->fetchAll(),
            'total'       => $total,
            'page'        => $page,
            'per_page'    => $perPage,
            'total_pages' => $totalPages,
        ];
    }
}
