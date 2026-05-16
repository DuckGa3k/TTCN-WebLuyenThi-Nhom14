<?php
// Edit view for student
?>
<div class="modal fade" id="editHocVienModal" tabindex="-1" aria-labelledby
="editHocVienModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?php echo _WEB_ROOT; ?>/admin/hocvien/update" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title" id="editHocVienModalLabel">Sửa học viên</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-bodygi">
                    <input type="hidden" name="Manguoidung" id="editHocVienId">
                    <div class="mb-3">
                        <label for="editTenHocVien" class="form-label">Tên học viên</label>
                        <input type="text" class="form-control" id="editTenHocVien" name="Hoten" required>
                    </div>
                    <div class="mb-3">
                        <label for="editEmail" class="form-label">Email</label>
                        <input type="email" class="form-control" id="editEmail" name="Email" required>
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
</div>