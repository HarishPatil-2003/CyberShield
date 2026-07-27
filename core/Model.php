<?php
/**
 * CyberShield - Base Model (Active Record-style with PDO)
 */

abstract class Model
{
    protected PDO    $db;
    protected string $table  = '';
    protected string $primaryKey = 'id';

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    // ─── Basic CRUD ───────────────────────────────────────────────────────────

    /**
     * Find a record by primary key.
     */
    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM `{$this->table}` WHERE `{$this->primaryKey}` = ? LIMIT 1"
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * Find first record matching conditions.
     */
    public function findBy(string $column, mixed $value): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM `{$this->table}` WHERE `{$column}` = ? LIMIT 1"
        );
        $stmt->execute([$value]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * Get all records (optional limit).
     */
    public function all(int $limit = 0, string $orderBy = '', string $direction = 'ASC'): array
    {
        $sql = "SELECT * FROM `{$this->table}`";
        if ($orderBy) {
            $sql .= " ORDER BY `{$orderBy}` {$direction}";
        }
        if ($limit > 0) {
            $sql .= " LIMIT {$limit}";
        }
        return $this->db->query($sql)->fetchAll();
    }

    /**
     * Get all records matching a column value.
     */
    public function where(string $column, mixed $value, string $orderBy = '', string $dir = 'ASC'): array
    {
        $sql = "SELECT * FROM `{$this->table}` WHERE `{$column}` = ?";
        if ($orderBy) {
            $sql .= " ORDER BY `{$orderBy}` {$dir}";
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$value]);
        return $stmt->fetchAll();
    }

    /**
     * Insert a record and return the new ID.
     */
    public function insert(array $data): int
    {
        $columns      = implode('`, `', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        $stmt = $this->db->prepare(
            "INSERT INTO `{$this->table}` (`{$columns}`) VALUES ({$placeholders})"
        );
        $stmt->execute(array_values($data));
        return (int) $this->db->lastInsertId();
    }

    /**
     * Update record(s) matching condition.
     */
    public function update(array $data, string $where, array $whereValues = []): int
    {
        $sets = implode(', ', array_map(fn($k) => "`{$k}` = ?", array_keys($data)));
        $stmt = $this->db->prepare(
            "UPDATE `{$this->table}` SET {$sets} WHERE {$where}"
        );
        $stmt->execute([...array_values($data), ...$whereValues]);
        return $stmt->rowCount();
    }

    /**
     * Delete record(s) matching condition.
     */
    public function delete(string $where, array $values = []): int
    {
        $stmt = $this->db->prepare("DELETE FROM `{$this->table}` WHERE {$where}");
        $stmt->execute($values);
        return $stmt->rowCount();
    }

    /**
     * Count records (optional WHERE).
     */
    public function count(string $where = '', array $values = []): int
    {
        $sql = "SELECT COUNT(*) FROM `{$this->table}`";
        if ($where) {
            $sql .= " WHERE {$where}";
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($values);
        return (int) $stmt->fetchColumn();
    }

    /**
     * Execute a raw prepared query and return all results.
     */
    protected function query(string $sql, array $params = []): array
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Execute a raw prepared query and return one result.
     */
    protected function queryOne(string $sql, array $params = []): ?array
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * Execute a raw prepared statement (INSERT/UPDATE/DELETE).
     */
    protected function execute(string $sql, array $params = []): int
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->rowCount();
    }

    /**
     * Paginate results.
     *
     * @return array ['data' => [...], 'total' => int, 'pages' => int, 'current' => int]
     */
    protected function paginate(string $sql, array $params = [], int $perPage = 10, int $page = 1): array
    {
        // Count total
        $countSql  = "SELECT COUNT(*) FROM ({$sql}) AS sub";
        $countStmt = $this->db->prepare($countSql);
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $pages  = $perPage > 0 ? (int) ceil($total / $perPage) : 1;
        $offset = ($page - 1) * $perPage;

        $pagedSql  = $sql . " LIMIT {$perPage} OFFSET {$offset}";
        $dataStmt  = $this->db->prepare($pagedSql);
        $dataStmt->execute($params);
        $data = $dataStmt->fetchAll();

        return [
            'data'    => $data,
            'total'   => $total,
            'pages'   => $pages,
            'current' => $page,
            'perPage' => $perPage,
        ];
    }
}
