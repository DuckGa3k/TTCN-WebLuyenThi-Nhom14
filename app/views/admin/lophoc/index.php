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
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Be Vietnam Pro', sans-serif; background-color: #f0f0eb; }
        .top-bar { background: #0f1b35; color: white; padding: 0.5rem 1.5rem; border-bottom: 2px solid #c9a84c; position: sticky; top: 0; z-index: 1000; }
        .admin-avatar { width: 32px; height: 32px; border-radius: 50%; background: linear-gradient(135deg, #c9a84c, #e8c97a); display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 700; color: #0f1b35; }
        .sidebar { width: 210px; background: #1a2d56; min-height: calc(100vh - 56px); padding: 1.25rem 0; position: sticky; top: 56px; }
        .nav-item { padding: 9px 1rem; font-size: 13px; color: rgba(255,255,255,0.6); text-decoration: none; display: flex; align-items: center; gap: 10px; transition: all 0.2s; }
        .nav-item:hover, .nav-item.active { background: rgba(201,168,76,0.1); color: #e8c97a; border-left: 3px solid #c9a84c; }
        .main-content { flex: 1; padding: 2rem; }
        .card { border: none; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .table thead { background-color: #f8f9fa; }
        .table th { font-weight: 600; font-size: 13px; text-transform: uppercase; color: #6b7280; border-top: none; }
        .btn-gold { background-color: #c9a84c; color: white; }
        .btn-gold:hover { background-color: #b0913b; color: white; }
        .badge-active { background-color: #dcfce7 !important; color: #166534 !important; padding: 5px 12px; border-radius: 6px; }
        .badge-inactive { background-color: #fee2e2 !important; color: #991b1b !important; padding: 5px 12px; border-radius: 6px; }
    </style>
</head>
<body>

<header class="top-bar d-flex justify-content-between align-items-center">
    <div class="fw-bold text-warning">📚 PROEX ADMIN</div>
    <div class="d-flex align-items-center gap-3">
        <div class="admin-avatar"><?= $initials ?></div>
        <span class="small"><?= $display_name ?></span>
        <a href="<?= _WEB_ROOT ?>/logout" class="btn btn-outline-light btn-sm">Đăng xuất</a>
    </div>
</header>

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
                                            data-id="<?= $lophoc['Malop'] ?>" 
                                            data-tenlop="<?= htmlspecialchars($lophoc['Tenlop']) ?>"
                                            data-mota="<?= htmlspecialchars($lophoc['Mota'] ?? '') ?>"
                                            data-trangthai="<?= htmlspecialchars(trim($lophoc['Trangthai'] ?? '')) ?>"
                                            data-mamonhoc="<?= $lophoc['Mamonhoc'] ?>"
                                            data-magiaovien="<?= $lophoc['Magiaovien'] ?? '' ?>"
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
    </main>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    $(document).ready(function() {
        $('.edit-btn').click(function() {
            const id = $(this).data('id');
            const tenlop = $(this).data('tenlop');
            const mota = $(this).data('mota');
            let trangthai = $(this).data('trangthai') ? $(this).data('trangthai').toString().trim() : 'Đang hoạt động';
            const mamonhoc = $(this).data('mamonhoc');
            const magiaovien = $(this).data('magiaovien');
            const studentIds = $(this).data('students') ? $(this).data('students').toString().split(',') : [];

            // Nếu trạng thái lấy ra bị rỗng hoặc lỗi, ép nó về giá trị mặc định để hiển thị chuẩn
            if (!trangthai || trangthai.trim() === "") {
                trangthai = 'Đang hoạt động';
            }

            $('#editLopHocId').val(id);
            $('#editTenLopHoc').val(tenlop);
            $('#editMota').val(mota);
            $('#editTrangThai').val(trangthai);
            $('#editMonHoc').val(mamonhoc);
            $('#editGiangVien').val(magiaovien);

            // Check các học viên thuộc lớp
            $('.student-checkbox').prop('checked', false);
            studentIds.forEach(id => {
                $(`#edit_hv_${id}`).prop('checked', true);
            });

            $('#editLopHocModal').modal('show');
        });
    });
</script>
</body>
</html>