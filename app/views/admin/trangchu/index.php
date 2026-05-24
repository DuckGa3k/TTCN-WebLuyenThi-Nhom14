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
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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

        <!-- PHÂN TÍCH CHẤT LƯỢNG LỚP HỌC (CHUYỂN TỪ MÔ-ĐUN LỚP HỌC SANG) -->
        <div class="panel mt-4">
            <div class="panel-header d-flex justify-content-between align-items-center">
                <span class="panel-title">📊 Phân tích chất lượng lớp học</span>
                <div style="width: 250px;">
                    <select id="selectLopHocStats" class="form-select form-select-sm">
                        <option value="">-- Chọn lớp học để xem --</option>
                        <?php foreach($listLopHoc as $lh): ?>
                            <option value="<?= $lh['Malop'] ?>"><?= htmlspecialchars($lh['Tenmonhoc'] . ' - ' . $lh['Tenlop']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="panel-body">
                <div id="noClassSelected" class="text-center py-4 text-muted small">
                    Vui lòng chọn một lớp học để xem phổ điểm và tỷ lệ hoàn thành.
                </div>
                <div id="classStatsArea" class="row d-none">
                    <div class="col-md-8">
                        <h6 class="text-center mb-3 small fw-bold">Phổ điểm học viên (0-10)</h6>
                        <div style="height: 250px;">
                            <canvas id="scoreChartDashboard"></canvas>
                        </div>
                    </div>
                    <div class="col-md-4 border-start">
                        <h6 class="text-center mb-3 small fw-bold">Tỷ lệ hoàn thành bài thi</h6>
                        <div style="height: 180px; width: 180px; margin: 0 auto;">
                            <canvas id="completionChartDashboard"></canvas>
                        </div>
                        <div id="completionText" class="text-center mt-2 small text-muted"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- KHU VỰC BIỂU ĐỒ -->
        <div class="two-col mt-4">
            <!-- Lượt thi 7 ngày qua -->
            <div class="panel">
                <div class="panel-header">
                    <span class="panel-title">Lượt thi 7 ngày gần nhất</span>
                    <a href="#" class="panel-action">Chi tiết →</a>
                </div>
                <div class="panel-body">
                    <div style="height: 300px;">
                        <canvas id="activityChart"></canvas>
                    </div>
                </div>
            </div>
            <!-- Phân bố giáo viên-->
             <div class="panel">
                <div class="panel-header">
                    <span class="panel-title">Phân bố giáo viên theo môn</span>
                    <a href="<?= _WEB_ROOT ?>/admin/monhoc" class="panel-action">Quản lý →</a>
                </div>
                <div class="panel-body">
                    <div style="height: 300px;">
                        <canvas id="teacherDistChart"></canvas>
                    </div>
                </div>
            </div>
            
            <!-- Hiệu suất giáo viên -->
            <div class="panel">
                <div class="panel-header">
                    <span class="panel-title">Hiệu suất biên soạn câu hỏi</span>
                    <a href="<?= _WEB_ROOT ?>/admin/giaovien" class="panel-action">Chi tiết →</a>
                </div>
                <div class="panel-body">
                    <div style="height: 300px;">
                        <canvas id="teacherPerfChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Phân bổ câu hỏi -->
            <div class="panel">
                <div class="panel-header">
                    <span class="panel-title">Phân bổ câu hỏi theo môn</span>
                    <a href="<?= _WEB_ROOT ?>/admin/chuyende" class="panel-action">Quản lý →</a>
                </div>
                <div class="panel-body">
                    <div style="height: 300px;">
                        <canvas id="distChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<script>
// Khai báo toàn cục để có thể destroy và vẽ lại khi đổi lớp
let scoreChartInstance = null;
let completionChartInstance = null;

document.addEventListener('DOMContentLoaded', function() {
    // 1. Dữ liệu biểu đồ đường (Lượt thi)
    const activityData = <?= json_encode($charts['activities'] ?? ['labels' => [], 'data' => []]) ?>;
    const ctxActivity = document.getElementById('activityChart').getContext('2d');
    new Chart(ctxActivity, {
        type: 'line',
        data: {
            labels: activityData.labels,
            datasets: [{
                label: 'Số lượt làm bài',
                data: activityData.data,
                borderColor: '#4e73df',
                backgroundColor: 'rgba(78, 115, 223, 0.1)',
                fill: true,
                tension: 0.4,
                pointRadius: 5,
                pointBackgroundColor: '#4e73df'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } }
        }
    });

    // 2. Dữ liệu biểu đồ tròn (Phân bổ câu hỏi)
    const distData = <?= json_encode($charts['distribution'] ?? ['labels' => [], 'data' => []]) ?>;
    const ctxDist = document.getElementById('distChart').getContext('2d');
    new Chart(ctxDist, {
        type: 'doughnut',
        data: {
            labels: distData.labels,
            datasets: [{
                data: distData.data,
                backgroundColor: ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b', '#858796'],
                borderWidth: 0,
                hoverOffset: 10
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { 
                legend: { position: 'bottom', labels: { boxWidth: 12, padding: 15 } } 
            }
        }
    });

    // 3. Dữ liệu biểu đồ cột (Phân bố giáo viên)
    const teacherData = <?= json_encode($charts['teachers'] ?? ['labels' => [], 'data' => []]) ?>;
    const ctxTeacher = document.getElementById('teacherDistChart').getContext('2d');
    new Chart(ctxTeacher, {
        type: 'bar',
        data: {
            labels: teacherData.labels,
            datasets: [{
                label: 'Số giáo viên',
                data: teacherData.data,
                backgroundColor: '#f6c23e',
                borderRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } }
        }
    });
     //Thống kê hiệu suất biên soạn câu hỏi của giáo viên
     const teacherPerfData = <?= json_encode($charts['teacher_performance'] ?? ['labels' => [], 'data' => []]) ?>;
     const ctxTeacherPerf = document.getElementById('teacherPerfChart').getContext('2d');
    new Chart(ctxTeacherPerf, {
        type: 'bar',
        data: {
            labels: teacherPerfData.labels,
            datasets: [{
                label: 'Số câu hỏi đã biên soạn',
                data: teacherPerfData.data,
                backgroundColor: '#1cc88a',
                borderRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } }
        }
    });


    // 4. Xử lý thống kê lớp học qua AJAX (Tính năng mới chuyển sang)
    document.getElementById('selectLopHocStats').addEventListener('change', function() {
        const malop = this.value;
        if(!malop) {
            document.getElementById('noClassSelected').classList.remove('d-none');
            document.getElementById('classStatsArea').classList.add('d-none');
            return;
        }

        fetch(_WEB_ROOT + '/admin/lophoc/getStatistics/' + malop)
            .then(response => response.json())
            .then(response => {
                if (response.status === 'success') {
                    document.getElementById('noClassSelected').classList.add('d-none');
                    document.getElementById('classStatsArea').classList.remove('d-none');
                    renderClassCharts(response.data);
                }
            });
    });

    function renderClassCharts(data) {
        const scoreCtx = document.getElementById('scoreChartDashboard').getContext('2d');
        const completionCtx = document.getElementById('completionChartDashboard').getContext('2d');

        document.getElementById('completionText').innerHTML = 
            `Đã thi: <strong>${data.completion.completed}</strong> / Tổng: ${data.completion.total}`;

        scoreChartInstance = new Chart(scoreCtx, {
            type: 'bar',
            data: {
                labels: data.labels,
                datasets: [{
                    label: 'Số học viên',
                    data: data.scores,
                    backgroundColor: '#4e73df',
                    borderRadius: 4
                }]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
        });

        completionChartInstance = new Chart(completionCtx, {
            type: 'doughnut',
            data: {
                labels: ['Đã thi', 'Chưa thi'],
                datasets: [{
                    data: [data.completion.completed, data.completion.total - data.completion.completed],
                    backgroundColor: ['#1cc88a', '#ea4335'],
                    borderWidth: 0
                }]
            },
            options: { cutout: '75%', plugins: { legend: { position: 'bottom', labels: { boxWidth: 10 } } } }
        });
    }
});
</script>

<!-- FOOTER -->
<?php include _DIR_ROOT . '/app/views/admin/blocks/footer.php'; ?>

</body>
</html>