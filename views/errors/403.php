<?php 
$pageTitle = "403 - غير مصرح";
require_once __DIR__ . '/../partials/header.php';
?>
<div class="content-wrapper">
    <section class="content">
        <div class="error-page">
            <h2 class="headline text-danger">403</h2>
            <div class="error-content">
                <h3><i class="fas fa-exclamation-triangle text-danger"></i> عفواً! غير مصرح لك بالدخول</h3>
                <p>لا تملك الصلاحيات الكافية للوصول إلى هذه الصفحة.</p>
                <a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>index.php?page=dashboard&action=index" class="btn btn-primary">العودة للوحة التحكم</a>
            </div>
        </div>
    </section>
</div>
<?php require_once __DIR__ . '/../partials/footer.php'; ?>