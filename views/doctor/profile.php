<?php
// views/doctor/profile.php

require __DIR__ . '/../partials/header.php';
require __DIR__ . '/../partials/navbar.php';
require __DIR__ . '/../partials/sidebar.php';

// Defensive to avoid Undefined variable notices
$doctor = $doctor ?? [];
$user = $user ?? [];
$specializations = $specializations ?? [];
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <h1>My Profile</h1>
        </div>
    </section>

    <section class="content">
        <?php require_once __DIR__ . '/../partials/alerts.php'; ?>

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Edit Doctor Profile</h3>
            </div>
            <div class="card-body">
                <form method="post" action="<?= BASE_URL ?>index.php?page=doctor&action=updateProfile">
                    <?php $csrf = CSRF::generateToken(); ?>
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
                    <input type="hidden" name="id" value="<?= htmlspecialchars($doctor['id'] ?? 0) ?>">

                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" class="form-control" id="name" name="name" 
                               value="<?= htmlspecialchars($user['name'] ?? '') ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" class="form-control" id="email" name="email" 
                               value="<?= htmlspecialchars($user['email'] ?? '') ?>" readonly>
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="text" class="form-control" id="phone" name="phone" 
                               value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
                    </div>

                    <div class="form-group">
                        <label for="specialization_id">Specialization</label>
                        <select class="form-control" id="specialization_id" name="specialization_id" required>
                            <?php foreach ($specializations as $spec): ?>
                                <option value="<?= htmlspecialchars($spec['id']) ?>" 
                                    <?= (isset($doctor['specialization_id']) && $doctor['specialization_id'] == $spec['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($spec['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="bio">Professional Bio</label>
                        <textarea class="form-control" id="bio" name="bio" rows="5"><?= htmlspecialchars($doctor['bio'] ?? '') ?></textarea>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                        <a href="<?= BASE_URL ?>index.php?page=dashboard" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

<?php require __DIR__ . '/../partials/footer.php'; ?>