<?php
    $this->loadView('admin/chuyende/index', $this->data);
    $this->loadView('admin/chuyende/add', $this->data);
    $this->loadView('admin/chuyende/edit', $this->data);

?>  
<!doctype html>
<html lang="vi">    
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?= $data['title'] ?? 'Quản lý chuyên đề' ?></title>
        <link href="<?= _WEB_ROOT ?>/public/css/bootstrap.min.css" rel="stylesheet">
        <link href="<?= _WEB_ROOT ?>/public/css/admin.css" rel="stylesheet">
    </head>
    <body>  
        <div class="container mt-4">
            <h1 class="mb-4"><?= $data['title'] ?? 'Quản lý chuyên đề' ?></h1>
            <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addChuyenDeModal">Thêm chuyên đề</button>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tên chuyên đề</th>
                        <th>Mô tả</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($data['listChuyenDe'])): ?>
                        <?php foreach ($data['listChuyenDe'] as $chuyende): ?>
                            <tr>
                                <td><?= $chuyende['id'] ?></td>
                                <td><?= $chuyende['tenchuyende'] ?></td>
                                <td><?= $chuyende['mota'] ?></td>
                                <td>
                                    <button class="btn btn-sm btn-warning edit-btn" data-id="<?= $chuyende['id'] ?>" data-tenchuyende="<?= htmlspecialchars($chuyende['tenchuyende']) ?>" data-mota="<?= htmlspecialchars($chuyende['mota']) ?>">Sửa</button>
                                    <a href="<?= _WEB_ROOT ?>/admin/chuyende/delete/<?= $chuyende['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Bạn có chắc muốn xóa chuyên đề này?')">Xóa</a>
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
                    const tenchuyende = $(this).data('tenchuyende');
                    const mota = $(this).data('mota');
                    $('#editChuyenDeId').val(id);
                    $('#editTenChuyenDe').val(tenchuyende);
                    $('#editMoTa').val(mota);
                    $('#editChuyenDeModal').modal('show');
                });
            });
        </script>
    </body>
</html>