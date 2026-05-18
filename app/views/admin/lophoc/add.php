<div id="addLopHocModal" class="modal fade" tabindex="-1" aria-labelledby="addLopHocModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="<?php echo _WEB_ROOT; ?>/admin/lophoc/add" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title" id="addLopHocModalLabel">Thêm lớp học</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="tenLopHoc" class="form-label fw-bold">Tên lớp học <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="tenLopHoc" name="Tenlop" required placeholder="Nhập tên lớp...">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Môn học <span class="text-danger">*</span></label>
                            <select class="form-select" name="Mamonhoc" required>
                                <option value="">-- Chọn môn học --</option>
                                <?php if (!empty($data['listMonHoc'])): foreach ($data['listMonHoc'] as $monhoc): ?>
                                    <option value="<?= $monhoc['Mamonhoc'] ?>"><?= $monhoc['Tenmonhoc'] ?></option>
                                <?php endforeach; endif; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="trangthai" class="form-label fw-bold">Trạng thái</label>
                            <select class="form-select" id="trangthai" name="trangthai">
                                <option value="Đang hoạt động">Đang hoạt động</option>
                                <option value="Dừng hoạt động">Dừng hoạt động</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">Học viên theo học</label>
                            <div class="border rounded p-3 bg-light" style="max-height: 200px; overflow-y: auto;">
                                <?php if (!empty($data['listHocVien'])): foreach ($data['listHocVien'] as $hv): ?>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="hocvien[]" value="<?= $hv['Manguoidung'] ?>" id="add_hv_<?= $hv['Manguoidung'] ?>">
                                        <label class="form-check-label" for="add_hv_<?= $hv['Manguoidung'] ?>"><?= $hv['Hoten'] ?> (<?= $hv['Email'] ?>)</label>
                                    </div>
                                <?php endforeach; endif; ?>
                            </div>
                        </div>
                        <div class="col-12">
                            <label for="giangvien" class="form-label fw-bold">Giáo viên</label>
                            <select class="form-select" id="giangvien" name="Giangvien">
                                <option value="">-- Chọn giáo viên --</option>
                                <?php if (!empty($data['listGiaoVien'])): foreach ($data['listGiaoVien'] as $gv): ?>
                                    <option value="<?= $gv['Manguoidung'] ?>"><?= $gv['Hoten'] ?> (<?= $gv['Email'] ?>)</option>
                                <?php endforeach; endif; ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <label for="mota" class="form-label fw-bold">Mô tả</label>
                            <textarea class="form-control" id="mota" name="mota" rows="2" placeholder="Nhập mô tả lớp học..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary">Thêm lớp học</button>
                </div>
            </form>
        </div>
    </div>
</div>