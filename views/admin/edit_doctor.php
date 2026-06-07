<?php require __DIR__ . '/../partials/header.php'; ?>
<?php require __DIR__ . '/../partials/navbar.php'; ?>
<?php require __DIR__ . '/../partials/sidebar.php'; ?>

<?php
  // Defensive: avoid Undefined variable/array index notices in admin edit view
  $doctor = $doctor ?? [];
  $specializations = $specializations ?? [];
?>

<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <h1>Edit Doctor Profile</h1>
    </div>
  </section>
  <section class="content">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Doctor Details: <?= htmlspecialchars((string)($doctor['doctor_name'] ?? '')) ?></h3>
      </div>
      <div class="card-body">
        <?php require_once __DIR__ . '/../partials/alerts.php'; ?>
        <form method="post" enctype="multipart/form-data" action="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=admin&action=updateDoctor">
          <?php $csrf = CSRF::generateToken(); ?>
          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars((string)$csrf, ENT_QUOTES, 'UTF-8') ?>">
          <input type="hidden" name="id" value="<?= htmlspecialchars((string)($doctor['id'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
          
          <div class="form-group">
            <label for="specialization_id">Specialization</label>
            <select class="form-control" id="specialization_id" name="specialization_id" required>
              <?php foreach ($specializations as $spec): ?>
                <option value="<?= htmlspecialchars((string)($spec['id'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" <?= (($doctor['specialization_id'] ?? null) == ($spec['id'] ?? null)) ? 'selected' : '' ?>>
                  <?= htmlspecialchars((string)($spec['name'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          
          <div class="form-group">
            <label for="consultation_fee">Consultation Fee</label>
            <input type="number" step="0.01" class="form-control" id="consultation_fee" name="consultation_fee" value="<?= htmlspecialchars((string)($doctor['consultation_fee'] ?? 0), ENT_QUOTES, 'UTF-8') ?>" required>
          </div>
          
          <div class="form-group">
            <label>Available Days</label>
            <div>
              <?php 
                $allDays = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
                $availableDays = isset($doctor['available_days']) ? explode(',', (string)$doctor['available_days']) : [];
              ?>
              <?php foreach ($allDays as $day): ?>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="checkbox" id="day_<?= $day ?>" name="available_days[]" value="<?= htmlspecialchars($day, ENT_QUOTES, 'UTF-8') ?>" <?= in_array($day, $availableDays, true) ? 'checked' : '' ?>>
                  <label class="form-check-label" for="day_<?= $day ?>"><?= htmlspecialchars($day, ENT_QUOTES, 'UTF-8') ?></label>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
          
          <div class="form-group">
            <label for="bio">Bio</label>
            <textarea class="form-control" id="bio" name="bio" rows="5"><?= htmlspecialchars((string)($doctor['bio'] ?? ''), ENT_QUOTES, 'UTF-8') ?></textarea>
          </div>
          
          <div class="form-group">
            <label for="doctor_photo">Doctor Photo (JPEG/PNG, max 1MB)</label>
            <div class="custom-file">
              <input type="file" class="custom-file-input" id="doctor_photo" name="doctor_photo" accept="image/jpeg,image/png">
              <label class="custom-file-label" for="doctor_photo">Choose file</label>
            </div>
            <small class="form-text text-muted">Leave empty to keep current photo</small>
          </div>
          
          <button type="submit" class="btn btn-primary">Save Changes</button>
          <a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=admin&action=doctors" class="btn btn-secondary">Cancel</a>
        </form>
      </div>
    </div>
  </section>
</div>
<?php require __DIR__ . '/../partials/footer.php'; ?>
