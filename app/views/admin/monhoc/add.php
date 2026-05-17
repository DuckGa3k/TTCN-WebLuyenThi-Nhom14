<div class="modal fade" id="addMonHocModal" tabindex="-1" aria-labelledby="addMonHocModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= _WEB_ROOT ?>/admin/monhoc/add" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title" id="addMonHocModalLabel">Thêm môn học</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Tên môn học</label>
                        <input type="text" class="form-control" name="Tenmonhoc" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary">Thêm môn học</button>
                </div>
            </form>
        </div>
    </div>
</div>