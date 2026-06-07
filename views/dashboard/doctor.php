<?php
// views/dashboard/doctor.php

require __DIR__ . '/../partials/header.php';
require __DIR__ . '/../partials/navbar.php';
require __DIR__ . '/../partials/sidebar.php';
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <h1>Doctor Dashboard</h1>
        </div>
    </section>

    <section class="content">
        <?php require_once __DIR__ . '/../partials/alerts.php'; ?>

        <div class="row">
            <!-- Stats Cards -->
            <div class="col-lg-4 col-6">
                <div class="small-box bg-info">
                    <div class="inner">
                        <h3><?= htmlspecialchars($stats['total_appointments_month'] ?? 0) ?></h3>
                        <p>Appointments This Month</p>
                    </div>
                    <div class="icon"><i class="fas fa-calendar"></i></div>
                    <a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=doctor&action=appointments" class="small-box-footer">
                        More info <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-4 col-6">
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h3><?= htmlspecialchars($stats['pending_appointments_month'] ?? 0) ?></h3>
                        <p>Pending This Month</p>
                    </div>
                    <div class="icon"><i class="fas fa-clock"></i></div>
                    <a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=doctor&action=appointments&status=pending" class="small-box-footer">
                        More info <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-4 col-6">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3><?= htmlspecialchars($stats['completed_appointments_month'] ?? 0) ?></h3>
                        <p>Completed This Month</p>
                    </div>
                    <div class="icon"><i class="fas fa-check-circle"></i></div>
                    <a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=doctor&action=appointments&status=completed" class="small-box-footer">
                        More info <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Today's Appointments -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Today's Appointments</h3>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Time</th>
                            <th>Patient</th>
                            <th>Reason</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($todayAppts)): ?>
                            <?php foreach ($todayAppts as $appt): ?>
                            <tr>
                                <td><?= htmlspecialchars(formatTime($appt['appt_time'] ?? '')) ?></td>
                                <td><?= htmlspecialchars($appt['patient_name'] ?? 'N/A') ?></td>
                                <td><?= htmlspecialchars($appt['reason'] ?? '') ?></td>
                                <td>
                                    <span class="badge badge-<?= getStatusBadgeColor($appt['status'] ?? 'pending') ?>">
                                        <?= htmlspecialchars(ucfirst($appt['status'] ?? '')) ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center py-4">No appointments for today.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Upcoming Appointments -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Upcoming Appointments</h3>
            </div>
            <div class="card-body">
                <?php if (!empty($upcomingAppts)): ?>
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Patient</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($upcomingAppts as $appt): ?>
                            <tr>
                                <td><?= htmlspecialchars(formatDate($appt['appt_date'] ?? '')) ?></td>
                                <td><?= htmlspecialchars(formatTime($appt['appt_time'] ?? '')) ?></td>
                                <td><?= htmlspecialchars($appt['patient_name'] ?? 'N/A') ?></td>
                                <td><span class="badge badge-<?= getStatusBadgeColor($appt['status'] ?? '') ?>"><?= htmlspecialchars(ucfirst($appt['status'] ?? '')) ?></span></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p class="text-muted">No upcoming appointments.</p>
                <?php endif; ?>
            </div>
        </div>

    </section>
</div>

<?php require __DIR__ . '/../partials/footer.php'; ?>