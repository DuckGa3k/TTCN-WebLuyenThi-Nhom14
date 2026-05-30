<div class="modal fade" id="addChuyenDeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= _WEB_ROOT ?>/admin/chuyende/add" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Thêm chuyên đề mới</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Tên chuyên đề <span class="text-danger">*</span></label>
                        <input type="text" name="Tenchuyende" class="form-control" required placeholder="Ví dụ: Đạo hàm, Sóng cơ...">
                    </div>
                    <div class="col-md-6">
                            <label class="form-label fw-bold">Môn học <span class="text-danger">*</span></label>
                            <select class="form-select" id="editMonHoc" name="Mamonhoc" required>
                            <option value="">-- Chọn môn học --</option>
                            <?php if(!empty($data['listMonHoc'])): foreach ($data['listMonHoc'] as $monhoc): ?>
                                <option value="<?= $monhoc['Mamonhoc'] ?>"><?= htmlspecialchars($monhoc['Tenmonhoc']) ?> (Mã: <?= $monhoc['Mamonhoc'] ?>)</option>
                            <?php endforeach; endif; ?>
                            </select>
                        </div>
                    <div class="col-md-6 mt-3">
                            <label class="form-label fw-bold">Trình độ học vấn<span class="text-danger">*</span></label>
                            <select class="form-select" id="editTrinhDo" name="Tentrinhdo" required>
                                <option value="">-- Chọn trình độ --</option>
                                <option value="10/12">Lớp 10</option>
                                <option value="11/12">Lớp 11</option>
                                <option value="12/12">Lớp 12</option>
                            </select>
                        </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary px-4">Lưu chuyên đề</button>
                </div>
            </form>
        </div>
    </div>
</div>