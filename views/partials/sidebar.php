<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=dashboard&action=index" class="brand-link">
        <span class="brand-text font-weight-light">ClinicDesk</span>
    </a>
    <div class="sidebar">
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <li class="nav-item">
                    <a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=dashboard&action=index" class="nav-link">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <?php $role = Auth::role(); ?>
                <?php if ($role === 'admin'): ?>
                    <li class="nav-item"><a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=admin&action=users" class="nav-link"><i class="nav-icon fas fa-users"></i><p>Users</p></a></li>
                    <li class="nav-item"><a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=admin&action=doctors" class="nav-link"><i class="nav-icon fas fa-user-md"></i><p>Doctors</p></a></li>
                    <li class="nav-item"><a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=admin&action=specializations" class="nav-link"><i class="nav-icon fas fa-th-list"></i><p>Specializations</p></a></li>
                    <li class="nav-item"><a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=admin&action=appointments" class="nav-link"><i class="nav-icon fas fa-calendar"></i><p>Appointments</p></a></li>
                    <li class="nav-item"><a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=admin&action=reports" class="nav-link"><i class="nav-icon fas fa-file-alt"></i><p>Reports</p></a></li>
                <?php elseif ($role === 'doctor'): ?>
                    <li class="nav-item"><a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=doctor&action=appointments" class="nav-link"><i class="nav-icon fas fa-calendar-check"></i><p>My Appointments</p></a></li>
                    <li class="nav-item"><a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=doctor&action=profile" class="nav-link"><i class="nav-icon fas fa-user-circle"></i><p>My Profile</p></a></li>
                <?php elseif ($role === 'patient'): ?>
                    <li class="nav-item"><a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=patient&action=book" class="nav-link"><i class="nav-icon fas fa-calendar-plus"></i><p>Book Appointment</p></a></li>
                    <li class="nav-item"><a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=patient&action=myAppointments" class="nav-link"><i class="nav-icon fas fa-notes-medical"></i><p>My Appointments</p></a></li>
                    <li class="nav-item"><a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=patient&action=myPrescriptions" class="nav-link"><i class="nav-icon fas fa-prescription-bottle-alt"></i><p>My Prescriptions</p></a></li>
                    <li class="nav-item"><a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=patient&action=profile" class="nav-link"><i class="nav-icon fas fa-user-circle"></i><p>My Profile</p></a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</aside>