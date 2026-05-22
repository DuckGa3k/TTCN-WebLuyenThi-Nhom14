<div class="modal fade" id="addHocVienModal" tabindex="-1" aria-labelledby="addHocVienModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="<?= _WEB_ROOT ?>/admin/hocvien/add" method="POST" class="needs-validation" novalidate id="addHocVienForm">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="addHocVienModalLabel">➕ Thêm học viên mới</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <!-- Họ và tên -->
                        <div class="col-md-6">
                            <label for="tenHocVien" class="form-label small fw-bold">Họ và tên <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="tenHocVien" name="Hoten" required placeholder="Nguyễn Văn A" minlength="3" pattern="^[^0-9]+$">
                            <div class="invalid-feedback">Vui lòng nhập họ tên (tối thiểu 3 ký tự, không chứa chữ số).</div>
                        </div>
                        <!-- Giới tính -->
                        <div class="col-md-6">
                            <label for="gioiTinh" class="form-label small fw-bold">Giới tính <span class="text-danger">*</span></label>
                            <select class="form-select" id="gioiTinh" name="Gioitinh" required>
                                <option value="" selected disabled>Chọn giới tính</option>
                                <option value="Nam">Nam</option>
                                <option value="Nữ">Nữ</option>
                            </select>
                            <div class="invalid-feedback">Vui lòng chọn giới tính.</div>
                        </div>
                        <!-- Số điện thoại -->
                        <div class="col-md-6">
                            <label for="sdt" class="form-label small fw-bold">Số điện thoại <span class="text-danger">*</span></label>
                            <input type="tel" class="form-control" id="sdt" name="SDT" required placeholder="0901234567" pattern="[0-9]{10}">
                            <div class="invalid-feedback">SĐT phải là dãy 10 chữ số.</div>
                        </div>
                        <!-- Ngày sinh -->
                        <div class="col-md-6">
                            <label for="ngaySinh" class="form-label small fw-bold">Ngày sinh <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="ngaySinh" name="Ngaysinh" required max="<?= date('Y-m-d', strtotime('-15 years')) ?>" min="<?= date('Y-m-d', strtotime('-28 years')) ?>">
                            <div class="invalid-feedback">Ngày sinh không hợp lệ (Học viên từ 15-28 tuổi).</div>
                        </div>
                        <!-- Email -->
                        <div class="col-md-6">
                            <label for="email" class="form-label small fw-bold">Email (Tên tài khoản) <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="email" name="Email" required placeholder="hocvien@example.com">
                            <div class="invalid-feedback">Vui lòng nhập địa chỉ email hợp lệ.</div>
                        </div>
                        <!-- Mật khẩu mặc định -->
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Mật khẩu (Mặc định)</label>
                            <input type="text" class="form-control bg-light" value="123456" readonly disabled>
                            <input type="hidden" name="Matkhau" value="123456">
                        </div>
                        <!-- Lớp học -->
                        <div class="col-12">
                            <label class="form-label small fw-bold d-block">Lớp học (Chọn một hoặc nhiều)</label>
                            <div class="d-flex flex-wrap gap-3 p-3 border rounded bg-light" style="max-height: 150px; overflow-y: auto;">
                                <?php if (!empty($data['listLopHoc'])): ?>
                                    <?php foreach ($data['listLopHoc'] as $lophoc): ?>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="Malop[]" value="<?= $lophoc['Malop'] ?>" id="add_lop_<?= $lophoc['Malop'] ?>">
                                            <label class="form-check-label" for="add_lop_<?= $lophoc['Malop'] ?>">
                                                <?= htmlspecialchars($lophoc['Tenlop']) ?>
                                            </label>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <span class="text-muted small italic">Chưa có dữ liệu lớp học.</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <!-- Trạng thái -->
                        <div class="col-md-6">
                            <label for="trangThai" class="form-label small fw-bold">Trạng thái</label>
                            <select class="form-select" id="trangThai" name="Trangthai">
                                <option value="Đang hoạt động" selected>Đang hoạt động</option>
                                <option value="Dừng hoạt động">Dừng hoạt động</option>
                            </select>
                        </div>  
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary">Thêm học viên</button>
                </div>
            </form>
        </div>
    </div>
</div>