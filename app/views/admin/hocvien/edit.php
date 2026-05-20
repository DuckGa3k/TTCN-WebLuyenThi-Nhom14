<div class="modal fade" id="editHocVienModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form action="<?= _WEB_ROOT ?>/admin/hocvien/edit" method="POST" class="needs-validation" novalidate id="editHocVienForm">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">📝 Chỉnh sửa thông tin học viên</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="Manguoidung" id="editHocVienId">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Họ và tên <span class="text-danger">*</span></label>
                            <input type="text" name="Hoten" id="editHoTen" class="form-control" required placeholder="Nguyễn Văn A" minlength="3" pattern="^[^0-9]+$">
                            <div class="invalid-feedback">Họ tên tối thiểu 3 ký tự và không chứa chữ số.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Giới tính <span class="text-danger">*</span></label>
                            <select name="Gioitinh" id="editGioiTinh" class="form-select" required>
                                <option value="Nam">Nam</option>
                                <option value="Nữ">Nữ</option>
                            </select>
                            <div class="invalid-feedback">Vui lòng chọn giới tính.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Số điện thoại <span class="text-danger">*</span></label>
                            <input type="tel" name="SDT" id="editSdt" class="form-control" required placeholder="0901234567" pattern="[0-9]{10}">
                            <div class="invalid-feedback">SĐT không hợp lệ (10 chữ số).</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Ngày sinh <span class="text-danger">*</span></label>
                            <input type="date" name="Ngaysinh" id="editNgaySinh" class="form-control" required max="<?= date('Y-m-d', strtotime('-15 years')) ?>" min="<?= date('Y-m-d', strtotime('-19 years')) ?>">
                            <div class="invalid-feedback">Ngày sinh không hợp lệ (Học viên từ 15-19 tuổi).</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Email (Tên tài khoản) <span class="text-danger">*</span></label>
                            <input type="email" name="Email" id="editEmail" class="form-control" required placeholder="hocvien@example.com">
                            <div class="invalid-feedback">Vui lòng nhập email hợp lệ.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Mật khẩu (Mặc định)</label>
                            <input type="text" class="form-control" value="123456" readonly>
                            <input type="hidden" name="Matkhau" value="123456">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold d-block">Lớp học (Chọn một hoặc nhiều)</label>
                            <div class="d-flex flex-wrap gap-3 p-3 border rounded bg-light" style="max-height: 150px; overflow-y: auto;">
                                <?php if(!empty($data['listLopHoc'])): foreach($data['listLopHoc'] as $lop): ?>
                                    <div class="form-check">
                                        <input class="form-check-input edit-class-checkbox" type="checkbox" name="Malop[]" value="<?= $lop['Malop'] ?>" id="edit_lop_<?= $lop['Malop'] ?>">
                                        <label class="form-check-label" for="edit_lop_<?= $lop['Malop'] ?>"><?= htmlspecialchars($lop['Tenlop']) ?></label>
                                    </div>
                                <?php endforeach; endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary px-4">Lưu thay đổi học viên</button>
                </div>
            </div>
        </form>
    </div>
</div>
