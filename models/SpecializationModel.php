<?php
declare(strict_types=1);

require_once __DIR__ . '/BaseModel.php';

/**
 * SpecializationModel - إدارة التخصصات الطبية
 */
final class SpecializationModel extends BaseModel {

    /**
     * Get all specializations
     */
    public function getAll(): array {
        return $this->fetchAll("SELECT * FROM specializations ORDER BY name ASC");
    }

    /**
     * Create new specialization
     */
    public function create(string $name): int {
        return $this->insert(
            "INSERT INTO specializations (name) VALUES (?)", 
            's', 
            [$name]
        );
    }

    /**
     * Check if specialization can be safely deleted
     */
    public function isSafeToDelete(int $id): bool {
        $count = (int)$this->fetchValue(
            'SELECT COUNT(*) FROM doctors WHERE specialization_id = ?', 
            'i', 
            [$id]
        );
        return $count === 0;
    }

    /**
     * Delete specialization (only after isSafeToDelete check)
     */
    public function delete(int $id): bool {
        return (bool)$this->execute(
            "DELETE FROM specializations WHERE id = ?", 
            'i', 
            [$id]
        );
    }
}

class_alias(SpecializationModel::class, 'Specialization');