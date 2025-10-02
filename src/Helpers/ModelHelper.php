<?php
declare(strict_types=1);

namespace Modular\Helpers;

/**
 * Class ModelHelper
 *
 * Provides basic database interaction methods for models.
 * Extend this class in your models for common functionality.
 */
class ModelHelper
{
    /**
     * Get the PDO database connection from the Database singleton.
     * @return \PDO
     * @throws \Exception
     */
    protected static function getConnection()
    {
        return DatabaseHelpers::getInstance()->getConnection();
    }

    /**
     * Find a record by primary key.
     * @param string $table
     * @param string $primaryKey
     * @param mixed $id
     * @return array|null
     */
    public static function find(string $table, string $primaryKey, mixed $id)
    {
        $db = self::getConnection();
        $stmt = $db->prepare("SELECT * FROM `$table` WHERE `$primaryKey` = :id LIMIT 1");
        $stmt->bindValue(':id', $id);
        $stmt->execute();
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $result ?: null;
    }

    public static function findOne($table, $conditions)
    {
        $db = self::getConnection();
        $where = [];
        foreach ($conditions as $col => $val) {
            $where[] = "`$col` = :$col";
        }
        $sql = "SELECT * FROM `$table` WHERE " . implode(' AND ', $where) . " LIMIT 1";
        $stmt = $db->prepare($sql);
        foreach ($conditions as $col => $val) {
            $stmt->bindValue(":$col", $val);
        }
        $stmt->execute();
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    /**
     * Get all records from a table.
     * @param string $table
     * @param array $where (optional)
     * @return array
     */
    public static function all($table, $where = [])
    {
        $db = self::getConnection();
        $sql = "SELECT * FROM `$table`";
        if ($where) {
            $clauses = [];
            foreach ($where as $col => $val) {
                $clauses[] = "`$col` = :$col";
            }
            $sql .= " WHERE " . implode(' AND ', $clauses);
        }
        $stmt = $db->prepare($sql);
        foreach ($where as $col => $val) {
            $stmt->bindValue(":$col", $val);
        }
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Insert a new record.
     * @param string $table
     * @param array $data
     * @return int Inserted ID
     */
    public static function insert(string $table, array $data): int
    {
        $db = self::getConnection();
        $columns = array_keys($data);
        $placeholders = array_map(function($col) { return ":$col"; }, $columns);
        $sql = "INSERT INTO `$table` (" . implode(',', $columns) . ") VALUES (" . implode(',', $placeholders) . ")";
        $stmt = $db->prepare($sql);
        foreach ($data as $col => $val) {
            $stmt->bindValue(":$col", $val);
        }
        $stmt->execute();
        return (int) $db->lastInsertId();
    }

    /**
     * Update a record by primary key.
     * @param string $table
     * @param string $primaryKey
     * @param mixed $id
     * @param array $data
     * @return bool
     */
    public static function update($table, $primaryKey, $id, $data):bool
    {
        $db = self::getConnection();
        $set = [];
        foreach ($data as $col => $val) {
            $set[] = "`$col` = :$col";
        }
        $sql = "UPDATE `$table` SET " . implode(',', $set) . " WHERE `$primaryKey` = :id";
        $stmt = $db->prepare($sql);
        foreach ($data as $col => $val) {
            $stmt->bindValue(":$col", $val);
        }
        $stmt->bindValue(':id', $id);
        return $stmt->execute();
    }

    /**
     * Delete a record by primary key.
     * @param string $table
     * @param string $primaryKey
     * @param mixed $id
     * @return bool
     */
    public static function delete($table, $primaryKey, $id)
    {
        $db = self::getConnection();
        $stmt = $db->prepare("DELETE FROM `$table` WHERE `$primaryKey` = :id");
        $stmt->bindValue(':id', $id);
        return $stmt->execute();
    }

    /**
     * Run a custom query safely.
     * @param string $sql
     * @param array $params
     * @return array
     */
    public static function query($sql, $params = [])
    {
        $db = self::getConnection();
        $stmt = $db->prepare($sql);
        foreach ($params as $key => $val) {
            $stmt->bindValue(is_int($key) ? $key + 1 : $key, $val);
        }
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Get paginated records from a table.
     * @param string $table
     * @param int $page
     * @param int $perPage
     * @param array $where (optional)
     * @return array ["data" => array, "total" => int, "page" => int, "perPage" => int]
     */
    public static function paginate($table, $page = 1, $perPage = 10, $where = [])
    {
        $db = self::getConnection();
        $offset = ($page - 1) * $perPage;
        $sql = "SELECT * FROM `$table`";
        $countSql = "SELECT COUNT(*) FROM `$table`";
        $params = [];
        if ($where) {
            $clauses = [];
            foreach ($where as $col => $val) {
                $clauses[] = "`$col` = :$col";
                $params[":$col"] = $val;
            }
            $sql .= " WHERE " . implode(' AND ', $clauses);
            $countSql .= " WHERE " . implode(' AND ', $clauses);
        }
        $sql .= " LIMIT :limit OFFSET :offset";
        $stmt = $db->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v);
        }
        $stmt->bindValue(':limit', (int)$perPage, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, \PDO::PARAM_INT);
        $stmt->execute();
        $data = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        $countStmt = $db->prepare($countSql);
        foreach ($params as $k => $v) {
            $countStmt->bindValue($k, $v);
        }
        $countStmt->execute();
        $total = (int)$countStmt->fetchColumn();
        return [
            'data' => $data,
            'total' => $total,
            'page' => $page,
            'perPage' => $perPage
        ];
    }

    /**
     * Soft delete a record by primary key (assumes a 'deleted_at' column).
     * @param string $table
     * @param string $primaryKey
     * @param mixed $id
     * @return bool
     */
    public static function softDelete($table, $primaryKey, $id)
    {
        $db = self::getConnection();
        $sql = "UPDATE `$table` SET `deleted_at` = NOW() WHERE `$primaryKey` = :id";
        $stmt = $db->prepare($sql);
        $stmt->bindValue(':id', $id);
        return $stmt->execute();
    }

    /**
     * Restore a soft-deleted record (assumes a 'deleted_at' column).
     * @param string $table
     * @param string $primaryKey
     * @param mixed $id
     * @return bool
     */
    public static function restore($table, $primaryKey, $id)
    {
        $db = self::getConnection();
        $sql = "UPDATE `$table` SET `deleted_at` = NULL WHERE `$primaryKey` = :id";
        $stmt = $db->prepare($sql);
        $stmt->bindValue(':id', $id);
        return $stmt->execute();
    }

    /**
     * Get related records (basic hasMany relationship).
     * @param string $relatedTable
     * @param string $foreignKey
     * @param mixed $value
     * @return array
     */
    public static function hasMany($relatedTable, $foreignKey, $value)
    {
        $db = self::getConnection();
        $sql = "SELECT * FROM `$relatedTable` WHERE `$foreignKey` = :value";
        $stmt = $db->prepare($sql);
        $stmt->bindValue(':value', $value);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Get a related record (basic belongsTo relationship).
     * @param string $relatedTable
     * @param string $localKey
     * @param mixed $value
     * @return array|null
     */
    public static function belongsTo($relatedTable, $localKey, $value)
    {
        $db = self::getConnection();
        $sql = "SELECT * FROM `$relatedTable` WHERE `$localKey` = :value LIMIT 1";
        $stmt = $db->prepare($sql);
        $stmt->bindValue(':value', $value);
        $stmt->execute();
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $result ?: null;
    }

    /**
     * Retrieves the last inserted ID.
     *
     * @return string The ID of the last inserted record.
     */
    public function getInsertID(): string
    {
        $db = self::getConnection();
        return $db->lastInsertId();
    }

    public function hashGetId(string $table, string $HashId): int
    {
        $db_data = $this->all($table);

        foreach ($db_data as $data) {
            if (isset($data['id'])) {
                $hashed = hash('sha256', (string) $data['id']);
                if ($hashed === $HashId) {
                    return (int) $data['id'];
                }
            }
        }
        return 0;
    }

    /**
     * Generic update method for any table.
     *
     * @param string $tableName Table to update
     * @param array $where Associative array of WHERE conditions
     * @param array $data Associative array of column => values to update
     * @return bool True on success, false on failure
     */
    public function updateT(string $tableName, array $where, array $data): bool
    {
        if (empty($data) || empty($where)) {
            return false;
        }
        $set = implode(', ', array_map(fn($col) => "$col = ?", array_keys($data)));
        $whereClause = implode(' AND ', array_map(fn($col) => "$col = ?", array_keys($where)));
        $sql = "UPDATE $tableName SET $set WHERE $whereClause";
        $stmt = $this->getConnection()->prepare($sql);
        if (!$stmt) {
            return false;
        }
        $values = array_values($data);
        $whereValues = array_values($where);
        return $stmt->execute([...$values, ...$whereValues]);
    }

    /**
     * Generic database insert method
     * 
     * @param array $data Associative array of column => values
     * @param string $tableName Table to insert into
     * @return bool True on success, false on failure
     * @throws \PDOException If database operation fails
     */
    public function insertT(array $data, string $tableName): bool
    {
        if (!empty($this->errors)) {
            return false;
        }
        $columns = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        $sql = "INSERT INTO $tableName ($columns) VALUES ($placeholders)";
        $stmt = $this->getConnection()->prepare($sql);
        if (!$stmt) {
            return false;
        }
        return $stmt->execute(array_values($data));
    }
} 
