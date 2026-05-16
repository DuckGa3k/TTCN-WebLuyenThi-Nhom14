<?php
    // Bao gồm các modal thêm/sửa giáo viên
    $this->render('admin/giaovien/add', $data);
    $this->render('admin/giaovien/edit', $data);
?>  
<!doctype html>
<html lang="vi">    
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?= $data['title'] ?? 'Quản lý Giáo viên' ?></title>
        <link href="<?= _WEB_ROOT ?>/public/css/bootstrap.min.css" rel="stylesheet">
        <link href="<?= _WEB_ROOT ?>/public/css/admin.css" rel="stylesheet">
    </head>
    <body>  
        <div class="container mt-4">
            <h1 class="mb-4"><?= $data['title'] ?? 'Quản lý Giáo viên' ?></h1>
            <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addGiaoVienModal">Thêm giáo viên</button>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tên giáo viên</th>
                        <th>Email</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($data['listGiaoVien'])): ?>
                        <?php foreach ($data['listGiaoVien'] as $giaovien): ?>
                            <tr>
                                <td><?= $giaovien['Manguoidung'] ?></td>
                                <td><?= $giaovien['Hoten'] ?></td>
                                <td><?= $giaovien['Email'] ?></td>
                                <td>
                                    <button class="btn btn-sm btn-warning edit-btn" data-id="<?= $giaovien['Manguoidung'] ?>" data-tengiaovien="<?= htmlspecialchars($giaovien['Hoten']) ?>" data-email="<?= htmlspecialchars($giaovien['Email']) ?>">Sửa</button>
                                    <a href="<?= _WEB_ROOT ?>/admin/giaovien/delete/<?= $giaovien['Manguoidung'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Bạn có chắc muốn xóa giáo viên này?')">Xóa</a>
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
                    const tengiaovien = $(this).data('tengiaovien');
                    const email = $(this).data('email');
                    $('#editGiaoVienId').val(id);
                    $('#editTenGiaoVien').val(tengiaovien);
                    $('#editEmail').val(email);
                    $('#editGiaoVienModal').modal('show');
                });
            });
        </script>
    </body>
</html>
