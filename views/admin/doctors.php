<?php
// views/admin/doctors.php

$doctors = $doctors ?? [];
$paginator = $paginator ?? null;

require_once __DIR__ . '/../partials/header.php';
require __DIR__ . '/../partials/navbar.php';
require __DIR__ . '/../partials/sidebar.php';
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <h1>Manage Doctors</h1>
        </div>
    </section>

    <section class="content">
        <?php require_once __DIR__ . '/../partials/alerts.php'; ?>

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">All Doctors</h3>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover text-nowrap">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Specialization</th>
                            <th>Consultation Fee</th>
                            <th>Available Days</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($doctors as $doctor): ?>
                        <tr>
                            <td><?= htmlspecialchars($doctor['id']) ?></td>
                            <td><?= htmlspecialchars($doctor['doctor_name'] ?? $doctor['name'] ?? 'N/A') ?></td>
                            <td><?= htmlspecialchars($doctor['email'] ?? '') ?></td>
                            <td><?= htmlspecialchars($doctor['specialization'] ?? '') ?></td>
                            <td><?= htmlspecialchars(number_format((float)($doctor['consultation_fee'] ?? 0), 2)) ?></td>
                            <td><?= htmlspecialchars($doctor['available_days'] ?? '') ?></td>
                            <td>
                                <a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=admin&action=editDoctor&id=<?= (int)$doctor['id'] ?>" 
                                   class="btn btn-info btn-sm">Edit</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>

                        <?php if (empty($doctors)): ?>
                        <tr>
                            <td colspan="7" class="text-center py-4">No doctors found.</td>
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
                            <a class="page-link" href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=admin&action=doctors&page_num=<?= $paginator->getCurrentPage() - 1 ?>">&laquo;</a>
                        </li>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= $paginator->getTotalPages(); $i++): ?>
                        <li class="page-item <?= $i === $paginator->getCurrentPage() ? 'active' : '' ?>">
                            <a class="page-link" href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=admin&action=doctors&page_num=<?= $i ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>

                    <?php if ($paginator->hasNext()): ?>
                        <li class="page-item">
                            <a class="page-link" href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=admin&action=doctors&page_num=<?= $paginator->getCurrentPage() + 1 ?>">&raquo;</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
            <?php endif; ?>
        </div>
    </section>
</div>

<?php require __DIR__ . '/../partials/footer.php'; ?>