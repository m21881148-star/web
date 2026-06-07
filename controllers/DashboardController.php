<?php
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../models/AppointmentModel.php';
require_once __DIR__ . '/../models/PrescriptionModel.php';

class DashboardController {
    public function index(): void {
        Auth::requireRole('admin', 'doctor', 'patient');

        $role = Auth::role();
        $userId = Auth::currentUser()['id'];
        $appointmentModel = new AppointmentModel();

        if ($role === 'admin') {
            $this->adminDashboard();
        } elseif ($role === 'doctor') {
            $this->doctorDashboard($userId);
        } else {
            $this->patientDashboard($userId);
        }
    }

    private function adminDashboard(): void {
        $db = Database::getInstance();
        $userModel = new UserModel();
        $appointmentModel = new AppointmentModel();

        $stats = [
            'today_appointments'   => (int)$db->fetchValue('SELECT COUNT(*) FROM appointments WHERE appt_date = CURDATE()'),
            'total_users'          => $userModel->countAll(),
            'total_patients'       => $userModel->countPatients(),
            'total_doctors'        => $userModel->countDoctors(),
            'total_appointments'   => $appointmentModel->countFiltered('all', 0, []),
            'pending_appointments' => $appointmentModel->countFiltered('all', 0, ['status' => 'pending']),
        ];

        require __DIR__ . '/../views/dashboard/admin.php';
    }

    private function doctorDashboard(int $userId): void {
        $db = Database::getInstance();
        $doctorRecord = $db->fetchOne('SELECT id FROM doctors WHERE user_id = ?', 'i', [$userId]);
        $doctorId = $doctorRecord ? (int)$doctorRecord['id'] : 0;

        $appointmentModel = new AppointmentModel();

        $todayAppts = $doctorId ? $appointmentModel->getForDoctor($doctorId, '', date('Y-m-d'), date('Y-m-d'), 50, 0) : [];

        require __DIR__ . '/../views/dashboard/doctor.php';
    }

    private function patientDashboard(int $userId): void {
        $appointmentModel = new AppointmentModel();
        $prescriptionModel = new PrescriptionModel();

        $activeAppointments = array_merge(
            $appointmentModel->getForPatient($userId, 100, 0, ['status' => 'pending']),
            $appointmentModel->getForPatient($userId, 100, 0, ['status' => 'confirmed'])
        );

        $completedAppointments = $appointmentModel->getForPatient($userId, 100, 0, ['status' => 'completed']);
        $prescriptions = $prescriptionModel->getForPatient($userId);

        $nextAppointment = $appointmentModel->getForPatient($userId, 1, 0, ['status' => 'confirmed'])[0] ?? null;

        require __DIR__ . '/../views/dashboard/patient.php';
    }
}