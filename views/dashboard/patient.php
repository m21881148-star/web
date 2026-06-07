<?php
// views/dashboard/patient.php

require __DIR__ . '/../partials/header.php';
require __DIR__ . '/../partials/navbar.php';
require __DIR__ . '/../partials/sidebar.php';
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <h1>Patient Dashboard</h1>
        </div>
    </section>

    <section class="content">
        <?php require_once __DIR__ . '/../partials/alerts.php'; ?>

        <div class="row">
            <!-- Active Appointments -->
            <div class="col-lg-4 col-6">
                <div class="small-box bg-info">
                    <div class="inner">
                        <h3><?= htmlspecialchars(count($activeAppointments ?? [])) ?></h3>
                        <p>Active Appointments</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=patient&action=myAppointments" 
                       class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>

            <!-- Completed Appointments -->
            <div class="col-lg-4 col-6">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3><?= htmlspecialchars(count($completedAppointments ?? [])) ?></h3>
                        <p>Completed Appointments</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=patient&action=myAppointments&status=completed" 
                       class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>

            <!-- Prescriptions -->
            <div class="col-lg-4 col-6">
                <div class="small-box bg-primary">
                    <div class="inner">
                        <h3><?= htmlspecialchars(count($prescriptions ?? [])) ?></h3>
                        <p>Prescriptions Available</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-prescription-bottle-alt"></i>
                    </div>
                    <a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=patient&action=myPrescriptions" 
                       class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
        </div>

        <!-- Next Upcoming Appointment -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Next Upcoming Appointment</h3>
            </div>
            <div class="card-body">
                <?php if (!empty($nextAppointment)): ?>
                    <div class="info-box bg-gradient-primary">
                        <span class="info-box-icon"><i class="far fa-calendar-alt"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">
                                Doctor: <?= htmlspecialchars($nextAppointment['doctor_name'] ?? 'N/A') ?>
                            </span>
                            <span class="info-box-number">
                                <?= htmlspecialchars(formatDate($nextAppointment['appt_date'] ?? '')) ?> 
                                at <?= htmlspecialchars(formatTime($nextAppointment['appt_time'] ?? '')) ?>
                            </span>
                            <span class="progress-description">
                                Status: 
                                <span class="badge badge-<?= getStatusBadgeColor($nextAppointment['status'] ?? 'pending') ?>">
                                    <?= htmlspecialchars(ucfirst($nextAppointment['status'] ?? '')) ?>
                                </span>
                            </span>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">
                        No upcoming appointments. 
                        <a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=patient&action=book" class="alert-link">
                            Book one now!
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </section>
</div>

<?php require __DIR__ . '/../partials/footer.php'; ?>