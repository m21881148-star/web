<?php 
$pageTitle = "404 - الصفحة غير موجودة";
require_once __DIR__ . '/../partials/header.php';
?>
<div class="content-wrapper">
    <section class="content">
        <div class="error-page">
            <h2 class="headline text-warning">404</h2>
            <div class="error-content">
                <h3><i class="fas fa-exclamation-circle text-warning"></i> الصفحة غير موجودة</h3>
                <p>الرابط الذي تبحث عنه غير موجود.</p>
                <a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=dashboard&action=index" class="btn btn-primary">العودة للوحة التحكم</a>
            </div>
        </div>
    </section>
</div>
<?php require_once __DIR__ . '/../partials/footer.php'; ?>