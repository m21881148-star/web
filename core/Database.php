<?php
declare(strict_types=1);

/**
 * Database Singleton Class
 * 
 * تطبيق Singleton Pattern
 * جميع الاستعلامات باستخدام Prepared Statements
 */

class Database {
    private static ?self $instance = null;
    private mysqli $connection;

    /**
     * Private constructor
     */
    private function __construct() {
        $this->connection = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

        if ($this->connection->connect_error) {
            throw new RuntimeException('Database connection failed.');
        }

        $this->connection->set_charset('utf8mb4');
    }

    /**
     * Get single instance
     */
    public static function getInstance(): self {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Get raw connection (if needed)
     */
    public function getConnection(): mysqli {
        return $this->connection;
    }

    /**
     * Execute prepared statement
     * 
     * SELECT → mysqli_result
     * INSERT/UPDATE/DELETE → true
     */
    public function query(string $sql, string $types = '', array $params = []) {
        $stmt = $this->connection->prepare($sql);

        if (!$stmt) {
            throw new RuntimeException('Database query failed.');
        }

        if ($types !== '' && !empty($params)) {
            $stmt->bind_param($types, ...$params);
        }

        if (!$stmt->execute()) {
            throw new RuntimeException('Database execution failed.');
        }

        $result = $stmt->get_result();

        // SELECT queries
        if ($result !== false) {
            return $result;
        }

        // Non-SELECT queries
        return true;
    }

    /**
     * Fetch all rows
     */
    public function fetchAll(string $sql, string $types = '', array $params = []): array {
        $result = $this->query($sql, $types, $params);

        if ($result instanceof mysqli_result) {
            return $result->fetch_all(MYSQLI_ASSOC);
        }

        return [];
    }

    /**
     * Fetch single row
     */
    public function fetchOne(string $sql, string $types = '', array $params = []): ?array {
        $result = $this->query($sql, $types, $params);

        if ($result instanceof mysqli_result) {
            return $result->fetch_assoc() ?: null;
        }

        return null;
    }

    /**
     * Fetch single value
     */
    public function fetchValue(string $sql, string $types = '', array $params = []): mixed {
        $row = $this->fetchOne($sql, $types, $params);
        return $row ? array_values($row)[0] : null;
    }

    /**
     * Last inserted ID
     */
    public function lastInsertId(): int {
        return (int)$this->connection->insert_id;
    }

    /**
     * Insert helper
     */
    public function insert(string $sql, string $types = '', array $params = []): int {
        $this->query($sql, $types, $params);
        return $this->lastInsertId();
    }

    /**
     * Transactions
     */
    public function beginTransaction(): void {
        $this->connection->begin_transaction();
    }

    public function commit(): void {
        $this->connection->commit();
    }

    public function rollback(): void {
        $this->connection->rollback();
    }

    /**
     * Prevent cloning
     */
    private function __clone() {}

    /**
     * Prevent unserialize
     */
    public function __wakeup() {
        throw new RuntimeException('Cannot unserialize singleton');
    }
}