<?php require __DIR__ . '/../partials/header.php'; ?>
<?php require __DIR__ . '/../partials/navbar.php'; ?>
<?php require __DIR__ . '/../partials/sidebar.php'; ?>
<?php
  // Defensive defaults to prevent undefined variables in this view
  $users = $users ?? [];
  $currentUserId = $currentUserId ?? 0;
  $paginator = $paginator ?? null;
  $user = $user ?? null;
?>


<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <h1>Manage Users</h1>
    </div>
  </section>
  <section class="content">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">All Users</h3>
        <div class="card-tools">
          <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addUserModal">
            Add User
          </button>
        </div>
      </div>
      <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
          <thead>
            <tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Actions</th></tr>
          </thead>
          <tbody>
            <?php $users = isset($users) && is_array($users) ? $users : []; ?>
            <?php foreach ($users as $u): ?>
            <tr>
              <td><?= htmlspecialchars($u['id']) ?></td>
              <td><?= htmlspecialchars($u['name']) ?></td>
              <td><?= htmlspecialchars($u['email']) ?></td>
              <td><?= htmlspecialchars($u['role']) ?></td>
              <td>
                <span class="badge badge-<?= $u['is_active'] ? 'success' : 'danger' ?>">
                  <?= $u['is_active'] ? 'Active' : 'Inactive' ?>
                </span>
              </td>
              <td>
                <a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=admin&action=editUser&id=<?= (int)$u['id'] ?>" class="btn btn-info btn-sm">Edit</a>
                <?php if ($u['id'] !== $currentUserId): // Prevent admin from deactivating self ?>
                <form method="post" action="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=admin&action=toggleUserActive" onsubmit="return confirm('Are you sure you want to change the status of this user?');" class="d-inline">
                    <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars((string)CSRF::generateToken(), ENT_QUOTES, 'UTF-8') ?>">
                    <button type="submit" class="btn btn-warning btn-sm">
                        <?= $u['is_active'] ? 'Deactivate' : 'Activate' ?>
                    </button>
                </form>
                <form method="post" action="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=admin&action=deleteUser" onsubmit="return confirm('Delete this user?');" class="d-inline">
                    <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(CSRF::generateToken(), ENT_QUOTES, 'UTF-8'); ?>">
                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                </form>
                <?php endif; ?>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <div class="card-footer clearfix">
        <?php if ($paginator): ?>
          <ul class="pagination pagination-sm m-0 float-right">
            <?php if ($paginator->hasPrev()): ?>
              <li class="page-item"><a class="page-link" href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=admin&action=users&page_num=<?= $paginator->getCurrentPage() - 1 ?>">&laquo;</a></li>
            <?php endif; ?>
            <?php for ($i = 1; $i <= $paginator->getTotalPages(); $i++): ?>
              <li class="page-item <?= $i === $paginator->getCurrentPage() ? 'active' : '' ?>"><a class="page-link" href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=admin&action=users&page_num=<?= $i ?>"><?= $i ?></a></li>
            <?php endfor; ?>
            <?php if ($paginator->hasNext()): ?>
              <li class="page-item"><a class="page-link" href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=admin&action=users&page_num=<?= $paginator->getCurrentPage() + 1 ?>">&raquo;</a></li>
            <?php endif; ?>
          </ul>
        <?php endif; ?>
      </div>
    </div>
  </section>
</div>
<!-- Add User Modal -->
<div class="modal fade" id="addUserModal">
  <div class="modal-dialog">
    <form method="post" action="<?= BASE_URL ?>index.php?page=admin&action=createUser">
      <?php $csrf = CSRF::generateToken(); ?>
      <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
      <div class="modal-content">
        <div class="modal-header"><h4>Add User</h4></div>
        <div class="modal-body">
          <div class="form-group"><label>Name</label><input type="text" name="name" class="form-control" required></div>
          <div class="form-group"><label>Password</label><input type="password" name="password" class="form-control" required></div>
          <div class="form-group"><label>Email</label><input type="email" name="email" class="form-control" required></div>
          <div class="form-group"><label>Role</label>
            <select name="role" class="form-control">
              <option value="patient">Patient</option>
              <option value="doctor">Doctor</option>
              <option value="admin">Admin</option>
            </select>
          </div>
        </div>
        <div class="modal-footer"><button type="submit" class="btn btn-primary">Save</button></div>
      </div>
    </form>
  </div>
</div>



<?php require __DIR__ . '/../partials/footer.php'; ?>