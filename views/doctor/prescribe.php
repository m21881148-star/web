<?php
if (!defined('BASE_URL')) {
    http_response_code(403);
    exit('Access denied');
}

$pageTitle = 'Create Prescription';
$appointment = $appointment ?? ['id' => 0, 'patient_name' => 'Unknown', 'doctor_name' => 'Unknown'];

require_once __DIR__ . '/../partials/header.php';
require_once __DIR__ . '/../partials/navbar.php';
require_once __DIR__ . '/../partials/sidebar.php';
?>
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Create Prescription</h1>
                </div>
            </div>
        </div>
    </div>
    <section class="content">
        <div class="container-fluid">
            <?php require_once __DIR__ . '/../partials/alerts.php'; ?>
            <div class="card card-info">
                <div class="card-header">
                    <h3 class="card-title">Prescription for Appointment #<?= (int)$appointment['id'] ?></h3>
                </div>
                <form method="post" action="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=doctor&action=savePrescription" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(CSRF::generateToken(), ENT_QUOTES, 'UTF-8'); ?>">
                    <input type="hidden" name="appointment_id" value="<?= (int)$appointment['id'] ?>">
                    <div class="card-body">
                        <div class="form-group">
                            <label>Patient</label>
                            <p class="form-control-plaintext"><?= htmlspecialchars($appointment['patient_name'], ENT_QUOTES, 'UTF-8') ?></p>
                        </div>
                        <div class="form-group">
                            <label>Doctor</label>
                            <p class="form-control-plaintext"><?= htmlspecialchars($appointment['doctor_name'], ENT_QUOTES, 'UTF-8') ?></p>
                        </div>
                        <div class="form-group">
                            <label for="diagnosis">Diagnosis</label>
                            <input type="text" id="diagnosis" name="diagnosis" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="medications">Medications</label>
                            <input type="text" id="medications" name="medications" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="notes">Notes</label>
                            <textarea id="notes" name="notes" class="form-control" rows="4" required></textarea>
                        </div>

                        <div class="form-group">
                            <label for="pdf_file">Prescription PDF (optional)</label>
                            <input type="file" id="pdf_file" name="pdf_file" class="form-control-file" accept="application/pdf">
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">Save Prescription</button>
                        <a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=doctor&action=appointments" class="btn btn-secondary">Back to Appointments</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>
<?php require_once __DIR__ . '/../partials/footer.php'; ?>
