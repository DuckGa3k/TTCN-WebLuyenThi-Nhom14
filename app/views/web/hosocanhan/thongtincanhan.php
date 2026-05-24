
<?php
if (!isset($thong_tin_hoc_vien)) {
    echo "<p class='mt-2 fs-3 fw-bold text-center'>Lỗi dữ liệu</p>";
    exit;
}
?>

<div class="row g-4">

    <!-- LEFT -->

    <div class="col-lg-4">

        <div class="card shadow-sm border-0 text-center p-4"
             style="border-radius:15px;">

            <div class="card-body">

                <div class="mb-3 position-relative d-inline-block">

                    <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                         class="rounded-circle img-thumbnail shadow-sm"
                         alt="Avatar"
                         style="width:120px;height:120px;object-fit:cover;">

                </div>

                <h4 class="fw-bold mb-1">

                    <?php echo $thong_tin_hoc_vien['Hoten']; ?>

                </h4>

                <p class="text-muted small mb-3">

                    <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill">

                        <i class="fa-solid fa-user-graduate me-1"></i>

                        Học viên

                    </span>

                </p>

                <hr class="text-muted my-3">

                <div class="text-start small">

                    <div class="d-flex justify-content-between mb-2">

                        <span class="text-muted">
                            Mã người dùng:
                        </span>

                        <span class="fw-bold text-dark">

                            <?php echo $thong_tin_hoc_vien['Manguoidung']; ?>

                        </span>

                    </div>

                    <div class="d-flex justify-content-between mb-2">

                        <span class="text-muted">
                            Trạng thái:
                        </span>

                        <?php
                        $bg = "";

                        if ($thong_tin_hoc_vien['Trangthai'] == 'Đang hoạt động')
                            $bg = "bg-success";
                        else
                            $bg = "bg-danger";
                        ?>

                        <span class="badge <?php echo $bg; ?>">

                            <?php echo htmlspecialchars($thong_tin_hoc_vien['Trangthai']); ?>

                        </span>

                    </div>

                    <div class="d-flex justify-content-between">

                        <span class="text-muted">
                            Ngày tham gia:
                        </span>

                        <span class="text-dark">

                            <?php echo date("d/m/Y", strtotime($thong_tin_hoc_vien['Ngaytao'])); ?>

                        </span>

                    </div>

                </div>

            </div>

        </div>

        <!-- ĐỔI MẬT KHẨU -->

        <div class="card shadow-sm border-0 mt-4 p-3"
             style="border-radius:15px;">

            <div class="card-body d-grid">

                <button type="button"
                        class="btn btn-outline-secondary btn-sm"
                        data-bs-toggle="collapse"
                        data-bs-target="#collapsePassword">

                    <i class="fa-solid fa-key me-2"></i>

                    Thay đổi mật khẩu

                </button>

                <div class="collapse mt-3"
                     id="collapsePassword">

                    <div class="mb-2">

                        <label class="form-label small fw-bold">

                            Mật khẩu hiện tại

                        </label>

                        <input type="password"
                               class="form-control form-control-sm"
                               name="matkhau_cu">

                    </div>

                    <div class="mb-2">

                        <label class="form-label small fw-bold">

                            Mật khẩu mới

                        </label>

                        <input type="password"
                               class="form-control form-control-sm"
                               name="matkhau_moi">

                    </div>

                    <button type="button"
                            class="btn btn-primary btn-sm w-100 mt-2">

                        Cập nhật mật khẩu

                    </button>

                </div>

            </div>

        </div>

    </div>



    <!-- RIGHT -->

    <div class="col-lg-8">

        <div class="card shadow-sm border-0 p-4"
             style="border-radius:15px;">

            <div class="card-body">

                <h5 class="card-title fw-bold text-primary mb-4 border-bottom pb-2">

                    <i class="fa-solid fa-user-gear me-2"></i>

                    Thông tin cá nhân

                </h5>

                <form id="form-profile"
                      action=""
                      method="POST">

                    <div class="row g-3">

                        <div class="col-md-6">

                            <label class="form-label small fw-bold">

                                Họ và tên

                                <span class="text-danger">*</span>

                            </label>

                            <input type="text"
                                   class="form-control"
                                   name="hoten"
                                   value="<?php echo $thong_tin_hoc_vien['Hoten']; ?>"
                                   required>

                        </div>

                        <div class="col-md-6">

                            <label class="form-label small fw-bold">

                                Giới tính

                            </label>

                            <select class="form-select"
                                    name="gioitinh">

                                <option value="Nam"
                                    <?php echo ($thong_tin_hoc_vien['GioiTinh'] == 'Nam') ? 'selected' : ''; ?>>

                                    Nam

                                </option>

                                <option value="Nữ"
                                    <?php echo ($thong_tin_hoc_vien['GioiTinh'] == 'Nữ') ? 'selected' : ''; ?>>

                                    Nữ

                                </option>

                                <option value="Khác"
                                    <?php echo ($thong_tin_hoc_vien['GioiTinh'] == 'Khác') ? 'selected' : ''; ?>>

                                    Khác

                                </option>

                            </select>

                        </div>

                        <div class="col-md-6">

                            <label class="form-label small fw-bold">

                                Thư điện tử (Email)

                            </label>

                            <input type="email"
                                   class="form-control"
                                   name="email"
                                   value="<?php echo $thong_tin_hoc_vien['Email']; ?>">

                        </div>

                        <div class="col-md-6">

                            <label class="form-label small fw-bold">

                                Số điện thoại

                            </label>

                            <input type="text"
                                   class="form-control"
                                   name="sdt"
                                   value="<?php echo $thong_tin_hoc_vien['SDT']; ?>">

                        </div>

                        <div class="col-md-6">

                            <label class="form-label small fw-bold">

                                Ngày sinh

                            </label>

                            <input type="date"
                                   class="form-control"
                                   name="ngaysinh"
                                   value="<?php echo date('Y-m-d', strtotime($thong_tin_hoc_vien['Ngaysinh'])); ?>">

                        </div>

                        <div class="col-md-6">

                            <label class="form-label small fw-bold text-muted">

                                Quyền hạn hệ thống

                            </label>

                            <input type="text"
                                   class="form-control bg-light text-muted"
                                   value="Học viên"
                                   disabled>

                        </div>

                    </div>

                    <div class="mt-4 pt-3 border-top d-flex justify-content-end gap-2">

                        <button type="reset"
                                class="btn btn-outline-secondary px-4">

                            <i class="fa-solid fa-rotate-left me-1"></i>

                            Hủy thay đổi

                        </button>

                        <button type="submit"
                                class="btn btn-primary px-4">

                            <i class="fa-solid fa-floppy-disk me-1"></i>

                            Lưu cấu hình

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>