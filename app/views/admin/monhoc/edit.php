<div class="modal fade" id="editMonHocModal" tabindex="-1" aria-labelledby="editMonHocModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= _WEB_ROOT ?>/admin/monhoc/edit" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="editMonHocModalLabel">📝 Chỉnh sửa thông tin môn học</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="Mamonhoc" id="editMonHocId">
                    <div class="mb-3">
                        <label for="editTenMonHoc" class="form-label small fw-bold">Tên môn học <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="editTenMonHoc" name="Tenmonhoc" required placeholder="Nhập tên môn học...">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary px-4">Lưu thay đổi môn học</button>
                </div>
            </form>
        </div>
    </div>
</div>