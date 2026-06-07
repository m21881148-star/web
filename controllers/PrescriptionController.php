<?php

declare(strict_types=1);

require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/helpers.php';
require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../models/PrescriptionModel.php';

final class PrescriptionController
{
    public function download(): void
    {
        Auth::requireLogin();

        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) {
            http_response_code(404);
            die('Prescription not found');
        }

        $prescriptionModel = new PrescriptionModel();
        $prescription = $prescriptionModel->findById($id);
        if (!$prescription || empty($prescription['file_path'])) {
            set_flash('danger', 'Prescription not found or file unavailable.');
            header('Location: ' . BASE_URL . 'index.php?page=dashboard&action=index');
            exit;
        }

        $currentUser = Auth::currentUser();
        $role = Auth::role();

        if ($role === 'patient' && $currentUser['id'] !== (int)($prescription['patient_id'] ?? 0)) {
            http_response_code(403);
            die('Forbidden');
        }

        if ($role === 'doctor') {
            $db = Database::getInstance();
            $doctor = $db->fetchOne('SELECT id FROM doctors WHERE user_id = ?', 'i', [$currentUser['id']]);
            $doctorId = $doctor ? (int)$doctor['id'] : 0;
            if ($doctorId !== (int)($prescription['doctor_record_id'] ?? 0)) {
                http_response_code(403);
                die('Forbidden');
            }
        }


        $filePath = __DIR__ . '/../' . ltrim((string)($prescription['file_path'] ?? ''), '/\\');


        if (!is_file($filePath)) {
            set_flash('danger', 'Prescription file is missing.');
            header('Location: ' . BASE_URL . 'index.php?page=dashboard&action=index');
            exit;
        }

        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="prescription_' . $id . '.pdf"');
        header('Content-Length: ' . filesize($filePath));
        readfile($filePath);
        exit;
    }
}
