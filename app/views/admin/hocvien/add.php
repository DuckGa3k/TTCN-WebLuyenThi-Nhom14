<div class="modal fade" id="addHocVienModal" tabindex="-1" aria-labelledby
="addHocVienModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?php echo _WEB_ROOT; ?>/admin/hocvien/add" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title" id="addHocVienModalLabel">Thêm học viên</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="tenHocVien" class="form-label">Tên học viên</label>
                        <input type="text" class="form-control" id="tenHocVien" name="Hoten" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="Email" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary">Thêm học viên</button>
                </div>
            </form>
        </div>
    </div>
</div>