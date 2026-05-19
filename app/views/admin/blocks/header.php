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
        <div class="logo-icon">🎓</div>
        <span class="brand-name">PROEX ADMIN</span>
    </div>
    <div class="top-right">
        <div class="admin-badge">
            <div class="admin-avatar"><?= $initials ?></div>
            <span class="admin-name"><?= $display_name ?></span>
        </div>
        <a href="<?= _WEB_ROOT ?>/logout" class="btn-logout">Đăng xuất</a>
    </div>
</header>

<style>
.top-bar {
    background: var(--navy);
    display: flex; align-items: center; justify-content: space-between;
    padding: 0 1.5rem;
    height: 56px;
    border-bottom: 2px solid var(--gold);
    position: sticky; top: 0; z-index: 100;
}
.top-brand { display: flex; align-items: center; gap: 10px; }
.logo-icon {
    width: 32px; height: 32px;
    background: linear-gradient(135deg, var(--gold), var(--gold-light));
    border-radius: 7px;
    display: flex; align-items: center; justify-content: center;
    font-size: 15px;
}
.brand-name {
    font-family: 'Playfair Display', serif;
    font-size: 16px; color: var(--gold-light);
}
.top-right { display: flex; align-items: center; gap: 1rem; }
.admin-badge { display: flex; align-items: center; gap: 8px; }
.admin-avatar {
    width: 32px; height: 32px; border-radius: 50%;
    background: linear-gradient(135deg, var(--gold), var(--gold-light));
    display: flex; align-items: center; justify-content: center;
    font-size: 12px; font-weight: 700; color: var(--navy);
}
.admin-name { font-size: 13px; color: rgba(255,255,255,0.8); font-weight: 500; }
.btn-logout {
    background: rgba(255,255,255,0.08);
    border: 1px solid rgba(255,255,255,0.2);
    border-radius: 6px; padding: 5px 14px;
    font-size: 12px; color: rgba(255,255,255,0.7);
    cursor: pointer; font-family: var(--font);
    text-decoration: none; transition: background 0.2s;
}
.btn-logout:hover { background: rgba(255,255,255,0.15); }
</style>