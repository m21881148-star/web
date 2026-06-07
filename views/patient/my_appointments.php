<?php require __DIR__ . '/../partials/header.php'; ?>
<?php require __DIR__ . '/../partials/navbar.php'; ?>
<?php require __DIR__ . '/../partials/sidebar.php'; ?>
<?php
  // Defensive defaults
  $appointments = $appointments ?? [];
  $filters = $filters ?? [];
  $paginator = $paginator ?? null;
?>
<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <h1>My Appointments</h1>
    </div>
  </section>
  <section class="content">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Filter Appointments</h3>
        <div class="card-tools">
          <form method="get" action="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php" class="form-inline">
            <input type="hidden" name="page" value="patient">
            <input type="hidden" name="action" value="myAppointments">
            <select name="status" class="form-control form-control-sm mr-2">
              <option value="">All Statuses</option>
              <option value="pending" <?= ($filters['status'] ?? '') === 'pending' ? 'selected' : '' ?>>Pending</option>
              <option value="confirmed" <?= ($filters['status'] ?? '') === 'confirmed' ? 'selected' : '' ?>>Confirmed</option>
              <option value="completed" <?= ($filters['status'] ?? '') === 'completed' ? 'selected' : '' ?>>Completed</option>
              <option value="cancelled" <?= ($filters['status'] ?? '') === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
            </select>
            <input type="date" name="date_from" class="form-control form-control-sm mr-2" value="<?= $filters['date_from'] ?? '' ?>">
            <input type="date" name="date_to" class="form-control form-control-sm mr-2" value="<?= $filters['date_to'] ?? '' ?>">
            <button type="submit" class="btn btn-primary btn-sm">Apply Filter</button>
            <a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=patient&action=myAppointments" class="btn btn-secondary btn-sm ml-2">Reset</a>
          </form>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Appointments List</h3>
      </div>
      <div class="card-body table-responsive p-0">
        <?php require_once __DIR__ . '/../partials/alerts.php'; ?>
        <table class="table table-hover text-nowrap">
          <thead>
            <tr>
              <th>ID</th>
              <th>Doctor</th>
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
              <td><?= htmlspecialchars((string)$appt['id']) ?></td>
              <td><?= htmlspecialchars($appt['doctor_name'] ?? 'N/A') ?></td>
              <td><?= htmlspecialchars(formatDate($appt['appt_date'])) ?></td>
              <td><?= htmlspecialchars(formatTime($appt['appt_time'])) ?></td>
              <td><span class="badge badge-<?= getStatusBadgeColor($appt['status']) ?>"><?= htmlspecialchars(ucfirst($appt['status'])) ?></span></td>
              <td><?= htmlspecialchars($appt['reason'] ?? '') ?></td>
              <td>
                <?php if ($appt['status'] === 'pending'): ?>
                  <form method="post" action="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=patient&action=cancelAppointment" onsubmit="return confirm('Are you sure you want to cancel this appointment?');" class="d-inline">
                      <input type="hidden" name="id" value="<?= (int)$appt['id'] ?>">
                      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(CSRF::generateToken(), ENT_QUOTES, 'UTF-8'); ?>">
                      <button type="submit" class="btn btn-danger btn-sm">Cancel</button>
                  </form>
                <?php elseif ($appt['status'] === 'completed'): ?>
                  <?php // ✅ الإصلاح: الاعتماد على البيانات القادمة من الـ Controller مباشرة عبر الـ JOIN دون استدعاء الـ Model هنا ?>
                  <?php if (!empty($appt['prescription_id'])): ?>
                    <a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=prescription&action=download&id=<?= (int)$appt['prescription_id'] ?>" class="btn btn-primary btn-sm">Download Prescription</a>
                  <?php else: ?>
                    <span class="text-muted">No Prescription</span>
                  <?php endif; ?>
                <?php endif; ?>
              </td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($appointments)): ?>
            <tr><td colspan="7" class="text-center">No appointments found.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
      <div class="card-footer clearfix">
        <?php if ($paginator): ?>
          <ul class="pagination pagination-sm m-0 float-right">
            <?php if ($paginator->hasPrev()): ?>
              <li class="page-item"><a class="page-link" href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=patient&action=myAppointments&page_num=<?= $paginator->getCurrentPage() - 1 ?>&<?= http_build_query($filters) ?>">&laquo;</a></li>
            <?php endif; ?>
            <?php for ($i = 1; $i <= $paginator->getTotalPages(); $i++): ?>
              <li class="page-item <?= $i === $paginator->getCurrentPage() ? 'active' : '' ?>"><a class="page-link" href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=patient&action=myAppointments&page_num=<?= $i ?>&<?= http_build_query($filters) ?>"><?= $i ?></a></li>
            <?php endfor; ?>
            <?php if ($paginator->hasNext()): ?>
              <li class="page-item"><a class="page-link" href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=patient&action=myAppointments&page_num=<?= $paginator->getCurrentPage() + 1 ?>&<?= http_build_query($filters) ?>">&raquo;</a></li>
            <?php endif; ?>
          </ul>
        <?php endif; ?>
      </div>
    </div>
  </section>
</div>
<?php require __DIR__ . '/../partials/footer.php'; ?>