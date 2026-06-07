<?php 
// Doctor Appointments View
require_once __DIR__ . '/../partials/header.php';

// Ensure variables are set
$appointments = $appointments ?? [];
$filters      = $filters ?? [];
$paginator    = $paginator ?? null;
$prescriptionModel = new PrescriptionModel();

// Generate CSRF token once
$csrfToken = CSRF::generateToken();
?>

<?php require __DIR__ . '/../partials/navbar.php'; ?>
<?php require __DIR__ . '/../partials/sidebar.php'; ?>

<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>My Appointments</h1>
        </div>
      </div>
    </div>
  </section>

  <section class="content">
    <?php require_once __DIR__ . '/../partials/alerts.php'; ?>

    <!-- Filter Card -->
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Filter Appointments</h3>
        <div class="card-tools">
          <form method="get" action="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php" class="form-inline">
            <input type="hidden" name="page" value="doctor">
            <input type="hidden" name="action" value="appointments">
            
            <select name="status" class="form-control form-control-sm mr-2">
              <option value="">All Statuses</option>
              <option value="pending"   <?= ($filters['status'] ?? '') === 'pending' ? 'selected' : '' ?>>Pending</option>
              <option value="confirmed" <?= ($filters['status'] ?? '') === 'confirmed' ? 'selected' : '' ?>>Confirmed</option>
              <option value="completed" <?= ($filters['status'] ?? '') === 'completed' ? 'selected' : '' ?>>Completed</option>
              <option value="cancelled" <?= ($filters['status'] ?? '') === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
            </select>
            
            <input type="date" name="date_from" class="form-control form-control-sm mr-2" 
                   value="<?= htmlspecialchars($filters['date_from'] ?? '') ?>">
            <input type="date" name="date_to" class="form-control form-control-sm mr-2" 
                   value="<?= htmlspecialchars($filters['date_to'] ?? '') ?>">
            
            <button type="submit" class="btn btn-primary btn-sm">Apply Filter</button>
            <a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=doctor&action=appointments" 
               class="btn btn-secondary btn-sm ml-2">Reset</a>
          </form>
        </div>
      </div>
    </div>

    <!-- Appointments Table -->
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Appointments List</h3>
      </div>
      <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
          <thead>
            <tr>
              <th>ID</th>
              <th>Patient</th>
              <th>Date</th>
              <th>Time</th>
              <th>Status</th>
              <th>Reason</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($appointments as $appt): ?>
            <tr>
              <td><?= htmlspecialchars($appt['id']) ?></td>
              <td><?= htmlspecialchars($appt['patient_name'] ?? 'N/A') ?></td>
              <td><?= htmlspecialchars(formatDate($appt['appt_date'] ?? '')) ?></td>
              <td><?= htmlspecialchars(formatTime($appt['appt_time'] ?? '')) ?></td>
              <td>
                <span class="badge badge-<?= getStatusBadgeColor($appt['status'] ?? 'pending') ?>">
                  <?= htmlspecialchars(ucfirst($appt['status'] ?? '')) ?>
                </span>
              </td>
              <td><?= htmlspecialchars($appt['reason'] ?? '') ?></td>
              <td>
                <form method="post" action="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=doctor&action=updateStatus" class="d-inline">
                  <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                  <input type="hidden" name="id" value="<?= (int)$appt['id'] ?>">

                  <?php if ($appt['status'] === 'pending'): ?>
                    <button type="submit" name="status" value="confirmed" class="btn btn-info btn-sm">Confirm</button>
                    <button type="submit" name="status" value="cancelled" class="btn btn-danger btn-sm">Cancel</button>
                  <?php elseif ($appt['status'] === 'confirmed'): ?>
                    <button type="submit" name="status" value="completed" class="btn btn-success btn-sm">Complete</button>
                    <button type="submit" name="status" value="cancelled" class="btn btn-danger btn-sm">Cancel</button>
                  <?php elseif ($appt['status'] === 'completed'): ?>
                    <?php 
                      $presc = $prescriptionModel->findByAppointmentId((int)$appt['id']); 
                    ?>
                    <?php if (!$presc): ?>
                      <a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=doctor&action=prescribe&appointment_id=<?= (int)$appt['id'] ?>" 
                         class="btn btn-primary btn-sm">Add Prescription</a>
                    <?php else: ?>
                      <a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=prescription&action=download&id=<?= (int)$presc['id'] ?>" 
                         class="btn btn-secondary btn-sm">View Prescription</a>
                    <?php endif; ?>
                  <?php endif; ?>
                </form>
              </td>
            </tr>
            <?php endforeach; ?>

            <?php if (empty($appointments)): ?>
            <tr>
              <td colspan="7" class="text-center py-4">No appointments found.</td>
            </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <?php if ($paginator): ?>
      <div class="card-footer clearfix">
        <ul class="pagination pagination-sm m-0 float-right">
          <?php if ($paginator->hasPrev()): ?>
            <li class="page-item">
              <a class="page-link" href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=doctor&action=appointments&page_num=<?= $paginator->getCurrentPage() - 1 ?>&<?= http_build_query($filters) ?>">&laquo;</a>
            </li>
          <?php endif; ?>

          <?php for ($i = 1; $i <= $paginator->getTotalPages(); $i++): ?>
            <li class="page-item <?= $i === $paginator->getCurrentPage() ? 'active' : '' ?>">
              <a class="page-link" href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=doctor&action=appointments&page_num=<?= $i ?>&<?= http_build_query($filters) ?>"><?= $i ?></a>
            </li>
          <?php endfor; ?>

          <?php if ($paginator->hasNext()): ?>
            <li class="page-item">
              <a class="page-link" href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=doctor&action=appointments&page_num=<?= $paginator->getCurrentPage() + 1 ?>&<?= http_build_query($filters) ?>">&raquo;</a>
            </li>
          <?php endif; ?>
        </ul>
      </div>
      <?php endif; ?>
    </div>
  </section>
</div>

<?php require __DIR__ . '/../partials/footer.php'; ?>