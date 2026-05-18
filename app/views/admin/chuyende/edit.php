<div class="modal fade" id="editChuyenDeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= _WEB_ROOT ?>/admin/chuyende/edit" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Sửa chuyên đề</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="editChuyenDeId">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Tên chuyên đề <span class="text-danger">*</span></label>
                        <input type="text" name="Tenchuyende" id="editTenChuyenDe" class="form-control" required>
                    </div>
                  <div class="col-md-6">
                            <label class="form-label fw-bold">Thuộc Môn học <span class="text-danger">*</span></label>
                            <select class="form-select" id="editMaMonHoc" name="Mamonhoc" required>
                                <option value="">-- Chọn môn học --</option>
                                <?php if(!empty($data['listMonHoc'])): foreach ($data['listMonHoc'] as $monhoc): ?>
                                    <option value="<?= $monhoc['Mamonhoc'] ?>"><?= htmlspecialchars($monhoc['Tenmonhoc']) ?> (Mã: <?= $monhoc['Mamonhoc'] ?>)</option>
                                <?php endforeach; endif; ?>
                            </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary px-4">Lưu thay đổi</button>
                </div>
            </form>
        </div>
    </div>
</div>