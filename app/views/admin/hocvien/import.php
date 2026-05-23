<div class="modal fade" id="importHocVienModal" tabindex="-1" aria-labelledby="importHocVienModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?php echo _WEB_ROOT; ?>/admin/hocvien/import" method="POST" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title" id="importHocVienModalLabel">Nhập học viên từ file Excel</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">    
                    <?php if (isset($error_message)) : ?>
                        <div class="alert alert-danger" role="alert">
                            <?php echo $error_message; ?>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="excelFile" class="form-label">Chọn file Excel (.xlsx)</label>
                        <input type="file" class="form-control" id="excelFile" name="excelFile" accept=".xlsx" required>
                    </div>
                    <div class="mb-3">
                        <a href="<?= _WEB_ROOT ?>/public/templates/hocvien_import_template.xlsx" class="btn btn-link">Tải mẫu file Excel</a>
                    </div>
                    <div class="mb-3">
                        <p class="text-muted">Lưu ý: File Excel phải có định dạng đúng theo mẫu để quá trình nhập dữ liệu diễn ra thành công.</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary">Nhập học viên</button>
                    <button type="submit" class="btn btn-primary">Nhập ngay</button>
                </div>
            </form>
        </div>
    </div>
</div>