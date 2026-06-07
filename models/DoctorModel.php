<?php
declare(strict_types=1);

require_once __DIR__ . '/BaseModel.php';

/**
 * DoctorModel - إدارة بيانات الأطباء
 */
final class DoctorModel extends BaseModel {

    /**
     * Get all doctors with user and specialization info
     */
    public function getAllWithUser(): array {
        return $this->fetchAll(
            "SELECT d.*, u.name as doctor_name, u.email, s.name as specialization
             FROM doctors d
             JOIN users u ON d.user_id = u.id
             JOIN specializations s ON d.specialization_id = s.id
             ORDER BY u.name ASC"
        );
    }

    public function countAll(): int {
        return (int)$this->fetchValue("SELECT COUNT(*) FROM doctors");
    }

    public function getAllPaginated(int $page, int $perPage): array {
        $offset = ($page - 1) * $perPage;
        return $this->fetchAll(
            "SELECT d.*, u.name as doctor_name, u.email, s.name as specialization
             FROM doctors d
             JOIN users u ON d.user_id = u.id
             JOIN specializations s ON d.specialization_id = s.id
             ORDER BY u.name ASC 
             LIMIT ? OFFSET ?",
            'ii',
            [$perPage, $offset]
        );
    }

    public function findById(int $id): ?array {
        return $this->fetchOne(
            "SELECT d.*, u.name as doctor_name, u.email, s.name as specialization
             FROM doctors d
             JOIN users u ON d.user_id = u.id
             JOIN specializations s ON d.specialization_id = s.id
             WHERE d.id = ?",
            'i',
            [$id]
        );
    }

    public function findByUserId(int $userId): ?array {
        return $this->fetchOne(
            "SELECT d.*, u.name as doctor_name, u.email, s.name as specialization
             FROM doctors d
             JOIN users u ON d.user_id = u.id
             JOIN specializations s ON d.specialization_id = s.id
             WHERE d.user_id = ?",
            'i',
            [$userId]
        );
    }

    /**
     * Create doctor record (called after creating user with role=doctor)
     */
    public function create(int $userId, int $specializationId, float $consultationFee = 0.0, string $availableDays = 'Sun,Mon,Tue,Wed,Thu', ?string $bio = null): int {
        return $this->insert(
            "INSERT INTO doctors (user_id, specialization_id, consultation_fee, available_days, bio) 
             VALUES (?,?,?,?,?)",
            'iidss',
            [$userId, $specializationId, $consultationFee, $availableDays, $bio]
        );
    }

    public function update(int $id, int $specializationId, float $fee, string $days, ?string $bio): bool {
        return (bool)$this->execute(
            "UPDATE doctors 
             SET specialization_id = ?, 
                 consultation_fee = ?, 
                 available_days = ?, 
                 bio = ? 
             WHERE id = ?",
            // specialization_id(i), consultation_fee(d), available_days(s), bio(s), id(i)
            'idssi',
            [$specializationId, $fee, $days, $bio, $id]
        );
    }

    public function updateWithPhoto(int $id, int $specializationId, float $fee, string $days, ?string $bio, ?string $photoPath): bool {
        return (bool)$this->execute(
            "UPDATE doctors 
             SET specialization_id = ?, 
                 consultation_fee = ?, 
                 available_days = ?, 
                 bio = ?,
                 photo = ?
             WHERE id = ?",
            // specialization_id(i), consultation_fee(d), available_days(s), bio(s), photo(s), id(i)
            'idsssi',
            [$specializationId, $fee, $days, $bio, $photoPath, $id]
        );
    }
}

class_alias(DoctorModel::class, 'Doctor');