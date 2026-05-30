<div class="modal fade" id="editChuyenDeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="<?= _WEB_ROOT ?>/admin/chuyende/edit" method="POST" id="editChuyenDeForm">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">📝 Chỉnh sửa thông tin chuyên đề</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="Machuyende" id="editChuyenDeId">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Tên chuyên đề <span class="text-danger">*</span></label>
                        <input type="text" name="Tenchuyende" id="editTenChuyenDe" class="form-control" required placeholder="Nhập tên chuyên đề">
                    </div>
                    <div class="mb-3">
                            <label class="form-label small fw-bold">Thuộc Môn học <span class="text-danger">*</span></label>
                            <select class="form-select" id="editMaMonHoc" name="Mamonhoc" required>
                                <option value="">-- Chọn môn học --</option>
                                <?php if(!empty($data['listMonHoc'])): foreach ($data['listMonHoc'] as $monhoc): ?>
                                    <option value="<?= $monhoc['Mamonhoc'] ?>"><?= htmlspecialchars($monhoc['Tenmonhoc']) ?> (Mã: <?= $monhoc['Mamonhoc'] ?>)</option>
                                <?php endforeach; endif; ?>
                            </select>
                    </div>
                    <div class="mb-3">
                            <label class="form-label small fw-bold">Trình độ học vấn<span class="text-danger">*</span></label>
                            <select class="form-select" id="editTrinhDo" name="Tentrinhdo" required>
                                <option value="">-- Chọn trình độ --</option>
                                <option value="10/12">10/12</option>
                                <option value="11/12">11/12</option>
                                <option value="12/12">12/12</option>
                            </select>
                        </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary px-4">Lưu thay đổi chuyên đề</button>
                </div>
            </div>
        </form>
    </div>
</div>