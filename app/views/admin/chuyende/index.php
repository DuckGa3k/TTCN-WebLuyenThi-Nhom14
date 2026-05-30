<?php
$display_name = $_SESSION['admin_display'] ?? 'Admin';
$this->render('admin/chuyende/add', $data);
$this->render('admin/chuyende/edit', $data);
?>
<!doctype html>
<html lang="en">
    <head>  
     <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $data['title'] ?? 'Quản lý chuyên đề' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
     <link rel="stylesheet" href="<?= _WEB_ROOT ?>/public/assets/admin/css/admin_global.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="<?= _WEB_ROOT ?>/public/assets/admin/css/admin-logo.css">
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
<?php include _DIR_ROOT . '/app/views/admin/blocks/header.php'; ?>
<div class="d-flex">
    <nav class="sidebar">
        <a href="<?= _WEB_ROOT ?>/admin/trangchu" class="nav-item">🏠 Trang chủ</a>
        <div class="px-3 mt-3 mb-2 small text-uppercase text-muted" style="font-size: 10px;">Quản lý chuyên môn</div>
        <a href="<?= _WEB_ROOT ?>/admin/lophoc" class="nav-item">🏫 Lớp học</a>
        <a href="<?= _WEB_ROOT ?>/admin/chuyende" class="nav-item active">📋 Chuyên đề</a>
        <a href="<?= _WEB_ROOT ?>/admin/monhoc" class="nav-item">📚 Môn học</a>
        <div class="px-3 mt-3 mb-2 small text-uppercase text-muted" style="font-size: 10px;">Người dùng</div>
        <a href="<?= _WEB_ROOT ?>/admin/hocvien" class="nav-item">👥 Học viên</a>
        <a href="<?= _WEB_ROOT ?>/admin/giaovien" class="nav-item">🎓 Giáo viên</a>
    </nav>

    <main class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="h4 fw-bold">Quản lý Chuyên đề</h2>
            <button class="btn btn-gold shadow-sm" data-bs-toggle="modal" data-bs-target="#addChuyenDeModal">+ Thêm chuyên đề</button>
        </div>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show mb-4 border-0 shadow-sm" role="alert" style="border-radius: 12px;">
                <i class="fas fa-exclamation-circle me-2"></i> <?= htmlspecialchars($_GET['error']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show mb-4 border-0 shadow-sm" role="alert" style="border-radius: 12px;">
                <i class="bi bi-check-circle-fill me-2"></i><strong>Thành công:</strong> <?= htmlspecialchars($_GET['success']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>


        <div class="card">
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Mã chuyên đề</th>
                            <th>Tên chuyên đề</th>
                            <th>Thuộc môn học</th>
                            <th>Trình độ học vấn</th>
                            <th class="text-end pe-4">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($data['listChuyenDe'])): ?>
                            <?php foreach ($data['listChuyenDe'] as $chuyende): ?>
                                <tr>
                                    <td class="ps-4 text-muted">#<?= $chuyende['Machuyende'] ?></td>
                                    <td class="fw-bold"><?= htmlspecialchars($chuyende['Tenchuyende']) ?></td>
                                    <td><span class="badge bg-info text-dark"><?= htmlspecialchars($chuyende['Tenmonhoc']) ?></span></td>
                                    <td><span class="badge bg-secondary text-white"><?= htmlspecialchars($chuyende['Tentrinhdo']) ?></span></td>
                                    <td class="text-end pe-4">
                                        <button class="btn btn-sm btn-light border edit-btn" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#editChuyenDeModal"
                                            data-id="<?= $chuyende['Machuyende'] ?>" 
                                            data-ten="<?= htmlspecialchars($chuyende['Tenchuyende']) ?>"
                                            data-monhoc="<?= $chuyende['Mamonhoc'] ?>">
                                            Sửa
                                        </button>
                                        <a href="<?= _WEB_ROOT ?>/admin/chuyende/delete/<?= $chuyende['Machuyende'] ?>" 
                                           class="btn btn-sm btn-outline-danger ms-2" 
                                           onclick="return confirm('Xóa chuyên đề này? Thao tác này không thể hoàn tác.')">Xóa</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="4" class="text-center p-4 text-muted">Chưa có chuyên đề nào trong hệ thống</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= _WEB_ROOT ?>/public/assets/admin/js/chuyende.js"></script>
</body>
</html>


 