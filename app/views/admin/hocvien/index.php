<div>   
<?php
    $this->render('admin/hocvien/add', $data);
    $this->render('admin/hocvien/edit', $data);
?>  
<!doctype html>
<html lang="vi">    
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?= $data['title'] ?? 'Quản lý học viên' ?></title>
        <link href="<?= _WEB_ROOT ?>/public/css/bootstrap.min.css" rel="stylesheet">
        <link href="<?= _WEB_ROOT ?>/public/css/admin.css" rel="stylesheet">
    </head>
    <body>  
        <div class="container mt-4">
            <h1 class="mb-4"><?= $data['title'] ?? 'Quản lý học viên' ?></h1>
            <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addHocVienModal">Thêm học viên</button>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tên học viên</th>
                        <th>Email</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($data['listHocVien'])): ?>
                        <?php foreach ($data['listHocVien'] as $hocvien): ?>
                            <tr>
                                <td><?= $hocvien['Manguoidung'] ?></td>
                                <td><?= $hocvien['Hoten'] ?></td>
                                <td><?= $hocvien['Email'] ?></td>
                                <td>
                                    <button class="btn btn-sm btn-warning edit-btn" data-id="<?= $hocvien['Manguoidung'] ?>" data-hoten="<?= htmlspecialchars($hocvien['Hoten']) ?>" data-email="<?= htmlspecialchars($hocvien['Email']) ?>">Sửa</button>
                                    <a href="<?= _WEB_ROOT ?>/admin/hocvien/delete/<?= $hocvien['Manguoidung'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Bạn có chắc muốn xóa học viên này?')">Xóa</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <script src="<?= _WEB_ROOT ?>/public/js/bootstrap.bundle.min.js"></script>
        <script>
            $(document).ready(function() {
                $('.edit-btn').click(function() {
                    const id = $(this).data('id');
                    const hoten = $(this).data('hoten');
                    const email = $(this).data('email');
                    $('#editHocVienId').val(id);
                    $('#editTenHocVien').val(hoten);
                    $('#editEmail').val(email);
                    $('#editHocVienModal').modal('show');
                });
            });
        </script>
</div>