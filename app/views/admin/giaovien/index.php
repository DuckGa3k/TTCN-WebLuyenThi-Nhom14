<?php
    $display_name = htmlspecialchars($_SESSION['admin_display'] ?? 'Quản trị viên');
    $initials     = mb_strtoupper(mb_substr($display_name, 0, 2, 'UTF-8'), 'UTF-8');
    $this->render('admin/giaovien/add', $data);
    $this->render('admin/giaovien/edit', $data);
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $data['title'] ?? 'Quản lý Giáo viên' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
     <link rel="stylesheet" href="<?= _WEB_ROOT ?>/public/assets/admin/css/admin_global.css">
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
<?php include _DIR_ROOT . '/app/views/admin/blocks/header.php'; ?>
<div class="d-flex">
    <nav class="sidebar">
        <a href="<?= _WEB_ROOT ?>/admin/trangchu" class="nav-item">🏠 Trang chủ</a>
        <div class="px-3 mt-3 mb-2 small text-uppercase text-muted" style="font-size: 10px;">Quản lý đề thi</div>
        <a href="<?= _WEB_ROOT ?>/admin/lophoc" class="nav-item">🏫 Lớp học</a>
        <a href="<?= _WEB_ROOT ?>/admin/chuyende" class="nav-item">📋 Chuyên đề</a>
        <a href="<?= _WEB_ROOT ?>/admin/monhoc" class="nav-item">📚 Môn học</a>
        <div class="px-3 mt-3 mb-2 small text-uppercase text-muted" style="font-size: 10px;">Người dùng</div>
       
        <a href="<?= _WEB_ROOT ?>/admin/hocvien" class="nav-item">👥 Học viên</a>
        <a href="<?= _WEB_ROOT ?>/admin/giaovien" class="nav-item active">🎓 Giáo viên</a>
    </nav>

    <main class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="h4 fw-bold">Quản lý Giáo viên</h2>
            <button class="btn btn-gold shadow-sm" data-bs-toggle="modal" data-bs-target="#addGiaoVienModal">+ Thêm giáo viên</button>
        </div>

        <?php include_once 'app/views/admin/giaovien/filter.php'; ?>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show mb-4 border-0 shadow-sm" role="alert" style="border-radius: 12px;">
                <strong>Lỗi:</strong> <?= htmlspecialchars($_GET['error']) ?>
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
                            <th class="ps-4">Mã giáo viên</th>
                            <th>Họ tên</th>
                            <th>Email</th>
                            <th>Số điện thoại</th>
                            <th>Ngày sinh</th>
                            <th>Giới tính</th>
                            <th>Trạng thái</th>
                            <th class="text-end pe-4">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($data['listGiaoVien'])): ?>
                            <?php foreach ($data['listGiaoVien'] as $giaovien): ?>
                                <tr>
                                    <td class="ps-4 text-muted">#<?= $giaovien['Manguoidung'] ?></td>
                                    <td class="fw-bold"><?= $giaovien['Hoten'] ?></td>
                                    <td><?= $giaovien['Email'] ?></td>
                                    <td><?= $giaovien['SDT'] ?></td>
                                    <td><?= date('d/m/Y', strtotime($giaovien['Ngaysinh'])) ?></td>
                                    <td><?= $giaovien['Gioitinh'] ?></td>
                                    <td>
                                        <?php $isActive = ($giaovien['Trangthai'] === 'Đang hoạt động'); ?>
                                        <form action="<?= _WEB_ROOT ?>/admin/giaovien/toggleStatus/<?= $giaovien['Manguoidung'] ?>" method="POST" class="d-inline">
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
                                            data-id="<?= $giaovien['Manguoidung'] ?>" 
                                            data-hoten="<?= htmlspecialchars($giaovien['Hoten']) ?>" 
                                            data-email="<?= htmlspecialchars($giaovien['Email']) ?>"
                                            data-sdt="<?= htmlspecialchars($giaovien['SDT'] ?? '') ?>"
                                            data-gioitinh="<?= htmlspecialchars($giaovien['Gioitinh'] ?? '') ?>"
                                            data-ngaysinh="<?= htmlspecialchars($giaovien['Ngaysinh'] ?? 'd') ?>"
                                        >
                                            Sửa
                                        </button>
                                        <a href="<?= _WEB_ROOT ?>/admin/giaovien/delete/<?= $giaovien['Manguoidung'] ?>" 
                                           class="btn btn-sm btn-outline-danger ms-2" 
                                           onclick="return confirm('Xóa giáo viên này?')">Xóa</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="6" class="text-center p-4 text-muted">Chưa có giáo viên nào trong hệ thống</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>
<?php include _DIR_ROOT . '/app/views/admin/blocks/footer.php'; ?>
<?php include_once 'app/views/admin/giaovien/edit.php'; ?>
<?php include_once 'app/views/admin/giaovien/add.php'; ?>
<?php include_once 'app/views/admin/giaovien/filter.php'; ?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    $(document).ready(function() {
        $('.edit-btn').click(function() {
            const id = $(this).data('id');
            const hoten = $(this).data('hoten');
            const email = $(this).data('email');
            const sdt = $(this).data('sdt');
            const gioitinh = $(this).data('gioitinh');
            const ngaysinh = $(this).data('ngaysinh');

            $('#editGiaoVienId').val(id);
            $('#editTenGiaoVien').val(hoten);
            $('#editEmail').val(email);
            $('#editSdt').val(sdt);
            $('#editGioiTinh').val(gioitinh);
            $('#editNgaySinh').val(ngaysinh);
            $('#editGiaoVienModal').modal('show');
        });
    });
</script>
</body>
</html>
