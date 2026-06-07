<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
// قراءة وعرض رسائل التنبيه الفلاشية ثم حذفها مباشرة من الذاكرة لضمان عدم التكرار
if (isset($_SESSION['flash'])): ?>
    <div class="alert alert-<?= htmlspecialchars($_SESSION['flash']['type'], ENT_QUOTES, 'UTF-8'); ?> alert-dismissible fade show text-right" role="alert">
        <?= sanitize($_SESSION['flash']['message']); ?>
        <button type="button" class="close" data-dismiss="close" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php unset($_SESSION['flash']); ?>
<?php endif; ?>