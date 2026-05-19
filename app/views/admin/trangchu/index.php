<?php

// Bảo vệ trang — chưa đăng nhập thì về login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ' . _WEB_ROOT . '/admin/login');
    exit;
}

$display_name = htmlspecialchars($_SESSION['admin_display'] ?? 'Quản trị viên');
$role         = $_SESSION['admin_role'] ?? 'admin';
$initials     = mb_strtoupper(mb_substr($display_name, 0, 2, 'UTF-8'), 'UTF-8');

// ==================================================
// TODO: Thay các mảng tĩnh dưới đây bằng truy vấn CSDL thực tế
// Ví dụ: $stats = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
// ==================================================

$stats = [
    ['label' => 'Học viên',          'value' => '4.821', 'change' => '▲ 12% tháng này', 'color' => 'blue',  'icon' => '👥'],
    ['label' => 'Chuyên đề học tập', 'value' => '45',    'change' => '▲ 3 chuyên đề mới', 'color' => 'gold',  'icon' => '📋'],
    ['label' => 'Lượt học hôm nay',  'value' => '293',   'change' => '▲ 18% hôm qua',    'color' => 'green', 'icon' => '✅'],
    ['label' => 'Câu hỏi trong kho', 'value' => '12.450','change' => '▲ 340 câu mới',    'color' => 'red',   'icon' => '❓'],
];

$topics = [
    ['name' => 'Hàm số và Đồ thị',            'meta' => 'Toán học · 150 câu hỏi · 1.204 lượt học', 'status' => 'active', 'label' => 'Mở'],
    ['name' => 'Thì hiện tại hoàn thành',     'meta' => 'Tiếng Anh · 80 câu hỏi · 876 lượt học',   'status' => 'active', 'label' => 'Mở'],
    ['name' => 'Điện xoay chiều',             'meta' => 'Vật Lý · 120 câu hỏi · nháp',             'status' => 'draft',  'label' => 'Nháp'],
    ['name' => 'Việt Nam 1945 - 1975',        'meta' => 'Lịch Sử · 200 câu hỏi · đã đóng',         'status' => 'closed', 'label' => 'Đóng'],
];

$top_students = [
    ['initials' => 'NL', 'name' => 'Nguyễn Lan Anh',     'info' => 'Toán THPT · 4 lượt học',   'score' => '9.8', 'color' => '#fef9c3', 'tcolor' => '#854d0e'],
    ['initials' => 'TH', 'name' => 'Trần Hoàng Minh',    'info' => 'Tiếng Anh B1 · 2 lượt học','score' => '9.5', 'color' => '#dbeafe', 'tcolor' => '#1e40af'],
    ['initials' => 'PD', 'name' => 'Phạm Đức Thịnh',     'info' => 'Vật Lý · 3 lượt học',      'score' => '9.2', 'color' => '#dcfce7', 'tcolor' => '#166534'],
    ['initials' => 'VT', 'name' => 'Vũ Thị Thu Hằng',    'info' => 'Lịch Sử · 1 lượt học',     'score' => '8.9', 'color' => '#fce7f3', 'tcolor' => '#9d174d'],
];

$activities = [
    ['dot' => 'green', 'text' => 'Học viên <strong>Nguyễn Lan Anh</strong> hoàn thành chuyên đề Hàm số — đạt <strong>9.8/10</strong>', 'time' => '2 phút trước'],
    ['dot' => 'blue',  'text' => 'Giáo viên <strong>Lê Văn Khoa</strong> tạo mới 20 câu hỏi môn Hóa học',                          'time' => '15 phút trước'],
    ['dot' => 'gold',  'text' => 'Chuyên đề <strong>"Tiếng Anh B1 — Giao tiếp"</strong> đã được cập nhật',                        'time' => '1 giờ trước'],
    ['dot' => 'red',   'text' => 'Phát hiện <strong>3 học viên</strong> làm bài trùng IP — cần xem xét',                                'time' => '2 giờ trước'],
];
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