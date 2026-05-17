<div id="addLopHocModal" class="modal fade" tabindex="-1" aria-labelledby="addLopHocModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?php echo _WEB_ROOT; ?>/admin/lophoc/add" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title" id="addLopHocModalLabel">Thêm lớp học</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="tenLopHoc" class="form-label">Tên lớp học</label>
                        <input type="text" class="form-control" id="tenLopHoc" name="Tenlop" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Môn học</label>
                        <select class="form-select" name="Mamonhoc" required>
                            <option value="">-- Chọn môn học --</option>
                            <?php foreach ($listMonHoc as $monhoc): ?>
                                <option value="<?= $monhoc['Mamonhoc'] ?>"><?= $monhoc['Tenmonhoc'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="mota" class="form-label">Mô tả</label>
                        <textarea class="form-control" id="mota" name="mota"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="trangthai" class="form-label">Trạng thái</label>
                        <select class="form-select" id="trangthai" name="trangthai">
                            <option value="Đang hoạt động">Đang hoạt động</option>
                            <option value="Dừng hoạt động">Dừng hoạt động</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary">Thêm lớp học</button>
                </div>
            </form>
        </div>
    </div>
</div>