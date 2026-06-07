<?php

declare(strict_types=1);

require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/CSRF.php';
require_once __DIR__ . '/../core/helpers.php';
require_once __DIR__ . '/../core/Paginator.php';
require_once __DIR__ . '/../models/DoctorModel.php';
require_once __DIR__ . '/../models/AppointmentModel.php';
require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../models/PrescriptionModel.php';

final class PatientController
{
    public function index(): void
    {
        $this->book();
    }

    public function book(): void
    {
        Auth::requireRole('patient');
        $doctorModel = new DoctorModel();
        $doctors = $doctorModel->getAllWithUser();

        $pageTitle = "Book Appointment";

        include __DIR__ . '/../views/patient/book.php';
    }

    public function createAppointment(): void
    {
        Auth::requireRole('patient');
        CSRF::check();

        $doctorId = isset($_POST['doctor_id']) ? (int)$_POST['doctor_id'] : 0;
        $appointmentDate = trim((string)($_POST['appt_date'] ?? ''));
        $appointmentTime = trim((string)($_POST['appt_time'] ?? ''));
        $note = trim((string)($_POST['reason'] ?? ''));

        if ($doctorId <= 0 || $appointmentDate === '' || $appointmentTime === '') {
            set_flash('danger', 'Doctor, date and time are required to book an appointment.');
            header('Location: ' . BASE_URL . 'index.php?page=patient&action=book');
            exit;
        }

        $appointmentModel = new AppointmentModel();
        $created = $appointmentModel->create((int)Auth::currentUser()['id'], $doctorId, $appointmentDate, $appointmentTime, $note);

        if ($created) {
            set_flash('success', 'Appointment booked successfully.');
        } else {
            set_flash('danger', 'Unable to book appointment. The selected time may already be taken.');
        }

        header('Location: ' . BASE_URL . 'index.php?page=patient&action=book');
        exit;
    }

    // Spec: patient can cancel only pending appointments.
    public function cancelAppointment(): void
    {
        Auth::requireRole('patient');
        CSRF::check();

        $appointmentId = (int)($_POST['id'] ?? 0);
        if ($appointmentId <= 0) {
            set_flash('danger', 'Invalid appointment id.');
            header('Location: ' . BASE_URL . 'index.php?page=dashboard&action=index');
            exit;
        }

        $appointmentModel = new AppointmentModel();
        $appointment = $appointmentModel->getById($appointmentId);
        $currentUserId = (int)Auth::currentUser()['id'];

        if (!$appointment || (int)$appointment['patient_id'] !== $currentUserId) {
            http_response_code(403);
            die('Forbidden');
        }

        if ($appointment['status'] !== 'pending') {
            set_flash('danger', 'Only pending appointments can be cancelled.');
            header('Location: ' . BASE_URL . 'index.php?page=patient&action=myAppointments');
            exit;
        }

        if ($appointmentModel->updateStatus($appointmentId, 'cancelled')) {
            set_flash('success', 'Appointment cancelled successfully.');
        } else {
            set_flash('danger', 'Failed to cancel appointment.');
        }
        header('Location: ' . BASE_URL . 'index.php?page=patient&action=myAppointments');
        exit;
    }

    public function myAppointments(): void
    {
        Auth::requireRole('patient');
        $patientId = (int)Auth::currentUser()['id'];
        $page = max(1, (int)($_GET['page_num'] ?? 1));
        $status = in_array($_GET['status'] ?? '', ['pending', 'confirmed', 'completed', 'cancelled'], true) ? $_GET['status'] : '';
        $dateFrom = trim((string)($_GET['date_from'] ?? ''));
        $dateTo = trim((string)($_GET['date_to'] ?? ''));

        $filters = ['status' => $status, 'date_from' => $dateFrom, 'date_to' => $dateTo];
        $pageTitle = "My Appointments";

        $appointmentModel = new AppointmentModel();
        $total = $appointmentModel->countFiltered('patient', $patientId, $filters);
        $paginator = new Paginator($total, ITEMS_PER_PAGE, $page);
        $appointments = $appointmentModel->getForPatient($patientId, $paginator->getLimit(), $paginator->getOffset(), $filters);

        include __DIR__ . '/../views/patient/my_appointments.php';
    }

    public function myPrescriptions(): void
    {
        Auth::requireRole('patient');
        $patientId = (int)Auth::currentUser()['id'];
        $prescriptionModel = new PrescriptionModel();
        $prescriptions = $prescriptionModel->getForPatient($patientId);
        $pageTitle = "My Prescriptions";
        include __DIR__ . '/../views/patient/my_prescriptions.php';
    }

    public function profile(): void
    {
        Auth::requireRole('patient');
        $userModel = new UserModel();
        $user = $userModel->findById((int)Auth::currentUser()['id']);
        $pageTitle = "My Profile";
        include __DIR__ . '/../views/patient/profile.php';
    }

    public function updateProfile(): void
    {
        Auth::requireRole('patient');
        CSRF::check();

        $id = (int)($_POST['id'] ?? 0);
        $name = trim((string)($_POST['name'] ?? ''));
        $phone = trim((string)($_POST['phone'] ?? ''));
        $currentUserId = (int)Auth::currentUser()['id'];

        if ($id !== $currentUserId || $name === '') {
            set_flash('danger', 'Invalid data provided.');
            header('Location: ' . BASE_URL . 'index.php?page=patient&action=profile');
            exit;
        }

        $userModel = new UserModel();
        $user = $userModel->findById($id);
        if ($user && $userModel->update($id, $name, $user['email'], 'patient', $phone)) {
            set_flash('success', 'Profile updated successfully.');
        } else {
            set_flash('danger', 'Failed to update profile.');
        }
        header('Location: ' . BASE_URL . 'index.php?page=patient&action=profile');
        exit;
    }

    public function updatePassword(): void
    {
        Auth::requireRole('patient');
        CSRF::check();

        $currentPassword = (string)($_POST['current_password'] ?? '');
        $newPassword = (string)($_POST['new_password'] ?? '');
        $confirmPassword = (string)($_POST['confirm_password'] ?? '');
        $userId = (int)Auth::currentUser()['id'];

        $userModel = new UserModel();
        $user = $userModel->findById($userId);

        if (!$user || !password_verify($currentPassword, (string)$user['password'])) {
            set_flash('danger', 'Current password is incorrect.');
        } elseif ($newPassword !== $confirmPassword) {
            set_flash('danger', 'New passwords do not match.');
        } elseif (strlen($newPassword) < 6) {
            set_flash('danger', 'Password must be at least 6 characters.');
        } else {
            if ($userModel->updatePassword($userId, password_hash($newPassword, PASSWORD_DEFAULT))) {
                set_flash('success', 'Password updated successfully.');
            } else {
                set_flash('danger', 'Failed to update password.');
            }
        }
        header('Location: ' . BASE_URL . 'index.php?page=patient&action=profile');
        exit;
    }
}
