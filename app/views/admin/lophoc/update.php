<div id="editLopHocModal" class="modal fade" tabindex="-1" aria-labelledby="editLopHocModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?php echo _WEB_ROOT; ?>/admin/lophoc/update" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title" id="editLopHocModalLabel">Sửa lớp học</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="Malop" id="editLopHocId">
                    <div class="mb-3">
                        <label for="editTenLopHoc" class="form-label">Tên lớp học</label>
                        <input type="text" class="form-control" id="editTenLopHoc" name="Tenlop" required>
                    </div>  
                    <div class="mb-3">
                        <label class="form-label">Môn học</label>
                        <select class="form-select" id="editMonHoc" name="Mamonhoc" required>
                            <?php foreach ($listMonHoc as $monhoc): ?>
                                <option value="<?= $monhoc['Mamonhoc'] ?>"><?= $monhoc['Tenmonhoc'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="editMota" class="form-label">Mô tả</label>
                        <textarea class="form-control" id="editMota" name="mota"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="editTrangThai" class="form-label">Trạng thái</label>
                        <select class="form-select" id="editTrangThai" name="trangthai">
                            <option value="Đang hoạt động">Đang hoạt động</option>
                            <option value="Dừng hoạt động">Dừng hoạt động</option>    
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
                </div>
            </form>
        </div>
    </div>
</div>
