<?php
    $display_name = htmlspecialchars($_SESSION['admin_display'] ?? 'Quản trị viên');
    $initials     = mb_strtoupper(mb_substr($display_name, 0, 2, 'UTF-8'), 'UTF-8');
    $this->render('admin/lophoc/add', $data);
    $this->render('admin/lophoc/edit', $data);
?>
<!doctype html>
<html lang="vi">    
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $data['title'] ?? 'Quản lý Lớp học' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
     <link rel="stylesheet" href="<?= _WEB_ROOT ?>/public/assets/admin/css/admin_global.css">
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Nạp Chart.js để vẽ biểu đồ thống kê -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<?php include _DIR_ROOT . '/app/views/admin/blocks/header.php'; ?>

<div class="d-flex">
    <nav class="sidebar">
        <a href="<?= _WEB_ROOT ?>/admin/trangchu" class="nav-item">🏠 Trang chủ</a>
        <div class="px-3 mt-3 mb-2 small text-uppercase text-muted" style="font-size: 10px;">Quản lý chuyên môn</div>
        <a href="<?= _WEB_ROOT ?>/admin/lophoc" class="nav-item active">🏫 Lớp học</a>
        <a href="<?= _WEB_ROOT ?>/admin/chuyende" class="nav-item">📋 Chuyên đề</a>
        <a href="<?= _WEB_ROOT ?>/admin/monhoc" class="nav-item">📚 Môn học</a>
        <div class="px-3 mt-3 mb-2 small text-uppercase text-muted" style="font-size: 10px;">Người dùng</div>
        <a href="<?= _WEB_ROOT ?>/admin/hocvien" class="nav-item">👥 Học viên</a>
        <a href="<?= _WEB_ROOT ?>/admin/giaovien" class="nav-item">🎓 Giáo viên</a>
    </nav>

    <main class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="h4 fw-bold">Quản lý Lớp học</h2>
            <button class="btn btn-gold shadow-sm" data-bs-toggle="modal" data-bs-target="#addLopHocModal">+ Thêm lớp học</button>
        </div>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show mb-4 border-0 shadow-sm" role="alert" style="border-radius: 12px;">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= htmlspecialchars($_GET['error']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show mb-4 border-0 shadow-sm" role="alert" style="border-radius: 12px;">
                <i class="bi bi-check-circle-fill me-2"></i><strong>Thành công:</strong> <?= htmlspecialchars($_GET['success']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Mã lớp</th>
                            <th>Tên lớp học</th>
                            <th>Mô tả</th>
                            <th>Thuộc môn học</th>
                            <th>Giáo viên</th>
                            <th>Trạng thái</th>
                            <th class="text-end pe-4">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($data['listLopHoc'])): ?>
                            <?php foreach ($data['listLopHoc'] as $lophoc): ?>
                                <tr>
                                    <td class="ps-4 text-muted">#<?= $lophoc['Malop'] ?></td>
                                    <td class="fw-bold"><?= htmlspecialchars($lophoc['Tenlop']) ?></td>
                                    <td class="small text-muted"><?= htmlspecialchars($lophoc['Mota']) ?></td>
                                    <td class="text-muted">
                                        <span class="badge bg-info text-dark"><?= htmlspecialchars($lophoc['Tenmonhoc']) ?></span>
                                    </td>
                                    <td class="text-muted">
                                        <span class="badge bg-secondary text-white"><?= htmlspecialchars($lophoc['TenGiaoVien'] ?? 'Chưa phân công') ?></span>
                                    </td>
                                    <td>
                                        <?php 
                                            $status = $lophoc['Trangthai'] ?? '';
                                            $isActive = (mb_stripos($status, 'Đang') !== false);
                                            
                                        ?>
                                        <a href="<?= _WEB_ROOT ?>/admin/lophoc/status/<?= $lophoc['Malop'] ?>" class="text-decoration-none">
                                            <span class="badge <?= $isActive ? 'badge-active' : 'badge-inactive' ?>" style="cursor: pointer;" title="Nhấn để đổi trạng thái">
                                                <?= $isActive ? 'Đang hoạt động' : 'Dừng hoạt động' ?>
                                            </span>
                                        </a>
                                    </td>
                                    <td class="text-end pe-4">
                                        <button class="btn btn-sm btn-light border edit-btn"
                                            data-bs-toggle="modal" 
                                            data-bs-target="#editLopHocModal"
                                            data-id="<?= $lophoc['Malop'] ?>" 
                                            data-ten="<?= htmlspecialchars($lophoc['Tenlop']) ?>"
                                            data-mota="<?= htmlspecialchars($lophoc['Mota'] ?? '') ?>"
                                            data-status="<?= htmlspecialchars(trim($lophoc['Trangthai'] ?? 'Đang hoạt động')) ?>"
                                            data-monhoc="<?= $lophoc['Mamonhoc'] ?>"
                                            data-giaovien="<?= $lophoc['Magiaovien'] ?? '' ?>"
                                            data-students="<?= htmlspecialchars($lophoc['StudentIds'] ?? '') ?>">
                                            Sửa
                                        </button>
                                        <a href="<?= _WEB_ROOT ?>/admin/lophoc/delete/<?= $lophoc['Malop'] ?>" 
                                           class="btn btn-sm btn-outline-danger ms-2" 
                                           onclick="return confirm('Xóa lớp học này?')">Xóa</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="7" class="text-center p-4 text-muted">Chưa có lớp học nào trong hệ thống</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="d-flex justify-content-end mt-3">
            <?php if (isset($data['totalPages']) && $data['totalPages'] > 1): ?>
                <nav>
                    <ul class="pagination">
                        <?php for ($i = 1; $i <= $data['totalPages']; $i++): ?>
                            <li class="page-item <?= ($i == ($data['currentPage'] ?? 1)) ? 'active' : '' ?>">
                                <a class="page-link" href="<?= _WEB_ROOT ?>/admin/lophoc?page=<?= $i ?>&perPage=<?= $data['perPage'] ?? 10 ?>"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
            <?php endif; ?>
        </div>     

        <div class="panel mt-5">
            <div class="panel-header">
                <span class="panel-title">Hoạt động gần đây</span>
                <a href="#" class="panel-action">Xem tất cả →</a>
            </div>
            <div class="panel-body">
                <?php if (!empty($data['activities'])): ?>
                    <?php foreach ($data['activities'] as $act): ?>
                    <div class="activity-item">
                        <div class="activity-dot dot-<?= $act['dot'] ?>"></div>
                        <div>
                            <div class="act-text"><?= $act['text'] ?></div>
                            <div class="act-time"><?= $act['time'] ?></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-muted small">Chưa có hoạt động nào gần đây.</p>
                <?php endif; ?>
            </div>
        </div>

    </main>
</div>

<!-- Modal Thống kê Lớp học -->
<div class="modal fade" id="statsLopHocModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Thống kê lớp: <span id="statsClassName"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="statsLoading" class="text-center py-5">
                    <div class="spinner-border text-warning" role="status"></div>
                    <p class="mt-2 text-muted">Đang phân tích dữ liệu...</p>
                </div>
                <div id="statsContent" class="d-none">
                <div class="row">
                    <div class="col-md-7">
                        <h6 class="text-center mb-3">Phổ điểm học viên (0-10)</h6>
                        <canvas id="scoreChart"></canvas>
                    </div>
                    <div class="col-md-5">
                        <h6 class="text-center mb-3">Tỷ lệ hoàn thành thi</h6>
                        <div style="max-width: 250px; margin: 0 auto;">
                            <canvas id="completionChart"></canvas>
                        </div>
                        <div class="text-center mt-3">
                            <div class="small text-muted">Tổng học viên: <span id="totalStudents">0</span></div>
                            <div class="small text-success">Đã hoàn thành: <span id="completedStudents">0</span></div>
                        </div>
                    </div>
                </div>
                
                <div class="row mt-4">
                    <div class="col-12 border-top pt-3">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold mb-0">Danh sách kết quả học tập</h6>
                            <button id="btnExportStats" class="btn btn-sm btn-success">
                                <i class="bi bi-download me-1"></i> Xuất kết quả (.csv)
                            </button>
                        </div>
                        <div class="table-responsive" style="max-height: 250px;">
                            <table class="table table-sm table-hover align-middle border">
                                <thead class="table-light sticky-top">
                                    <tr>
                                        <th>Học viên</th>
                                        <th>Email</th>
                                        <th class="text-center">Trạng thái</th>
                                        <th class="text-center">Điểm cao nhất</th>
                                    </tr>
                                </thead>
                                <tbody id="studentStatsTableBody"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include _DIR_ROOT . '/app/views/admin/blocks/footer.php'; ?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    // Khai báo biến global để file lophoc.js có thể sử dụng
    const _WEB_ROOT = '<?= _WEB_ROOT ?>';
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= _WEB_ROOT ?>/public/assets/admin/js/lophoc.js"></script>
</body>
</html>