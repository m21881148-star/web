<?php require __DIR__ . '/../partials/header.php'; ?>

<?php require __DIR__ . '/../partials/navbar.php'; ?>
<?php require __DIR__ . '/../partials/sidebar.php'; ?>
<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <h1>Specializations</h1>
    </div>
  </section>
  <section class="content">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">All Specializations</h3>
        <div class="card-tools">
          <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addSpecializationModal">
            Add Specialization
          </button>
        </div>
      </div>
      <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
          <thead>
            <tr><th>ID</th><th>Name</th><th>Actions</th></tr>
          </thead>
          <tbody>
            <?php $specializations = isset($specializations) && is_array($specializations) ? $specializations : []; ?>
            <?php foreach ($specializations as $spec): ?>
            <tr>
              <td><?= htmlspecialchars($spec['id']) ?></td>
              <td><?= htmlspecialchars($spec['name']) ?></td>
              <td>
                <form method="post" action="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=admin&action=deleteSpecialization" onsubmit="return confirm('Delete this specialization?');" class="d-inline">
                    <input type="hidden" name="id" value="<?= (int)$spec['id'] ?>">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(CSRF::generateToken(), ENT_QUOTES, 'UTF-8'); ?>">
                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                </form>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <!-- No pagination needed for specializations as per spec (small dataset) -->
    </div>
  </section>
</div>
<div class="modal fade" id="addSpecializationModal">
  <div class="modal-dialog">
    <form method="post" action="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=admin&action=createSpecialization">
      <?php $csrf = CSRF::generateToken(); ?>
      <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
      <div class="modal-content">
        <div class="modal-header"><h4>Add Specialization</h4></div>
        <div class="modal-body">
          <div class="form-group"><label>Name</label><input type="text" name="name" class="form-control" required></div>
        </div>
        <div class="modal-footer"><button type="submit" class="btn btn-primary">Save</button></div>
      </div>
    </form>
  </div>
</div>
<?php require __DIR__ . '/../partials/footer.php'; ?>