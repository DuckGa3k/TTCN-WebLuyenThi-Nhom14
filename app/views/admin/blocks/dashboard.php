<?php
session_start();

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
    ['label' => 'Đề thi hoạt động',  'value' => '38',    'change' => '▲ 5 đề mới',       'color' => 'gold',  'icon' => '📋'],
    ['label' => 'Lượt thi hôm nay',  'value' => '293',   'change' => '▲ 18% hôm qua',    'color' => 'green', 'icon' => '✅'],
    ['label' => 'Câu hỏi trong kho', 'value' => '12.450','change' => '▲ 340 câu mới',    'color' => 'red',   'icon' => '❓'],
];

$exams = [
    ['name' => 'Toán THPT Quốc gia 2026',       'meta' => '90 phút · 50 câu · 1.204 lượt thi', 'status' => 'active', 'label' => 'Mở'],
    ['name' => 'Tiếng Anh B1 — Đề thử số 3',    'meta' => '60 phút · 40 câu · 876 lượt thi',   'status' => 'active', 'label' => 'Mở'],
    ['name' => 'Vật Lý chuyên đề điện học',      'meta' => '45 phút · 30 câu · nháp',           'status' => 'draft',  'label' => 'Nháp'],
    ['name' => 'Lịch Sử Việt Nam hiện đại',      'meta' => '75 phút · 40 câu · đã đóng',        'status' => 'closed', 'label' => 'Đóng'],
];

$top_students = [
    ['initials' => 'NL', 'name' => 'Nguyễn Lan Anh',     'info' => 'Toán THPT · 4 lần thi',   'score' => '9.8', 'color' => '#fef9c3', 'tcolor' => '#854d0e'],
    ['initials' => 'TH', 'name' => 'Trần Hoàng Minh',    'info' => 'Tiếng Anh B1 · 2 lần thi','score' => '9.5', 'color' => '#dbeafe', 'tcolor' => '#1e40af'],
    ['initials' => 'PD', 'name' => 'Phạm Đức Thịnh',     'info' => 'Vật Lý · 3 lần thi',      'score' => '9.2', 'color' => '#dcfce7', 'tcolor' => '#166534'],
    ['initials' => 'VT', 'name' => 'Vũ Thị Thu Hằng',    'info' => 'Lịch Sử · 1 lần thi',     'score' => '8.9', 'color' => '#fce7f3', 'tcolor' => '#9d174d'],
];

$activities = [
    ['dot' => 'green', 'text' => 'Học viên <strong>Nguyễn Lan Anh</strong> hoàn thành đề Toán THPT — đạt <strong>9.8/10</strong>', 'time' => '2 phút trước'],
    ['dot' => 'blue',  'text' => 'Giáo viên <strong>Lê Văn Khoa</strong> tạo mới 20 câu hỏi môn Hóa học',                          'time' => '15 phút trước'],
    ['dot' => 'gold',  'text' => 'Đề thi <strong>"Tiếng Anh B1 — Đề thử số 4"</strong> đã được xuất bản',                          'time' => '1 giờ trước'],
    ['dot' => 'red',   'text' => 'Phát hiện <strong>3 học viên</strong> thi trùng IP — cần xem xét',                                'time' => '2 giờ trước'],
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard — EduMaster Admin</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

:root {
    --navy:       #0f1b35;
    --navy-mid:   #1a2d56;
    --gold:       #c9a84c;
    --gold-light: #e8c97a;
    --bg:         #f0f0eb;
    --text:       #1a1a2e;
    --muted:      #6b7280;
    --font:       'Be Vietnam Pro', sans-serif;
    --radius:     10px;
}

body { font-family: var(--font); background: var(--bg); min-height: 100vh; }

/* ── TOP BAR ── */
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

/* ── LAYOUT ── */
.dash-layout { display: flex; min-height: calc(100vh - 56px); }

/* ── SIDEBAR ── */
.sidebar {
    width: 210px; flex-shrink: 0;
    background: var(--navy-mid);
    padding: 1.25rem 0;
    position: sticky; top: 56px;
    height: calc(100vh - 56px);
    overflow-y: auto;
}
.sidebar-section {
    font-size: 10px; font-weight: 600;
    letter-spacing: 0.1em; text-transform: uppercase;
    color: rgba(255,255,255,0.3);
    padding: 0 1rem 0.4rem;
    margin-top: 1.25rem;
}
.sidebar-section:first-child { margin-top: 0; }
.nav-item {
    display: flex; align-items: center; gap: 10px;
    padding: 9px 1rem; font-size: 13px;
    color: rgba(255,255,255,0.6);
    cursor: pointer; text-decoration: none;
    transition: all 0.15s;
    border-left: 3px solid transparent;
}
.nav-item:hover { background: rgba(255,255,255,0.06); color: rgba(255,255,255,0.9); }
.nav-item.active {
    background: rgba(201,168,76,0.1);
    color: var(--gold-light);
    border-left-color: var(--gold);
}
.nav-icon { font-size: 15px; width: 20px; text-align: center; }

/* ── MAIN ── */
.main { flex: 1; padding: 1.75rem 1.5rem; overflow-y: auto; }

.page-title {
    font-family: 'Playfair Display', serif;
    font-size: 22px; color: var(--text);
}
.page-sub { font-size: 13px; color: var(--muted); margin-top: 3px 0 1.5rem; }
.mb { margin-bottom: 1.5rem; }

/* ── STAT CARDS ── */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 12px; margin-bottom: 1.5rem;
}
.stat-card {
    background: white; border-radius: var(--radius);
    padding: 1rem 1.1rem;
    border: 1px solid rgba(0,0,0,0.07);
    position: relative; overflow: hidden;
}
.stat-card::before {
    content: ''; position: absolute;
    top: 0; left: 0; right: 0; height: 3px;
}
.stat-card.blue::before  { background: #3b82f6; }
.stat-card.gold::before  { background: var(--gold); }
.stat-card.green::before { background: #059669; }
.stat-card.red::before   { background: #dc2626; }
.stat-label {
    font-size: 11px; color: var(--muted); font-weight: 500;
    text-transform: uppercase; letter-spacing: 0.04em;
}
.stat-value {
    font-size: 26px; font-weight: 700; color: var(--text);
    margin: 4px 0 2px; line-height: 1;
}
.stat-change { font-size: 12px; color: #059669; }
.stat-icon {
    position: absolute; top: 1rem; right: 1rem;
    font-size: 22px; opacity: 0.15;
}

/* ── PANELS ── */
.two-col { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 1.25rem; }
.panel {
    background: white; border-radius: var(--radius);
    border: 1px solid rgba(0,0,0,0.07); overflow: hidden;
}
.panel-header {
    display: flex; align-items: center; justify-content: space-between;
    padding: 0.85rem 1.1rem;
    border-bottom: 1px solid rgba(0,0,0,0.07);
}
.panel-title  { font-size: 14px; font-weight: 600; color: var(--text); }
.panel-action { font-size: 12px; color: #3b82f6; cursor: pointer; text-decoration: none; }
.panel-body   { padding: 0.25rem 1.1rem; }

/* Exam rows */
.exam-row {
    display: flex; align-items: center; justify-content: space-between;
    padding: 10px 0;
    border-bottom: 1px solid rgba(0,0,0,0.05); font-size: 13px;
}
.exam-row:last-child { border-bottom: none; }
.exam-name { font-weight: 500; color: var(--text); }
.exam-meta { font-size: 11px; color: var(--muted); margin-top: 2px; }
.badge {
    padding: 3px 9px; border-radius: 20px;
    font-size: 11px; font-weight: 600; white-space: nowrap;
}
.badge.active { background: #dcfce7; color: #166534; }
.badge.draft  { background: #fef9c3; color: #854d0e; }
.badge.closed { background: #f3f4f6; color: #6b7280; }

/* Top students */
.user-row {
    display: flex; align-items: center; gap: 10px;
    padding: 10px 0;
    border-bottom: 1px solid rgba(0,0,0,0.05); font-size: 13px;
}
.user-row:last-child { border-bottom: none; }
.user-avatar-sm {
    width: 32px; height: 32px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 12px; font-weight: 700; flex-shrink: 0;
}
.user-info { flex: 1; }
.user-name-sm { font-weight: 500; color: var(--text); }
.user-score-sub { font-size: 11px; color: var(--muted); }
.score-val { font-size: 13px; font-weight: 700; color: var(--navy-mid); }

/* Activity */
.activity-item {
    display: flex; gap: 10px; padding: 9px 0;
    border-bottom: 1px solid rgba(0,0,0,0.05); font-size: 13px;
}
.activity-item:last-child { border-bottom: none; }
.activity-dot {
    width: 8px; height: 8px; border-radius: 50%;
    margin-top: 4px; flex-shrink: 0;
}
.dot-blue  { background: #3b82f6; }
.dot-green { background: #059669; }
.dot-gold  { background: var(--gold); }
.dot-red   { background: #dc2626; }
.act-text  { color: var(--text); }
.act-time  { font-size: 11px; color: var(--muted); margin-top: 2px; }

@media (max-width: 900px) {
    .stats-grid { grid-template-columns: repeat(2, 1fr); }
    .two-col    { grid-template-columns: 1fr; }
    .sidebar    { width: 180px; }
}
@media (max-width: 640px) {
    .sidebar    { display: none; }
    .stats-grid { grid-template-columns: repeat(2, 1fr); }
}
</style>
</head>
<body>

<!-- TOP BAR -->
<header class="top-bar">
    <div class="top-brand">
        <div class="logo-icon">📚</div>
        <span class="brand-name">Admin</span>
    </div>
    <div class="top-right">
        <div class="admin-badge">
            <div class="admin-avatar"><?= $initials ?></div>
            <span class="admin-name"><?= $display_name ?></span>
        </div>
        <a href="<?= _WEB_ROOT ?>/admin/login/logout" class="btn-logout">Đăng xuất</a>
    </div>
</header>

<div class="dash-layout">

    <!-- SIDEBAR -->
    <nav class="sidebar">
        <div class="sidebar-section">Tổng quan</div>
        <a href="<?= _WEB_ROOT ?>/admin/dashboard" class="nav-item active"><span class="nav-icon">🏠</span> Dashboard</a>

        <div class="sidebar-section">Quản lý đề thi</div>
        <a href="#" class="nav-item"><span class="nav-icon">📝</span> Ngân hàng câu hỏi</a>
        <a href="#" class="nav-item"><span class="nav-icon">📋</span> Đề thi</a>
        <a href="#" class="nav-item"><span class="nav-icon">🏆</span> Kết quả thi</a>

        <div class="sidebar-section">Người dùng</div>
        <a href="#" class="nav-item"><span class="nav-icon">👥</span> Học viên</a>
        <a href="#" class="nav-item"><span class="nav-icon">🎓</span> Giáo viên</a>

        <div class="sidebar-section">Hệ thống</div>
        <a href="#" class="nav-item"><span class="nav-icon">📊</span> Báo cáo</a>
        <a href="#" class="nav-item"><span class="nav-icon">⚙️</span> Cấu hình</a>
    </nav>

    <!-- MAIN CONTENT -->
    <main class="main">
        <div class="mb">
            <div class="page-title">Bảng điều khiển</div>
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

            <!-- Đề thi gần đây -->
            <div class="panel">
                <div class="panel-header">
                    <span class="panel-title">Đề thi gần đây</span>
                    <a href="#" class="panel-action">Xem tất cả →</a>
                </div>
                <div class="panel-body">
                    <?php foreach ($exams as $e): ?>
                    <div class="exam-row">
                        <div>
                            <div class="exam-name"><?= htmlspecialchars($e['name']) ?></div>
                            <div class="exam-meta"><?= htmlspecialchars($e['meta']) ?></div>
                        </div>
                        <span class="badge <?= $e['status'] ?>"><?= $e['label'] ?></span>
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

</body>
</html>