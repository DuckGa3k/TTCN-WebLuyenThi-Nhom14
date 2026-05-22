<div class="modal fade" id="editGiaoVienModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form action="<?= _WEB_ROOT ?>/admin/giaovien/edit" method="POST">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Sửa giáo viên</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="Manguoidung" id="editGiaoVienId">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Họ và tên <span class="text-danger">*</span></label>
                            <input type="text" name="Hoten" id="editTenGiaoVien" class="form-control" required placeholder="Nguyễn Văn A">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Giới tính <span class="text-danger">*</span></label>
                            <select name="Gioitinh" id="editGioiTinh" class="form-select" required>
                                <option value="Nam">Nam</option>
                                <option value="Nữ">Nữ</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Số điện thoại <span class="text-danger">*</span></label>
                            <input type="text" name="SDT" id="editSdt" class="form-control" required placeholder="0901234567">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Ngày sinh <span class="text-danger">*</span></label>
                            <input type="date" name="Ngaysinh" id="editNgaySinh" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Email (Tên tài khoản) <span class="text-danger">*</span></label>
                            <input type="email" name="Email" id="editEmail" class="form-control" required placeholder="hocvien@example.com">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Mật khẩu (Mặc định)</label>
                            <input type="text" class="form-control" value="123456" readonly>
                            <input type="hidden" name="Matkhau" value="123456">
                        </div>
                        <div class="col-md-6">
                            <label for="trangThai" class="form-label small fw-bold">Trạng thái</label>
                            <select class="form-select" id="trangThai" name="Trangthai">
                                <option value="Đang hoạt động" selected>Đang hoạt động</option>
                                <option value="Dừng hoạt động">Dừng hoạt động</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold d-block">Lớp học (Chọn một hoặc nhiều)</label>
                            <div class="d-flex flex-wrap gap-3 p-3 border rounded bg-light" style="max-height: 150px; overflow-y: auto;">
                                <?php if(!empty($data['listLopHoc'])): foreach($data['listLopHoc'] as $lop): ?>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="Malop[]" value="<?= $lop['Malop'] ?>" id="lop_<?= $lop['Malop'] ?>">
                                        <label class="form-check-label" for="lop_<?= $lop['Malop'] ?>"><?= htmlspecialchars($lop['Tenlop']) ?></label>
                                    </div>
                                <?php endforeach; endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary px-4">Lưu thay đổi giáo viên</button>
                </div>
            </div>
        </form>
    </div>
</div>
