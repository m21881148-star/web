<?php
declare(strict_types=1);

require_once __DIR__ . '/BaseModel.php';

/**
 * PrescriptionModel - يدير الوصفات الطبية والملفات المرفقة
 */
final class PrescriptionModel extends BaseModel {

    /**
     * Create new prescription (called after completing appointment)
     */
    public function create(
        int $appointmentId, 
        string $diagnosis, 
        string $medications, 
        ?string $notes = null, 
        ?string $filePath = null
    ): int {
        return $this->insert(
            "INSERT INTO prescriptions 
             (appointment_id, diagnosis, medications, notes, file_path) 
             VALUES (?,?,?,?,?)",
            'issss',
            [$appointmentId, $diagnosis, $medications, $notes, $filePath]
        );
    }

    /**
     * Get all prescriptions for a patient (with doctor and appointment info)
     */
    public function getForPatient(int $patientId): array {
        return $this->fetchAll(
            "SELECT 
                p.*, 
                a.appt_date, 
                a.appt_time,
                a.status as appointment_status,
                d.id as doctor_id,
                u.name as doctor_name,
                du.name as patient_name
             FROM prescriptions p
             JOIN appointments a ON p.appointment_id = a.id
             JOIN doctors d ON a.doctor_id = d.id
             JOIN users u ON d.user_id = u.id
             JOIN users du ON a.patient_id = du.id
             WHERE a.patient_id = ? 
             ORDER BY p.created_at DESC",
            'i',
            [$patientId]
        );
    }

    /**
     * Find prescription by ID with full details
     */
    public function findById(int $id): ?array {
        return $this->fetchOne(
            "SELECT 
                p.*,
                a.patient_id,
                a.doctor_id,
                a.appt_date,
                a.appt_time,
                a.status as appointment_status,
                d.id as doctor_record_id,
                u.name as doctor_name,
                pu.name as patient_name
             FROM prescriptions p
             JOIN appointments a ON p.appointment_id = a.id
             JOIN doctors d ON a.doctor_id = d.id
             JOIN users u ON d.user_id = u.id
             JOIN users pu ON a.patient_id = pu.id
             WHERE p.id = ?",
            'i',
            [$id]
        );
    }

    /**
     * Find prescription by appointment ID
     */
    public function findByAppointmentId(int $apptId): ?array {
        return $this->fetchOne(
            "SELECT * FROM prescriptions WHERE appointment_id = ?",
            'i',
            [$apptId]
        );
    }

    /**
     * Backward compatibility
     */
    public function findByAppointmentIdLegacy(int $apptId): ?array {
        return $this->findByAppointmentId($apptId);
    }

    /**
     * Update prescription (if needed in future)
     */
    public function update(
        int $id, 
        string $diagnosis, 
        string $medications, 
        ?string $notes = null, 
        ?string $filePath = null
    ): bool {
        return (bool)$this->execute(
            "UPDATE prescriptions 
             SET diagnosis = ?, medications = ?, notes = ?, file_path = ? 
             WHERE id = ?",
            'ssssi',
            [$diagnosis, $medications, $notes, $filePath, $id]
        );
    }
}

class_alias(PrescriptionModel::class, 'Prescription');