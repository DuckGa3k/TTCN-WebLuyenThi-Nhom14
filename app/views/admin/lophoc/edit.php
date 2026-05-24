<div class="modal fade" id="editLopHocModal" tabindex="-1" aria-labelledby="editLopHocModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form action="<?php echo _WEB_ROOT; ?>/admin/lophoc/edit" method="POST" id="editLopHocForm">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="editLopHocModalLabel">📝 Chỉnh sửa thông tin lớp học</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="Malop" id="editLopHocId">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="editTenLopHoc" class="form-label small fw-bold">Tên lớp học <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="editTenLopHoc" name="Tenlop" required>
                        </div>  
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Môn học <span class="text-danger">*</span></label>
                            <select class="form-select" id="editMonHoc" name="Mamonhoc" required>
                                <?php foreach ($data['listMonHoc'] as $monhoc): ?>
                                    <option value="<?= $monhoc['Mamonhoc'] ?>"><?= $monhoc['Tenmonhoc'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="editTrangThai" class="form-label small fw-bold">Trạng thái</label>
                            <select class="form-select" id="editTrangThai" name="trangthai">
                                <option value="Đang hoạt động">Đang hoạt động</option>
                                <option value="Dừng hoạt động">Dừng hoạt động</option>    
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="editGiangVien" class="form-label small fw-bold">Giáo viên</label>
                            <select class="form-select" id="editGiangVien" name="Giangvien">
                                <option value="">-- Chọn giáo viên --</option>
                                <?php if (!empty($data['listGiaoVien'])): foreach ($data['listGiaoVien'] as $gv): ?>
                                    <option value="<?= $gv['Manguoidung'] ?>"><?= $gv['Hoten'] ?> (<?= $gv['Email'] ?>)</option>
                                <?php endforeach; endif; ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold d-block">Học viên theo học</label>
                            <div class="d-flex flex-wrap gap-3 p-3 border rounded bg-light" style="max-height: 150px; overflow-y: auto;">
                                <?php foreach ($data['listHocVien'] as $hv): ?>
                                    <div class="form-check">
                                        <input class="form-check-input student-checkbox" type="checkbox" name="hocvien[]" value="<?= $hv['Manguoidung'] ?>" id="edit_hv_<?= $hv['Manguoidung'] ?>">
                                        <label class="form-check-label" for="edit_hv_<?= $hv['Manguoidung'] ?>"><?= $hv['Hoten'] ?> (<?= $hv['Email'] ?>)</label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="col-12">
                            <label for="editMota" class="form-label small fw-bold">Mô tả</label>
                            <textarea class="form-control" id="editMota" name="mota" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary px-4">Lưu thay đổi lớp học</button>
                </div>
            </div>
        </form>
    </div>
</div>
