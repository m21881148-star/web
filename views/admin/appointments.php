<?php
// Ensure variables are defined
$appointments = $appointments ?? [];
$patients     = $patients ?? [];
$doctors      = $doctors ?? [];
$filters      = $filters ?? [];
$paginator    = $paginator ?? null;

require __DIR__ . '/../partials/header.php';
require __DIR__ . '/../partials/navbar.php';
require __DIR__ . '/../partials/sidebar.php';
?>

<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <h1>All Appointments</h1>
    </div>
  </section>

  <section class="content">
    <?php require_once __DIR__ . '/../partials/alerts.php'; ?>

    <!-- Filter -->
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Filter Appointments</h3>
        <div class="card-tools">
          <form method="get" action="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php" class="form-inline">
            <input type="hidden" name="page" value="admin">
            <input type="hidden" name="action" value="appointments">
            
            <select name="status" class="form-control form-control-sm mr-2">
              <option value="">All Statuses</option>
              <option value="pending"   <?= ($filters['status'] ?? '') === 'pending' ? 'selected' : '' ?>>Pending</option>
              <option value="confirmed" <?= ($filters['status'] ?? '') === 'confirmed' ? 'selected' : '' ?>>Confirmed</option>
              <option value="completed" <?= ($filters['status'] ?? '') === 'completed' ? 'selected' : '' ?>>Completed</option>
              <option value="cancelled" <?= ($filters['status'] ?? '') === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
            </select>
            
            <input type="date" name="date_from" class="form-control form-control-sm mr-2" value="<?= htmlspecialchars($filters['date_from'] ?? '') ?>">
            <input type="date" name="date_to"   class="form-control form-control-sm mr-2" value="<?= htmlspecialchars($filters['date_to'] ?? '') ?>">
            
            <button type="submit" class="btn btn-primary btn-sm mr-2">Apply Filter</button>
            <a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=admin&action=appointments" class="btn btn-secondary btn-sm mr-2">Reset</a>
            <button type="button" class="btn btn-success btn-sm" 
                    onclick="window.location.href='<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=admin&action=appointments&export=csv&<?= http_build_query($filters) ?>'">
              Export CSV
            </button>
          </form>
        </div>
      </div>
    </div>

    <!-- Appointments Table -->
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">All Appointments</h3>
        <div class="card-tools">
          <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addAppointmentModal">
            Add Appointment
          </button>
        </div>
      </div>
      <div class="card-body table-responsive">
        <table class="table table-hover text-nowrap">
          <thead>
            <tr>
              <th>ID</th>
              <th>Patient</th>
              <th>Doctor</th>
              <th>Date</th>
              <th>Time</th>
              <th>Status</th>
              <th>Reason</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($appointments as $appt): ?>
            <tr>
              <td><?= htmlspecialchars($appt['id']) ?></td>
              <td><?= htmlspecialchars($appt['patient_name'] ?? 'N/A') ?></td>
              <td><?= htmlspecialchars($appt['doctor_name'] ?? 'N/A') ?></td>
              <td><?= htmlspecialchars($appt['appt_date'] ?? '') ?></td>
              <td><?= htmlspecialchars($appt['appt_time'] ?? '') ?></td>
              <td><span class="badge badge-<?= getStatusBadgeColor($appt['status'] ?? '') ?>"><?= htmlspecialchars(ucfirst($appt['status'] ?? '')) ?></span></td>
              <td><?= htmlspecialchars($appt['reason'] ?? '') ?></td>
            </tr>
            <?php endforeach; ?>

            <?php if (empty($appointments)): ?>
            <tr><td colspan="7" class="text-center py-4">No appointments found.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <?php if ($paginator): ?>
      <div class="card-footer clearfix">
        <ul class="pagination pagination-sm m-0 float-right">
          <?php if ($paginator->hasPrev()): ?>
            <li class="page-item"><a class="page-link" href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=admin&action=appointments&page_num=<?= $paginator->getCurrentPage() - 1 ?>&<?= http_build_query($filters) ?>">&laquo;</a></li>
          <?php endif; ?>

          <?php for ($i = 1; $i <= $paginator->getTotalPages(); $i++): ?>
            <li class="page-item <?= $i === $paginator->getCurrentPage() ? 'active' : '' ?>">
              <a class="page-link" href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=admin&action=appointments&page_num=<?= $i ?>&<?= http_build_query($filters) ?>"><?= $i ?></a>
            </li>
          <?php endfor; ?>

          <?php if ($paginator->hasNext()): ?>
            <li class="page-item"><a class="page-link" href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=admin&action=appointments&page_num=<?= $paginator->getCurrentPage() + 1 ?>&<?= http_build_query($filters) ?>">&raquo;</a></li>
          <?php endif; ?>
        </ul>
      </div>
      <?php endif; ?>
    </div>
  </section>
</div>

<!-- Add Appointment Modal -->
<div class="modal fade" id="addAppointmentModal">
  <div class="modal-dialog">
    <form method="post" action="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=admin&action=createAppointment">
      <input type="hidden" name="csrf_token" value="<?= CSRF::generateToken() ?>">
      <div class="modal-content">
        <div class="modal-header"><h4>Add New Appointment</h4></div>
        <div class="modal-body">
          <div class="form-group">
            <label>Patient</label>
            <select name="patient_id" class="form-control" required>
              <?php foreach ($patients as $patient): ?>
                <option value="<?= (int)$patient['id'] ?>"><?= htmlspecialchars($patient['name']) ?> (<?= htmlspecialchars($patient['email']) ?>)</option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label>Doctor</label>
            <select name="doctor_id" class="form-control" required>
              <?php foreach ($doctors as $doctor): ?>
                <option value="<?= (int)$doctor['id'] ?>"><?= htmlspecialchars($doctor['doctor_name'] ?? $doctor['name']) ?> (<?= htmlspecialchars($doctor['specialization'] ?? '') ?>)</option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group"><label>Date</label><input type="date" name="appt_date" class="form-control" required></div>
          <div class="form-group"><label>Time</label><input type="time" name="appt_time" class="form-control" required></div>
          <div class="form-group"><label>Reason</label><textarea name="reason" class="form-control" rows="3"></textarea></div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Create Appointment</button>
        </div>
      </div>
    </form>
  </div>
</div>

<?php require __DIR__ . '/../partials/footer.php'; ?>