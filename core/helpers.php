<?php
// تنظيف مدخلات العرض للحماية من ثغرات XSS
function sanitize(string $data): string {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

// تنظيف وتدقيق البيانات المدخلة في النماذج
function sanitize_input($data) {
    return filter_var(trim($data), FILTER_DEFAULT);
}

// التوجيه السريع
function redirect($page, $action = "") {
    $url = BASE_URL . "index.php?page=" . $page;
    if (!empty($action)) {
        $url .= "&action=" . $action;
    }
    header("Location: " . $url);
    exit();
}

// تعيين الرسائل السريعة الفورية الفلاشية
function set_flash(string $type, string $message): void {
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function formatDate(string $date): string {
    return date('M d, Y', strtotime($date));
}

function formatTime(string $time): string {
    return date('h:i A', strtotime($time));
}

function getStatusBadgeColor(string $status): string {
    $status = strtolower($status);
    $colors = [
        'pending'   => 'warning',
        'confirmed' => 'info',
        'completed' => 'success',
        'cancelled' => 'danger'
    ];
    return $colors[$status] ?? 'secondary';
}