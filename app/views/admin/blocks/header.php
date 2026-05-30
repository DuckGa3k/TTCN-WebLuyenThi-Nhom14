<?php
// Lấy thông tin admin nếu chưa có (phòng trường hợp dùng header này ở các trang admin khác)
if (!isset($display_name)) {
    $display_name = htmlspecialchars($_SESSION['admin_display'] ?? 'Quản trị viên');
}
if (!isset($initials)) {
    $initials = mb_strtoupper(mb_substr($display_name, 0, 2, 'UTF-8'), 'UTF-8');
}
?>

<header class="top-bar">
    <div class="top-brand">
        <div class="logo-icon"><i class="fas fa-graduation-cap"></i></div>
        <span class="brand-name">ProEx</span>
    </div>
    <div class="top-right">
        <div class="admin-badge">
            <div class="admin-avatar"><?= $initials ?></div>
            <span class="admin-name"><?= $display_name ?></span>
        </div>
        <a href="<?= _WEB_ROOT ?>/logout" class="btn-logout">Đăng xuất</a>
    </div>
</header>
