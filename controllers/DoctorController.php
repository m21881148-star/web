<?php


require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/CSRF.php';
require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../core/helpers.php';
require_once __DIR__ . '/../core/Paginator.php';

class DoctorController {

    /**
     * Get current doctor's record
     */
    private function getDoctorRecord(): array {
        $userId = Auth::currentUser()['id'];
        $db = Database::getInstance();
        $doctor = $db->fetchOne('SELECT * FROM doctors WHERE user_id = ?', 'i', [$userId]);

        if (!$doctor) {
            http_response_code(404);
            die('Doctor profile not found');
        }

        return $doctor;
    }

    public function dashboard(): void {
        Auth::requireRole('doctor');

        $doctor = $this->getDoctorRecord();
        $doctorId = (int)$doctor['id'];

        $appointmentModel = new AppointmentModel();

        $stats = [
            'total_appointments_month'    => $appointmentModel->countFiltered('doctor', $doctorId, ['date_from' => date('Y-m-01'), 'date_to' => date('Y-m-t')]),
            'pending_appointments_month'  => $appointmentModel->countFiltered('doctor', $doctorId, ['status' => 'pending', 'date_from' => date('Y-m-01'), 'date_to' => date('Y-m-t')]),
            'completed_appointments_month'=> $appointmentModel->countFiltered('doctor', $doctorId, ['status' => 'completed', 'date_from' => date('Y-m-01'), 'date_to' => date('Y-m-t')]),
        ];

        $todayAppts = $appointmentModel->getForDoctor($doctorId, '', date('Y-m-d'), date('Y-m-d'), 50, 0);

        // Upcoming appointments
        $upcomingAppts = $appointmentModel->getForDoctor($doctorId, '', date('Y-m-d'), '', 5, 0);

        require __DIR__ . '/../views/dashboard/doctor.php';
    }

    public function profile(): void {
        Auth::requireRole('doctor');
        $doctorModel = new DoctorModel();
        $doctor = $doctorModel->findByUserId((int)Auth::currentUser()['id']);
        $specializationModel = new SpecializationModel();
        $specializations = $specializationModel->getAll();
        $user = Auth::currentUser();

        include __DIR__ . '/../views/doctor/profile.php';
    }

    public function updateProfile(): void {
        Auth::requireRole('doctor');
        CSRF::check();

        $id = (int)($_POST['id'] ?? 0);
        $name = trim((string)($_POST['name'] ?? ''));
        $phone = trim((string)($_POST['phone'] ?? ''));
        $specializationId = (int)($_POST['specialization_id'] ?? 0);
        $bio = trim((string)($_POST['bio'] ?? ''));

        $currentUser = Auth::currentUser();
        $doctorModel = new DoctorModel();
        $doctor = $doctorModel->findById($id);

        if (!$doctor || (int)$doctor['user_id'] !== (int)$currentUser['id']) {
            set_flash('danger', 'Unauthorized profile update.');
            header('Location: ' . BASE_URL . 'index.php?page=doctor&action=profile');
            exit;
        }

        $userModel = new UserModel();
        $userUpdated = $userModel->update((int)$currentUser['id'], $name, $currentUser['email'], 'doctor', $phone);

        $doctorUpdated = $doctorModel->update(
            $id, 
            $specializationId, 
            (float)($doctor['consultation_fee'] ?? 0), 
            (string)($doctor['available_days'] ?? ''), 
            $bio
        );

        if ($userUpdated || $doctorUpdated) {
            set_flash('success', 'Profile updated successfully.');
        } else {
            set_flash('info', 'No changes were made.');
        }

        header('Location: ' . BASE_URL . 'index.php?page=doctor&action=profile');
        exit;
    }

    public function appointments(): void {
        Auth::requireRole('doctor');

        $doctor = $this->getDoctorRecord();
        $doctorId = (int)$doctor['id'];

        $status   = in_array($_GET['status'] ?? '', ['pending', 'confirmed', 'completed', 'cancelled'], true) ? $_GET['status'] : '';
        $dateFrom = trim((string)($_GET['date_from'] ?? ''));
        $dateTo   = trim((string)($_GET['date_to'] ?? ''));
        $page     = max(1, (int)($_GET['page_num'] ?? 1));

        $appointmentModel = new AppointmentModel();

        $filters = [
            'status'    => $status,
            'date_from' => $dateFrom,
            'date_to'   => $dateTo,
        ];

        $total = $appointmentModel->countFiltered('doctor', $doctorId, $filters);
        $paginator = new Paginator($total, ITEMS_PER_PAGE, $page);

        $appointments = $appointmentModel->getForDoctor(
            $doctorId, 
            $status, 
            $dateFrom, 
            $dateTo, 
            $paginator->getLimit(), 
            $paginator->getOffset()
        );

        include __DIR__ . '/../views/doctor/appointments.php';
    }

    public function updateStatus(): void {
        Auth::requireRole('doctor');
        CSRF::check();

        $appointmentId = (int)($_POST['id'] ?? 0);
        $status        = trim((string)($_POST['status'] ?? ''));
        $doctorNotes   = trim((string)($_POST['doctor_notes'] ?? ''));

        $doctor = $this->getDoctorRecord();
        $doctorId = (int)$doctor['id'];

        $appointmentModel = new AppointmentModel();
        $appointment = $appointmentModel->getById($appointmentId);

        if (!$appointment || (int)$appointment['doctor_id'] !== $doctorId) {
            http_response_code(403);
            die('Unauthorized appointment action');
        }

        if (!in_array($status, ['pending', 'confirmed', 'completed', 'cancelled'])) {
            set_flash('danger', 'Invalid status provided.');
            header('Location: ' . BASE_URL . 'index.php?page=doctor&action=appointments');
            exit;
        }

        if ($appointmentModel->updateStatus($appointmentId, $status, $doctorNotes)) {
            set_flash('success', 'Appointment status updated successfully.');
        } else {
            set_flash('danger', 'Failed to update appointment status.');
        }

        header('Location: ' . BASE_URL . 'index.php?page=doctor&action=appointments');
        exit;
    }

    public function prescribe(): void {
        Auth::requireRole('doctor');
        $appointmentId = (int)($_GET['appointment_id'] ?? 0);

        $doctor = $this->getDoctorRecord();
        $doctorId = (int)$doctor['id'];

        $appointmentModel = new AppointmentModel();
        $appointment = $appointmentModel->getById($appointmentId);

        if (!$appointment || (int)$appointment['doctor_id'] !== $doctorId) {
            http_response_code(403);
            die('Unauthorized appointment access');
        }

        // Check if prescription already exists
        $prescriptionModel = new PrescriptionModel();
        if ($prescriptionModel->findByAppointmentId($appointmentId)) {
            set_flash('info', 'Prescription already exists for this appointment.');
            header('Location: ' . BASE_URL . 'index.php?page=doctor&action=appointments');
            exit;
        }

        include __DIR__ . '/../views/doctor/prescribe.php';
    }

    public function savePrescription(): void {
        Auth::requireRole('doctor');
        CSRF::check();

        $appointmentId = (int)($_POST['appointment_id'] ?? 0);
        $diagnosis     = trim((string)($_POST['diagnosis'] ?? ''));
        $medications   = trim((string)($_POST['medications'] ?? ''));
        $notes         = trim((string)($_POST['notes'] ?? ''));

        if (empty($diagnosis) || empty($medications)) {
            set_flash('danger', 'Diagnosis and Medications are required.');
            header('Location: ' . BASE_URL . 'index.php?page=doctor&action=prescribe&appointment_id=' . $appointmentId);
            exit;
        }

        $doctor = $this->getDoctorRecord();
        $doctorId = (int)$doctor['id'];

        $appointmentModel = new AppointmentModel();
        $appointment = $appointmentModel->getById($appointmentId);

        if (!$appointment || (int)$appointment['doctor_id'] !== $doctorId) {
            http_response_code(403);
            die('Unauthorized appointment access');
        }

        $pdfPath = null;
        if (!empty($_FILES['pdf_file']['tmp_name'])) {
            // File upload validation logic (already good, kept as is with minor improvements)
            $uploaded = $_FILES['pdf_file'];
            $maxBytes = MAX_PRESCRIPTION_SIZE;

            if ($uploaded['size'] > $maxBytes) {
                set_flash('danger', 'Prescription PDF must be at most 3MB.');
                header('Location: ' . BASE_URL . 'index.php?page=doctor&action=prescribe&appointment_id=' . $appointmentId);
                exit;
            }

            if ($uploaded['error'] !== UPLOAD_ERR_OK) {
                set_flash('danger', 'File upload failed.');
                header('Location: ' . BASE_URL . 'index.php?page=doctor&action=prescribe&appointment_id=' . $appointmentId);
                exit;
            }

            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $uploaded['tmp_name']);
            finfo_close($finfo);

            if ($mime !== 'application/pdf') {
                set_flash('danger', 'Only PDF files are allowed.');
                header('Location: ' . BASE_URL . 'index.php?page=doctor&action=prescribe&appointment_id=' . $appointmentId);
                exit;
            }

            $destinationDir = __DIR__ . '/../public/uploads/prescriptions';
            if (!is_dir($destinationDir)) {
                mkdir($destinationDir, 0755, true);
            }

            $filename = sprintf('prescription_%d_%s.pdf', $appointmentId, bin2hex(random_bytes(8)));
            $destination = $destinationDir . '/' . $filename;

            if (move_uploaded_file($uploaded['tmp_name'], $destination)) {
                $pdfPath = 'uploads/prescriptions/' . $filename;
            } else {
                set_flash('danger', 'Could not save PDF file.');
                header('Location: ' . BASE_URL . 'index.php?page=doctor&action=prescribe&appointment_id=' . $appointmentId);
                exit;
            }
        }

        $prescriptionModel = new PrescriptionModel();
        if ($prescriptionModel->create($appointmentId, $diagnosis, $medications, $notes, $pdfPath)) {
            set_flash('success', 'Prescription created successfully.');
        } else {
            set_flash('danger', 'Failed to create prescription.');
        }

        header('Location: ' . BASE_URL . 'index.php?page=doctor&action=appointments');
        exit;
    }
}