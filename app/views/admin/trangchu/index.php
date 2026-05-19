<?php

// Bảo vệ trang — chưa đăng nhập thì về login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ' . _WEB_ROOT . '/admin/login');
    exit;
}

$display_name = htmlspecialchars($_SESSION['admin_display'] ?? 'Quản trị viên');
$role         = $_SESSION['admin_role'] ?? 'admin';
$initials     = mb_strtoupper(mb_substr($display_name, 0, 2, 'UTF-8'), 'UTF-8');
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Proex Admin</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= _WEB_ROOT ?>/public/assets/admin/css/admin_global.css">
</head>
<body>

<!-- TOP BAR -->
<?php include _DIR_ROOT . '/app/views/admin/blocks/header.php'; ?>

<div class="dash-layout">

    <!-- SIDEBAR -->
    <nav class="sidebar">
        <div class="sidebar-section">Tổng quan</div>
        <a href="<?= _WEB_ROOT ?>/admin/trangchu" class="nav-item active"><span class="nav-icon">🏠</span> Trang chủ</a>

        <div class="sidebar-section">Quản lý học tập</div>
        <a href="<?= _WEB_ROOT ?>/admin/lophoc" class="nav-item"><span class="nav-icon">🏫</span> Lớp học</a>
        <a href="<?= _WEB_ROOT ?>/admin/chuyende" class="nav-item"><span class="nav-icon">📋</span> Chuyên đề</a>
        <a href="<?= _WEB_ROOT ?>/admin/monhoc" class="nav-item"><span class="nav-icon">📚</span> Môn học</a>

        <div class="sidebar-section">Người dùng</div>
        <a href="<?= _WEB_ROOT ?>/admin/hocvien" class="nav-item"><span class="nav-icon">👥</span> Học viên</a>
        <a href="<?= _WEB_ROOT ?>/admin/giaovien" class="nav-item"><span class="nav-icon">🎓</span> Giáo viên</a>

    </nav>

    <!-- MAIN CONTENT -->
    <main class="main">
        <div class="mb">
            <div class="page-title">Trang chủ</div>
            <div class="page-sub">Tổng quan hoạt động — <?= date('d/m/Y') ?></div>
        </div>

        <!-- STATS -->
        <div class="stats-grid">
            <?php foreach ($stats as $s): ?>
            <div class="stat-card <?= $s['color'] ?>">
                <div class="stat-label"><?= $s['label'] ?></div>
                <div class="stat-value"><?= $s['value'] ?></div>
                <div class="stat-change"><?= $s['change'] ?></div>
                <div class="stat-icon"><?= $s['icon'] ?></div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- TWO COLS -->
        <div class="two-col">

            <!-- Chuyên đề gần đây -->
            <div class="panel">
                <div class="panel-header">
                    <span class="panel-title">Chuyên đề mới nhất</span>
                    <a href="#" class="panel-action">Xem tất cả →</a>
                </div>
                <div class="panel-body">
                    <?php foreach ($topics as $t): ?>
                    <div class="exam-row">
                        <div>
                            <div class="exam-name"><?= htmlspecialchars($t['name']) ?></div>
                            <div class="exam-meta"><?= htmlspecialchars($t['meta']) ?></div>
                        </div>
                        <span class="badge <?= $t['status'] ?>"><?= $t['label'] ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Bảng xếp hạng -->
            <div class="panel">
                <div class="panel-header">
                    <span class="panel-title">Bảng xếp hạng hôm nay</span>
                    <a href="#" class="panel-action">Chi tiết →</a>
                </div>
                <div class="panel-body">
                    <?php foreach ($top_students as $u): ?>
                    <div class="user-row">
                        <div class="user-avatar-sm" style="background:<?= $u['color'] ?>;color:<?= $u['tcolor'] ?>;">
                            <?= $u['initials'] ?>
                        </div>
                        <div class="user-info">
                            <div class="user-name-sm"><?= htmlspecialchars($u['name']) ?></div>
                            <div class="user-score-sub"><?= htmlspecialchars($u['info']) ?></div>
                        </div>
                        <span class="score-val"><?= $u['score'] ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

        </div>

        <!-- Hoạt động gần đây -->
        <div class="panel">
            <div class="panel-header">
                <span class="panel-title">Hoạt động gần đây</span>
                <a href="#" class="panel-action">Xem log →</a>
            </div>
            <div class="panel-body">
                <?php foreach ($activities as $a): ?>
                <div class="activity-item">
                    <div class="activity-dot dot-<?= $a['dot'] ?>"></div>
                    <div>
                        <div class="act-text"><?= $a['text'] ?></div>
                        <div class="act-time"><?= $a['time'] ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

    </main>
</div>

<!-- FOOTER -->
<?php include _DIR_ROOT . '/app/views/admin/blocks/footer.php'; ?>

</body>
</html>