<?php

declare(strict_types=1);

require_once __DIR__ . '/../core/Database.php';

/**
 * BaseModel - كلاس أساسي مشترك لجميع الموديلز
 * يوفر دوال مشتركة للتعامل مع قاعدة البيانات
 */
abstract class BaseModel
{
    protected Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    protected function execute(string $sql, string $types = '', array $params = []): mysqli_stmt|bool
    {
        return $this->db->query($sql, $types, $params);
    }

    protected function fetchOne(string $sql, string $types = '', array $params = []): ?array
    {
        return $this->db->fetchOne($sql, $types, $params);
    }

    protected function fetchAll(string $sql, string $types = '', array $params = []): array
    {
        return $this->db->fetchAll($sql, $types, $params);
    }

    protected function insert(string $sql, string $types = '', array $params = []): int
    {
        return $this->db->insert($sql, $types, $params);
    }

    protected function fetchValue(string $sql, string $types = '', array $params = [])
    {
        $row = $this->fetchOne($sql, $types, $params);
        return $row ? array_values($row)[0] : null;
    }
}