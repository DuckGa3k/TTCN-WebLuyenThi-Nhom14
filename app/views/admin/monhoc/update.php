<div class="modal fade" id="editMonHocModal" tabindex="-1" aria-labelledby="editMonHocModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= _WEB_ROOT ?>/admin/monhoc/update" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title" id="editMonHocModalLabel">Sửa môn học</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="editMonHocMamonhoc">
                    <div class="mb-3">
                        <label for="editTenMonHoc" class="form-label">Tên môn học</label>
                        <input type="text" class="form-control" id="editTenMonHoc" name="Tenmonhoc" required>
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