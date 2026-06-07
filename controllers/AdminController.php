<?php

declare(strict_types=1);

require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/CSRF.php';
require_once __DIR__ . '/../core/helpers.php';
require_once __DIR__ . '/../core/Paginator.php';
require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../models/DoctorModel.php';
require_once __DIR__ . '/../models/AppointmentModel.php';
require_once __DIR__ . '/../models/SpecializationModel.php';

class AdminController {

    public function users() {
        Auth::requireRole('admin');
        $page = max(1, (int)($_GET['page_num'] ?? 1));
        
        $userModel = new UserModel();
        $totalUsers = $userModel->countAll();
        $paginator = new Paginator($totalUsers, ITEMS_PER_PAGE, $page);
        $users = $userModel->getAllPaginated($page, ITEMS_PER_PAGE);
        $currentUserId = Auth::currentUser()['id'] ?? 0;

        include __DIR__ . '/../views/admin/users.php';
    }

    public function createUser() {
        Auth::requireRole('admin');
        CSRF::check();

        $name     = trim((string)($_POST['name'] ?? ''));
        $password = (string)($_POST['password'] ?? '');
        $email    = trim((string)($_POST['email'] ?? ''));
        $role     = trim((string)($_POST['role'] ?? 'patient'));
        $phone    = trim((string)($_POST['phone'] ?? ''));

        if ($name === '' || $password === '' || $email === '') {
            set_flash('danger', 'Name, password and email are required.');
            header('Location: ' . BASE_URL . 'index.php?page=admin&action=users');
            exit;
        }

        $userModel = new UserModel();
        if ($userModel->create($name, $password, $email, $role, $phone)) {
            set_flash('success', 'User created successfully.');
        } else {
            set_flash('danger', 'Failed to create user. Email might already be in use.');
        }

        header('Location: ' . BASE_URL . 'index.php?page=admin&action=users');
        exit;
    }

    public function editUser(): void {
        Auth::requireRole('admin');
        $id = (int)($_GET['id'] ?? 0);

        if ($id <= 0) {
            set_flash('danger', 'Invalid user ID.');
            header('Location: ' . BASE_URL . 'index.php?page=admin&action=users');
            exit;
        }

        $userModel = new UserModel();
        $user = $userModel->findById($id);

        if (!$user) {
            set_flash('danger', 'User not found.');
            header('Location: ' . BASE_URL . 'index.php?page=admin&action=users');
            exit;
        }

        include __DIR__ . '/../views/admin/edit_user.php';
    }

    public function updateUser(): void {
        Auth::requireRole('admin');
        CSRF::check();

        $id    = (int)($_POST['id'] ?? 0);
        $name  = trim((string)($_POST['name'] ?? ''));
        $email = trim((string)($_POST['email'] ?? ''));
        $role  = trim((string)($_POST['role'] ?? 'patient'));
        $phone = trim((string)($_POST['phone'] ?? ''));

        if ($id <= 0 || $name === '' || $email === '') {
            set_flash('danger', 'Invalid data provided.');
            header('Location: ' . BASE_URL . 'index.php?page=admin&action=users');
            exit;
        }

        $userModel = new UserModel();
        if ($userModel->update($id, $name, $email, $role, $phone)) {
            set_flash('success', 'User updated successfully.');
        } else {
            set_flash('danger', 'Failed to update user.');
        }

        header('Location: ' . BASE_URL . 'index.php?page=admin&action=users');
        exit;
    }

    public function toggleUserActive(): void {
        Auth::requireRole('admin');
        CSRF::check();

        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) {
            set_flash('danger', 'Invalid user ID.');
            header('Location: ' . BASE_URL . 'index.php?page=admin&action=users');
            exit;
        }

        if ($id === Auth::currentUser()['id']) {
            set_flash('danger', 'You cannot deactivate your own account.');
            header('Location: ' . BASE_URL . 'index.php?page=admin&action=users');
            exit;
        }

        $userModel = new UserModel();
        if ($userModel->toggleActive($id)) {
            set_flash('success', 'User status updated.');
        } else {
            set_flash('danger', 'Failed to update user status.');
        }

        header('Location: ' . BASE_URL . 'index.php?page=admin&action=users');
        exit;
    }

    public function deleteUser() {
        Auth::requireRole('admin');
        CSRF::check();

        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) {
            header('Location: ' . BASE_URL . 'index.php?page=admin&action=users');
            exit;
        }

        if ($id === Auth::currentUser()['id']) {
            set_flash('danger', 'You cannot delete your own account.');
            header('Location: ' . BASE_URL . 'index.php?page=admin&action=users');
            exit;
        }

        $userModel = new UserModel();
        if ($userModel->delete($id)) {
            set_flash('success', 'User deleted successfully.');
        } else {
            set_flash('danger', 'Failed to delete user.');
        }

        header('Location: ' . BASE_URL . 'index.php?page=admin&action=users');
        exit;
    }

    // ====================== Specializations ======================
    public function specializations(): void {
        Auth::requireRole('admin');
        $specializationModel = new SpecializationModel();
        $specializations = $specializationModel->getAll();
        include __DIR__ . '/../views/admin/specializations.php';
    }

    public function createSpecialization(): void {
        Auth::requireRole('admin');
        CSRF::check();

        $name = trim((string)($_POST['name'] ?? ''));
        if ($name === '') {
            set_flash('danger', 'Specialization name cannot be empty.');
            header('Location: ' . BASE_URL . 'index.php?page=admin&action=specializations');
            exit;
        }

        $specializationModel = new SpecializationModel();
        if ($specializationModel->create($name)) {
            set_flash('success', 'Specialization created successfully.');
        } else {
            set_flash('danger', 'Failed to create specialization.');
        }

        header('Location: ' . BASE_URL . 'index.php?page=admin&action=specializations');
        exit;
    }

    public function deleteSpecialization(): void {
        Auth::requireRole('admin');
        CSRF::check();

        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) {
            set_flash('danger', 'Invalid specialization ID.');
            header('Location: ' . BASE_URL . 'index.php?page=admin&action=specializations');
            exit;
        }

        $specializationModel = new SpecializationModel();
        if (!$specializationModel->isSafeToDelete($id)) {
            set_flash('danger', 'Cannot delete specialization as it is assigned to doctors.');
        } elseif ($specializationModel->delete($id)) {
            set_flash('success', 'Specialization deleted successfully.');
        } else {
            set_flash('danger', 'Failed to delete specialization.');
        }

        header('Location: ' . BASE_URL . 'index.php?page=admin&action=specializations');
        exit;
    }

    // ====================== Doctors ======================
    public function doctors(): void {
        Auth::requireRole('admin');
        $page = max(1, (int)($_GET['page_num'] ?? 1));

        $doctorModel = new DoctorModel();
        $totalDoctors = $doctorModel->countAll();
        $paginator = new Paginator($totalDoctors, ITEMS_PER_PAGE, $page);
        $doctors = $doctorModel->getAllPaginated($page, ITEMS_PER_PAGE);

        include __DIR__ . '/../views/admin/doctors.php';
    }

    public function editDoctor(): void {
        Auth::requireRole('admin');
        $id = (int)($_GET['id'] ?? 0);

        if ($id <= 0) {
            set_flash('danger', 'Invalid doctor ID.');
            header('Location: ' . BASE_URL . 'index.php?page=admin&action=doctors');
            exit;
        }

        $doctorModel = new DoctorModel();
        $doctor = $doctorModel->findById($id);

        if (!$doctor) {
            set_flash('danger', 'Doctor not found.');
            header('Location: ' . BASE_URL . 'index.php?page=admin&action=doctors');
            exit;
        }

        $specializationModel = new SpecializationModel();
        $specializations = $specializationModel->getAll();

        include __DIR__ . '/../views/admin/edit_doctor.php';
    }

    public function updateDoctor(): void {
        Auth::requireRole('admin');
        CSRF::check();

        $id = (int)($_POST['id'] ?? 0);
        $specializationId = (int)($_POST['specialization_id'] ?? 0);
        $consultationFee = (float)($_POST['consultation_fee'] ?? 0.0);
        $availableDays = implode(',', $_POST['available_days'] ?? []);
        $bio = trim((string)($_POST['bio'] ?? ''));

        if ($id <= 0 || $specializationId <= 0 || empty($availableDays)) {
            set_flash('danger', 'Invalid data provided for doctor update.');
            header('Location: ' . BASE_URL . 'index.php?page=admin&action=doctors');
            exit;
        }

        // Handle photo upload if provided
        $photoPath = null;
        if (isset($_FILES['doctor_photo']) && $_FILES['doctor_photo']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['doctor_photo'];
            $maxSize = 1 * 1024 * 1024; // 1MB
            
            // Validate file size
            if ($file['size'] > $maxSize) {
                set_flash('danger', 'Photo file size exceeds 1MB limit.');
                header('Location: ' . BASE_URL . 'index.php?page=admin&action=editDoctor&id=' . $id);
                exit;
            }

            // Validate image with getimagesize
            $imageInfo = getimagesize($file['tmp_name']);
            if ($imageInfo === false) {
                set_flash('danger', 'Invalid image file.');
                header('Location: ' . BASE_URL . 'index.php?page=admin&action=editDoctor&id=' . $id);
                exit;
            }

            // Check MIME type using finfo
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mimeType = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);

            if (!in_array($mimeType, ['image/jpeg', 'image/png'], true)) {
                set_flash('danger', 'Only JPEG and PNG images are allowed.');
                header('Location: ' . BASE_URL . 'index.php?page=admin&action=editDoctor&id=' . $id);
                exit;
            }

            // Create upload directory if it doesn't exist
            $uploadDir = UPLOAD_DIR . 'doctor_photos/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            // Generate filename
            $extension = $mimeType === 'image/jpeg' ? 'jpg' : 'png';
            $filename = 'doctor_' . $id . '_' . time() . '.' . $extension;
            $filepath = $uploadDir . $filename;

            // Move file to destination
            if (move_uploaded_file($file['tmp_name'], $filepath)) {
                // Delete old photo if it exists
                $doctorModel = new DoctorModel();
                $oldDoctor = $doctorModel->findById($id);
                if ($oldDoctor && !empty($oldDoctor['photo'])) {
                    $oldPhotoPath = UPLOAD_DIR . 'doctor_photos/' . basename($oldDoctor['photo']);
                    if (file_exists($oldPhotoPath)) {
                        unlink($oldPhotoPath);
                    }
                }
                
                // Store relative path
                $photoPath = 'doctor_photos/' . $filename;
            } else {
                set_flash('danger', 'Failed to upload photo.');
                header('Location: ' . BASE_URL . 'index.php?page=admin&action=editDoctor&id=' . $id);
                exit;
            }
        }

        $doctorModel = new DoctorModel();
        if ($photoPath !== null) {
            // Update with photo
            $doctorModel->updateWithPhoto($id, $specializationId, $consultationFee, $availableDays, $bio, $photoPath);
        } else {
            // Update without photo
            $doctorModel->update($id, $specializationId, $consultationFee, $availableDays, $bio);
        }
        
        set_flash('success', 'Doctor profile updated successfully.');
        header('Location: ' . BASE_URL . 'index.php?page=admin&action=doctors');
        exit;
    }

    // ====================== Appointments ======================
    public function createAppointment(): void {
        Auth::requireRole('admin');
        CSRF::check();

        $patientId = (int)($_POST['patient_id'] ?? 0);
        $doctorId  = (int)($_POST['doctor_id'] ?? 0);
        $date      = trim((string)($_POST['appt_date'] ?? ''));
        $time      = trim((string)($_POST['appt_time'] ?? ''));
        $reason    = trim((string)($_POST['reason'] ?? ''));

        $appointmentModel = new AppointmentModel();
        $success = $appointmentModel->create($patientId, $doctorId, $date, $time, $reason);

        if ($success) {
            set_flash('success', 'Appointment created successfully.');
        } else {
            set_flash('danger', 'Appointment could not be created. Time slot may be taken.');
        }

        header('Location: ' . BASE_URL . 'index.php?page=admin&action=appointments');
        exit;
    }

    public function appointments(): void {
        Auth::requireRole('admin');
        $page = max(1, (int)($_GET['page_num'] ?? 1));

        $status   = in_array($_GET['status'] ?? '', ['pending','confirmed','completed','cancelled'], true) ? $_GET['status'] : '';
        $dateFrom = trim((string)($_GET['date_from'] ?? ''));
        $dateTo   = trim((string)($_GET['date_to'] ?? ''));

        $filters = [
            'status'    => $status,
            'date_from' => $dateFrom,
            'date_to'   => $dateTo,
        ];

        $appointmentModel = new AppointmentModel();
        $totalAppointments = $appointmentModel->countFiltered('all', 0, $filters);
        $paginator = new Paginator($totalAppointments, ITEMS_PER_PAGE, $page);

        $appointments = $appointmentModel->getAllFiltered($filters, ITEMS_PER_PAGE, $paginator->getOffset());

        // CSV Export
        if (isset($_GET['export']) && $_GET['export'] === 'csv') {
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="appointments_report.csv"');
            $output = fopen('php://output', 'w');
            fputcsv($output, ['ID', 'Patient', 'Doctor', 'Date', 'Time', 'Status', 'Reason']);

            foreach ($appointments as $row) {
                fputcsv($output, [
                    $row['id'],
                    $row['patient_name'] ?? '',
                    $row['doctor_name'] ?? '',
                    $row['appt_date'] ?? '',
                    $row['appt_time'] ?? '',
                    $row['status'] ?? '',
                    $row['reason'] ?? ''
                ]);
            }
            fclose($output);
            exit;
        }

        $userModel = new UserModel();
        $patients = $userModel->getAllPatients();

        $doctorModel = new DoctorModel();
        $doctors = $doctorModel->getAllWithUser();

        include __DIR__ . '/../views/admin/appointments.php';
    }

    public function reports(): void {
        Auth::requireRole('admin');

        $userModel = new UserModel();
        $appointmentModel = new AppointmentModel();

        $stats = [
            'total_users'        => $userModel->countAll(),
            'total_patients'     => $userModel->countPatients(),
            'total_doctors'      => $userModel->countDoctors(),
            'total_appointments' => $appointmentModel->countFiltered('all', 0, []),
            'today_appointments' => $appointmentModel->countFiltered('all', 0, ['date_from' => date('Y-m-d'), 'date_to' => date('Y-m-d')]),
            'pending_appointments' => $appointmentModel->countFiltered('all', 0, ['status' => 'pending']),
        ];

        include __DIR__ . '/../views/admin/reports.php';
    }
}