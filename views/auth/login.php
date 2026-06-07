<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ClinicDesk | تسجيل الدخول</title>
  <link rel="stylesheet" href="<?= BASE_URL; ?>public/assets/adminlte/css/all.min.css">
  <link rel="stylesheet" href="<?= BASE_URL; ?>public/assets/adminlte/css/adminlte.min.css">
  <style>
    body { direction: rtl; }
  </style>
</head>
<body class="hold-transition login-page bg-light">
<div class="login-box">
  <div class="card card-outline card-primary shadow-lg">
    <div class="card-header text-center">
      <h1 class="h3 font-weight-bold">بوابة <b>ClinicDesk</b></h1>
    </div>
    <div class="card-body login-card-body text-right">
      <p class="login-box-msg text-muted">قم بتسجيل الدخول لبدء جلستك الآمنة</p>

      <?php require_once __DIR__ . '/../partials/alerts.php'; ?>

      <form action="<?= BASE_URL; ?>index.php?page=auth&action=login" method="post">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(CSRF::generateToken(), ENT_QUOTES, 'UTF-8'); ?>">

        <?php if (!empty($error)): ?>
          <div class="alert alert-danger text-right mt-3"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>



        <div class="form-group mb-3">
          <label for="email">البريد الإلكتروني</label>
          <div class="input-group">
            <input type="email" name="email" class="form-control text-right" placeholder="example@clinic.local" required>
            <div class="input-group-append">
              <div class="input-group-text"><span class="fas fa-envelope"></span></div>
            </div>
          </div>
        </div>

        <div class="form-group mb-3">
          <label for="password">كلمة المرور</label>
          <div class="input-group">
            <input type="password" name="password" class="form-control text-right" placeholder="••••••••" required>
            <div class="input-group-append">
              <div class="input-group-text"><span class="fas fa-lock"></span></div>
            </div>
          </div>
        </div>

        <div class="row mt-4">
          <div class="col-12">
            <button type="submit" class="btn btn-primary btn-block font-weight-bold">تسجيل الدخول</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="<?= BASE_URL; ?>public/assets/adminlte/js/jquery.min.js"></script>
<script src="<?= BASE_URL; ?>public/assets/adminlte/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL; ?>public/assets/adminlte/js/adminlte.min.js"></script>
</body>
</html>

