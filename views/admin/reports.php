<?php
$stats = $stats ?? [];
require __DIR__ . '/../partials/header.php'; ?>
<?php require __DIR__ . '/../partials/navbar.php'; ?>
<?php require __DIR__ . '/../partials/sidebar.php'; ?>
<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <h1>Reports</h1>
    </div>
  </section>
  <section class="content">
    <div class="row">
      <div class="col-md-4">
        <div class="info-box bg-info">
          <span class="info-box-icon"><i class="fas fa-users"></i></span>
          <div class="info-box-content">
            <span class="info-box-text">Total Users</span>
            <span class="info-box-number"><?= htmlspecialchars($stats['total_users'] ?? 0) ?></span>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="info-box bg-success">
          <span class="info-box-icon"><i class="fas fa-user-md"></i></span>
          <div class="info-box-content">
            <span class="info-box-text">Total Doctors</span>
            <span class="info-box-number"><?= htmlspecialchars($stats['total_doctors'] ?? 0) ?></span>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="info-box bg-warning">
          <span class="info-box-icon"><i class="fas fa-user-injured"></i></span>
          <div class="info-box-content">
            <span class="info-box-text">Total Patients</span>
            <span class="info-box-number"><?= htmlspecialchars($stats['total_patients'] ?? 0) ?></span>
          </div>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-md-4">
        <div class="info-box bg-primary">
          <span class="info-box-icon"><i class="fas fa-calendar"></i></span>
          <div class="info-box-content">
            <span class="info-box-text">Total Appointments</span>
            <span class="info-box-number"><?= htmlspecialchars($stats['total_appointments'] ?? 0) ?></span>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="info-box bg-danger">
          <span class="info-box-icon"><i class="fas fa-clock"></i></span>
          <div class="info-box-content">
            <span class="info-box-text">Pending Appointments</span>
            <span class="info-box-number"><?= htmlspecialchars($stats['pending_appointments'] ?? 0) ?></span>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="info-box bg-secondary">
          <span class="info-box-icon"><i class="fas fa-calendar-day"></i></span>
          <div class="info-box-content">
            <span class="info-box-text">Today Appointments</span>
            <span class="info-box-number"><?= htmlspecialchars($stats['today_appointments'] ?? 0) ?></span>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>
<?php require __DIR__ . '/../partials/footer.php'; ?>