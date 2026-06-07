<?php require __DIR__ . '/../partials/header.php'; ?>
<?php require __DIR__ . '/../partials/navbar.php'; ?>
<?php require __DIR__ . '/../partials/sidebar.php'; ?>
<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <h1>My Prescriptions</h1>
    </div>
  </section>
  <section class="content">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Prescription History</h3>
      </div>
      <div class="card-body table-responsive p-0">
        <?php require_once __DIR__ . '/../partials/alerts.php'; ?>
        <table class="table table-hover text-nowrap">
          <thead>
            <tr>
              <th>ID</th>
              <th>Doctor</th>
              <th>Date</th>
              <th>Diagnosis</th>
              <th>Medications</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php $prescriptions = $prescriptions ?? []; ?>
            <?php foreach ($prescriptions as $prescription): ?>
            <tr>
              <td><?= htmlspecialchars($prescription['id']) ?></td>
              <td><?= htmlspecialchars($prescription['doctor_name']) ?></td>
              <td><?= htmlspecialchars(formatDate($prescription['appt_date'])) ?></td>
              <td><?= htmlspecialchars(substr($prescription['diagnosis'], 0, 50)) ?><?= strlen($prescription['diagnosis']) > 50 ? '...' : '' ?></td>
              <td><?= htmlspecialchars(substr($prescription['medications'], 0, 50)) ?><?= strlen($prescription['medications']) > 50 ? '...' : '' ?></td>
              <td>
                <?php if ($prescription['file_path']): ?>
                  <a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=prescription&action=download&id=<?= (int)$prescription['id'] ?>" class="btn btn-primary btn-sm">Download PDF</a>
                <?php else: ?>
                  <span class="text-muted">No PDF</span>
                <?php endif; ?>
              </td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($prescriptions)): ?>
            <tr><td colspan="6" class="text-center">No prescriptions found.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </section>
</div>
<?php require __DIR__ . '/../partials/footer.php'; ?>