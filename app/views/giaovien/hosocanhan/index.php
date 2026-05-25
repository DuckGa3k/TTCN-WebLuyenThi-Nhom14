<?php 
    if(!isset($da_dang_nhap)){
        exit;
    }
    if($da_dang_nhap === false){
        echo "<p class='mt-2 fs-3 fw-bold text-center'>Thầy/Cô cần đăng nhập để sử dụng chức năng</p>"; 
        exit;
    }
?>
<?php
    if(!isset($thong_tin_giao_vien)){ 
        echo "<p class='mt-2 fs-3 fw-bold text-center'>Lỗi dữ liệu</p>"; 
        exit;
    }
?>
<div class="container py-5">
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 text-center p-4" style="border-radius: 15px;">
                <div class="card-body">
                    <div class="mb-3 position-relative d-inline-block">
                        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" 
                             class="rounded-circle img-thumbnail shadow-sm" 
                             alt="Avatar" style="width: 120px; height: 120px; object-fit: cover;">
                    </div>
                    
                    <h4 class="fw-bold mb-1"><?php echo $thong_tin_giao_vien['Hoten'] ?></h4>
                    <p class="text-muted small mb-3">
                        <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill">
                            <i class="fa-solid fa-user-tie me-1"></i> Giáo viên
                        </span>
                    </p>
                    
                    <hr class="text-muted my-3">
                    
                    <div class="text-start small">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Mã người dùng:</span>
                            <span class="fw-bold text-dark"><?php echo $thong_tin_giao_vien['Manguoidung'] ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Trạng thái:</span>
                            <?php 
                                $bg = "";
                                if($thong_tin_giao_vien['Trangthai'] == 'Đang hoạt động') 
                                    $bg = "bg-success"; 
                                else 
                                    $bg = "bg-danger"; 
                            ?>
                            <span class="badge bg-opacity-10 text-white <?php echo $bg; ?>">
                                <?php echo htmlspecialchars($thong_tin_giao_vien['Trangthai']); ?>
                            </span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Ngày tham gia:</span>
                            <span class="text-dark"><?php echo date("d/m/Y", strtotime($thong_tin_giao_vien['Ngaytao'])) ?></span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card shadow-sm border-0 mt-4 p-3" style="border-radius: 15px;">
                <div class="card-body d-grid">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="collapse" data-bs-target="#collapsePassword">
                        <i class="fa-solid fa-key me-2"></i> Thay đổi mật khẩu
                    </button>
                    
                    <div class="collapse mt-3" id="collapsePassword">
                        <form id="form-doi-mat-khau">
                            <div class="mb-2">
                                <label class="form-label small fw-bold">Mật khẩu hiện tại</label>
                                <input type="password" class="form-control form-control-sm" name="mat-khau-cu" autocomplete="current-password">
                                <small id="error-mat-khau-cu" class="text-danger"></small>
                            </div>
                            <div class="mb-2">
                                <label class="form-label small fw-bold">Mật khẩu mới</label>
                                <input type="password" class="form-control form-control-sm" name="mat-khau-moi" autocomplete="new-password">
                                <small id="error-mat-khau-moi" class="text-danger"></small>
                            </div>
                            <button id="btn-change-password" type="button" class="btn btn-primary btn-sm w-100 mt-2">Cập nhật mật khẩu</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card shadow-sm border-0 p-4" style="border-radius: 15px;">
                <div class="card-body">
                    <h5 class="card-title fw-bold text-primary mb-4 border-bottom pb-2">
                        <i class="fa-solid fa-user-gear me-2"></i>Thông tin cá nhân
                    </h5>
                    
                    <form id="form-profile" action="" method="POST">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Họ và tên <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="hoten" value="<?php echo $thong_tin_giao_vien['Hoten'] ?>" required>
                                <small id="error-ho-ten" class="text-danger"></small>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Giới tính</label>
                                <select class="form-select" name="gioitinh">
                                    <?php 
                                        $gioi_tinh = ["Nam", "Nữ", "Khác"];
                                        foreach($gioi_tinh as $gt){
                                            if($gt == $thong_tin_giao_vien['GioiTinh']){
                                                echo '<option value="'. $gt . '" selected>'. $gt .'</option>';
                                            }else{
                                                echo '<option value="'. $gt . '">'. $gt .'</option>';
                                            }
                                        }
                                    ?>
                                </select>
                                <small id="error-gioi-tinh" class="text-danger"></small>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Thư điện tử (Email) <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" name="email" value="<?php echo $thong_tin_giao_vien['Email'] ?>" required>
                                <small id="error-email" class="text-danger"></small>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Số điện thoại</label>
                                <input type="tel" class="form-control" name="sdt" value="<?php echo $thong_tin_giao_vien['SDT'] ?>">
                                <small id="error-sdt" class="text-danger"></small>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Ngày sinh</label>
                                <input type="date" class="form-control" name="ngaysinh" value="<?php echo date("Y-m-d",strtotime($thong_tin_giao_vien['Ngaysinh'])); ?>">
                                <small id="error-ngay-sinh" class="text-danger"></small>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted">Quyền hạn hệ thống</label>
                                <input type="text" class="form-control bg-light text-muted" value="Giáo viên (Bị khóa)" disabled>
                            </div>
                        </div>
                        <div class="mt-4 pt-3 border-top d-flex justify-content-end gap-2">
                            <button type="reset" class="btn btn-outline-secondary px-4">
                                <i class="fa-solid fa-rotate-left me-1"></i> Hủy thay đổi
                            </button>
                            <button id="btn-save" type="submit" class="btn btn-primary px-4">
                                <i class="fa-solid fa-floppy-disk me-1"></i> Lưu cấu hình
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="toast-container position-fixed bottom-0 end-0 p-3">
  <div id="thongbaoToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="toast-header">
      <strong class="me-auto">Thông báo</strong>
      <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
    <div class="toast-body">
    </div>
  </div>
</div>