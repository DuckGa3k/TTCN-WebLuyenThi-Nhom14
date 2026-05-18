<?php
    $display_name = htmlspecialchars($_SESSION['admin_display'] ?? 'Quản trị viên');
    $initials     = mb_strtoupper(mb_substr($display_name, 0, 2, 'UTF-8'), 'UTF-8');
    $this->render('admin/hocvien/add', $data);
    $this->render('admin/hocvien/edit', $data);
    $this->render('admin/hocvien/import', $data);
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $data['title'] ?? 'Quản lý Học viên' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Be Vietnam Pro', sans-serif; background-color: #f0f0eb; }
        .top-bar { background: #0f1b35; color: white; padding: 0.5rem 1.5rem; border-bottom: 2px solid #c9a84c; }
        .admin-avatar { width: 32px; height: 32px; border-radius: 50%; background: linear-gradient(135deg, #c9a84c, #e8c97a); display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 700; color: #0f1b35; }
        .sidebar { width: 210px; background: #1a2d56; min-height: calc(100vh - 56px); padding: 1.25rem 0; }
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
        <div class="px-3 mt-3 mb-2 small text-uppercase text-muted" style="font-size: 10px;">Quản lý chuyên đề</div>
        <a href="<?= _WEB_ROOT ?>/admin/lophoc" class="nav-item">🏫 Lớp học</a>
        <a href="<?= _WEB_ROOT ?>/admin/chuyende" class="nav-item">📋 Chuyên đề</a>
        <a href="<?= _WEB_ROOT ?>/admin/monhoc" class="nav-item">📚 Môn học</a>
        <div class="px-3 mt-3 mb-2 small text-uppercase text-muted" style="font-size: 10px;">Người dùng</div>
       
        <a href="<?= _WEB_ROOT ?>/admin/hocvien" class="nav-item active">👥 Học viên</a>
        <a href="<?= _WEB_ROOT ?>/admin/giaovien" class="nav-item">🎓 Giáo viên</a>
    </nav>

    <main class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="h4 fw-bold">Quản lý Học viên</h2>
            <button class="btn btn-gold shadow-sm" data-bs-toggle="modal" data-bs-target="#addHocVienModal">+ Thêm học viên</button>
            <button class="btn btn-outline-secondary shadow-sm" data-bs-toggle="modal" data-bs-target="#importHocVienModal">Nhập từ Excel</button>
        </div>

        <?php include_once 'app/views/admin/hocvien/filter.php'; ?>
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show mb-4 border-0 shadow-sm" role="alert" style="border-radius: 12px;">
                <strong>Lỗi:</strong> <?= htmlspecialchars($_GET['error']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show mb-4 border-0 shadow-sm" role="alert" style="border-radius: 12px;">
                <strong>Thành công:</strong> <?= htmlspecialchars($_GET['success']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">ID</th>
                            <th>Họ tên</th>
                            <th>Email</th>
                            <th>Số điện thoại</th>
                            <th>Lớp học</th>
                            <th>Giới tính</th>
                            <th>Ngày sinh</th>
                            <th>Trạng thái</th>
                            
                            <th class="text-end pe-4">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($data['listHocVien'])): ?>
                            <?php foreach ($data['listHocVien'] as $hocvien): ?>
                                <tr>
                                    <td class="ps-4 text-muted">#<?= $hocvien['Manguoidung'] ?></td>
                                    <td class="fw-bold"><?= $hocvien['Hoten'] ?></td>
                                    <td><?= $hocvien['Email'] ?></td>
                                    <td><?= $hocvien['SDT'] ?></td>
                                    <td><?= $hocvien['Tenlop'] ?? '<span class="text-muted">Chưa gán lớp</span>' ?></td>
                                    <td><?= !empty($hocvien['Gioitinh']) ? htmlspecialchars($hocvien['Gioitinh']) : '<span class="text-muted">Chưa cập nhật</span>' ?></td>
                                    <td><?= !empty($hocvien['Ngaysinh']) ? date('d/m/Y', strtotime($hocvien['Ngaysinh'])) : '<span class="text-muted">Chưa cập nhật</span>' ?></td>
                                    <td>
                                        <?php $isActive = ($hocvien['Trangthai'] === 'Đang hoạt động'); ?>
                                        <form action="<?= _WEB_ROOT ?>/admin/hocvien/toggleStatus/<?= $hocvien['Manguoidung'] ?>" method="POST" class="d-inline">
                                            <input type="hidden" name="status" value="<?= $isActive ? 'Khóa' : 'Đang hoạt động' ?>">
                                            <button type="submit" class="border-0 bg-transparent p-0">
                                                <span class="badge <?= $isActive ? 'badge-active' : 'badge-inactive' ?>" style="cursor: pointer;" title="Nhấn để đổi trạng thái">
                                                    <?= $isActive ? 'Đang hoạt động' : 'Dừng hoạt động' ?>
                                                </span>
                                            </button>
                                        </form>
                                    </td>
                                    <td class="text-end pe-4">
                                        <button class="btn btn-sm btn-light border edit-btn"
                                            data-id="<?= $hocvien['Manguoidung'] ?>" 
                                            data-hoten="<?= htmlspecialchars($hocvien['Hoten']) ?>" 
                                            data-email="<?= htmlspecialchars($hocvien['Email']) ?>"
                                            data-sdt="<?= htmlspecialchars($hocvien['SDT'] ?? '') ?>"
                                            data-gioitinh="<?= htmlspecialchars($hocvien['Gioitinh'] ?? '') ?>"
                                            data-ngaysinh="<?= htmlspecialchars($hocvien['Ngaysinh'] ?? '') ?>"
                                            data-classes="<?= htmlspecialchars($hocvien['ClassIds'] ?? '') ?>"
                                        >
                                            Sửa
                                        </button>
                                        <a href="<?= _WEB_ROOT ?>/admin/hocvien/delete/<?= $hocvien['Manguoidung'] ?>" 
                                           class="btn btn-sm btn-outline-danger ms-2" 
                                           onclick="return confirm('Xóa học viên này?')">Xóa</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="9" class="text-center p-4 text-muted">Chưa có học viên nào trong hệ thống</td></tr>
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
            const hoten = $(this).data('hoten');
            const email = $(this).data('email');
            const sdt = $(this).data('sdt');
            const ngaysinh = $(this).data('ngaysinh');
            const gioitinh = $(this).data('gioitinh');
            const classIds = $(this).data('classes') ? $(this).data('classes').toString().split(',') : [];

            $('#editHocVienId').val(id);
            $('#editHoTen').val(hoten);
            $('#editEmail').val(email);
            $('#editSdt').val(sdt);
            $('#editNgaySinh').val(ngaysinh);
            $('#editGioiTinh').val(gioitinh);
            
            $('.edit-class-checkbox').prop('checked', false);
            classIds.forEach(cid => {
                $(`#edit_lop_${cid}`).prop('checked', true);
            });

            $('#editHocVienModal').modal('show');
        });
    });
</script>
</body>
</html>
