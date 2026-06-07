<?php
declare(strict_types=1);

require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/BaseModel.php';

/**
 * AppointmentModel - يدير جميع العمليات المتعلقة بالمواعيد
 */
final class AppointmentModel extends BaseModel {

    /**
     * Book new appointment with conflict check
     */
    public function create(int $patientId, int $doctorId, string $date, string $time, string $reason = ''): bool {
        // Double-booking prevention
        if ($this->hasConflict($doctorId, $date, $time)) {
            return false;
        }

        return (bool)$this->insert(
            "INSERT INTO appointments 
             (patient_id, doctor_id, appt_date, appt_time, reason, status) 
             VALUES (?,?,?,?,?,'pending')",
            'iisss',
            [$patientId, $doctorId, $date, $time, $reason]
        );
    }

    public function hasConflict(int $doctorId, string $date, string $time): bool {
        $existing = $this->fetchOne(
            "SELECT id FROM appointments 
             WHERE doctor_id = ? AND appt_date = ? AND appt_time = ? 
             AND status != 'cancelled'",
            'iss',
            [$doctorId, $date, $time]
        );
        return (bool)$existing;
    }

    /**
     * Get single appointment with patient and doctor info
     */
    public function getById(int $id): ?array {
        return $this->db->fetchOne(
            "SELECT 
                a.*, 
                u.name AS patient_name,
                du.name AS doctor_name,
                d.id AS doctor_record_id,
                d.specialization_id
             FROM appointments a
             JOIN users u ON a.patient_id = u.id
             JOIN doctors d ON a.doctor_id = d.id
             JOIN users du ON d.user_id = du.id
             WHERE a.id = ?",
            'i',
            [$id]
        );
    }

    /**
     * Get appointments for a specific doctor with filters
     */
    public function getForDoctor(int $doctorId, string $status = '', string $dateFrom = '', string $dateTo = '', int $limit = 10, int $offset = 0): array {
        $where = " WHERE a.doctor_id = ?";
        $params = [$doctorId];
        $types = 'i';

        $this->applyFiltersToWhereClause($where, $params, $types, [
            'status' => $status,
            'date_from' => $dateFrom,
            'date_to' => $dateTo
        ]);

        $sql = "SELECT a.*, u.name as patient_name 
                FROM appointments a
                JOIN users u ON a.patient_id = u.id 
                $where 
                ORDER BY a.appt_date DESC, a.appt_time DESC 
                LIMIT ? OFFSET ?";

        $params[] = $limit;
        $params[] = $offset;
        $types .= 'ii';

        return $this->db->fetchAll($sql, $types, $params);
    }

    /**
     * Get appointments for a specific patient with filters
     */
    public function getForPatient(int $patientId, int $limit = 10, int $offset = 0, array $filters = []): array {
        $where = " WHERE a.patient_id = ?";
        $params = [$patientId];
        $types = 'i';

        $this->applyFiltersToWhereClause($where, $params, $types, $filters);

        $sql = "SELECT a.*, du.name as doctor_name
                FROM appointments a
                JOIN doctors d ON a.doctor_id = d.id
                JOIN users du ON d.user_id = du.id 
                $where 
                ORDER BY a.appt_date DESC, a.appt_time DESC 
                LIMIT ? OFFSET ?";

        $params[] = $limit;
        $params[] = $offset;
        $types .= 'ii';

        return $this->db->fetchAll($sql, $types, $params);
    }

    /**
     * Get all appointments (Admin) with filters
     */
    public function getAllFiltered(array $filters = [], int $limit = 1000, int $offset = 0): array {
        $where = " WHERE 1=1";
        $params = [];
        $types = '';

        $this->applyFiltersToWhereClause($where, $params, $types, $filters);

        $sql = "SELECT a.*, u.name as patient_name, du.name as doctor_name
                FROM appointments a
                JOIN users u ON a.patient_id = u.id
                JOIN doctors d ON a.doctor_id = d.id
                JOIN users du ON d.user_id = du.id
                $where 
                ORDER BY a.appt_date DESC, a.appt_time DESC 
                LIMIT ? OFFSET ?";

        $params[] = $limit;
        $params[] = $offset;
        $types .= 'ii';

        return $this->db->fetchAll($sql, $types, $params);
    }

    public function countFiltered(string $scope, int $scopeId, array $filters = []): int {
        $where = " WHERE 1=1";
        $params = [];
        $types = '';

        if ($scope === 'patient') {
            $where .= " AND a.patient_id = ?";
            $params[] = $scopeId;
            $types .= 'i';
        } elseif ($scope === 'doctor') {
            $where .= " AND a.doctor_id = ?";
            $params[] = $scopeId;
            $types .= 'i';
        }

        $this->applyFiltersToWhereClause($where, $params, $types, $filters);

        $row = $this->fetchOne("SELECT COUNT(*) as cnt FROM appointments a" . $where, $types, $params);
        return (int)($row['cnt'] ?? 0);
    }

    public function updateStatus(int $id, string $status, ?string $doctorNotes = null): bool {
        if (!in_array($status, ['pending', 'confirmed', 'completed', 'cancelled'])) {
            return false;
        }

        $sql = "UPDATE appointments SET status = ?";
        $types = "s";
        $params = [$status];

        if ($doctorNotes !== null) {
            $sql .= ", doctor_notes = ?";
            $types .= "s";
            $params[] = $doctorNotes;
        }

        $sql .= " WHERE id = ?";
        $types .= "i";
        $params[] = $id;

        return (bool)$this->execute($sql, $types, $params);
    }

    private function applyFiltersToWhereClause(string &$where, array &$params, string &$types, array $filters): void {
        if (!empty($filters['status'])) {
            $where .= " AND a.status = ?";
            $params[] = $filters['status'];
            $types .= 's';
        }
        if (!empty($filters['date_from'])) {
            $where .= " AND a.appt_date >= ?";
            $params[] = $filters['date_from'];
            $types .= 's';
        }
        if (!empty($filters['date_to'])) {
            $where .= " AND a.appt_date <= ?";
            $params[] = $filters['date_to'];
            $types .= 's';
        }
    }
}

class_alias(AppointmentModel::class, 'Appointment');