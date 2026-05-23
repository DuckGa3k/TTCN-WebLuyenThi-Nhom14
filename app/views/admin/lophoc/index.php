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
<?php include _DIR_ROOT . '/app/views/admin/blocks/footer.php'; ?>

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