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
  if(!isset($duoc_giang_day)){
      exit;
  }
  if($duoc_giang_day === false){ 
    echo "<p class='mt-2 fs-3 fw-bold text-center'>Thầy/Cô không có quyền truy cập lớp không được phân công giảng dạy</p>"; 
    exit;
  }
//   print_r($ds_tien_do_lam??[]);
  if(!isset($hoc_vien_co_thuoc_lop)){
      exit;
  }
  if($hoc_vien_co_thuoc_lop === false){ 
    echo "<p class='mt-2 fs-3 fw-bold text-center'>Không tìm thấy học viên trong lớp</p>"; 
    exit;
  }
//   print_r($thong_tin_luyen_de??[]);
?>
<input type="hidden" id="ma-lop" name="ma-lop" value="<?php echo $ma_lop??0 ?>">
<input type="hidden" id="ma-hoc-vien" name="ma-hoc-vien" value="<?php echo $ma_hoc_vien??0 ?>">
<?php if(isset($de_mac_dinh)){
    echo '<input type="hidden" id="ma-de-mac-dinh" name="ma-de-mac-dinh" value="'. $de_mac_dinh .'">';
} ?>
<div class="container-fluid py-4" style="background-color: #f8f9fa; min-height: 100vh;">
    
    <div class="row mb-4">
        <div class="col-12">
            <h4 class="fw-bold text-dark mb-1">THỐNG KÊ KẾT QUẢ HỌC TẬP - HỌC VIÊN <?php echo isset($ten_hoc_vien)?mb_strtoupper($ten_hoc_vien):"";?> </h4>
        </div>
    </div>
    <!-- Các card -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3 stat-card">
            <div class="card h-100 border-0 shadow-sm" style="border-left: 4px solid #0d6efd !important; border-right: 4px solid #0d6efd !important; border-radius: 10px;">
                <div class="card-body d-flex justify-content-center align-items-center">
                    <div class="text-center">
                        <p class="text-muted text-uppercase small fw-bold mb-1">TỔNG SỐ LẦN LÀM ĐỀ</p>
                        <h3 class="fw-bold text-dark mb-0"><?php echo $tong_so_lan_lam_de??0; ?> lượt</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3 stat-card">
            <div class="card h-100 border-0 shadow-sm" style="border-left: 4px solid #ffc107 !important; border-right: 4px solid #ffc107 !important; border-radius: 10px;">
                <div class="card-body d-flex justify-content-center align-items-center">
                    <div class="text-center">
                        <p class="text-muted text-uppercase small fw-bold mb-1">ĐIỂM TRUNG BÌNH</p>
                        <h3 class="fw-bold text-dark mb-0"><?php echo isset($diem_trung_binh_hoc_vien)?round($diem_trung_binh_hoc_vien, 2) . "/10" : "Không có dữ liệu"; ?></h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3 stat-card">
            <div class="card h-100 border-0 shadow-sm" style="border-left: 4px solid #198754 !important; border-right: 4px solid #198754 !important; border-radius: 10px;">
                <div class="card-body d-flex justify-content-center align-items-center">
                    <div class="text-center">
                        <p class="text-muted text-uppercase small fw-bold mb-1">THÒI GIAN LUYỆN ĐỀ TRUNG BÌNH</p>
                        <h3 class="fw-bold mb-0"><?php echo $thoi_gian_luyen_de??0; ?> phút</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3 stat-card">
            <div class="card h-100 border-0 shadow-sm" style="border-left: 4px solid #dc3545 !important; border-right: 4px solid #dc3545 !important; border-radius: 10px;">
                <div class="card-body d-flex justify-content-center align-items-center">
                    <div class="text-center">
                        <p class="text-muted text-uppercase small fw-bold mb-1">TỶ LỆ HOÀN THÀNH BÀI KIỂM TRA</p>
                        <h3 class="fw-bold text-dark mb-0"><?php echo isset($ty_le_hoan_thanh_kiem_tra)?round($ty_le_hoan_thanh_kiem_tra, 2):0; ?>%</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Thông tin các đề đã luyện -->
    <div class="row g-4 mb-4">
        <div class="card border-0 shadow-sm" style="border-radius: 10px;">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="fw-bold mb-0 text-dark"><i class="fa-solid fa-chart-line text-success me-2"></i>Tiến độ bài kiểm tra / bài tập về nhà</h5>
            </div>
            <div class="card-body">
                <?php if(isset($thong_tin_luyen_de))
                    foreach($thong_tin_luyen_de as $thong_tin){ ?>
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-bold text-dark" style="font-size: 0.95rem;"> <?php echo $thong_tin['Tendethi']; ?></span>
                                <span class="text-muted small">Số lượt làm: <strong><?php echo $thong_tin['Solanlam']; ?></strong></span>
                            </div>
                            <?php 
                                $bg_progress_bar = "";
                                $width  = 0;
                                if($thong_tin['Solanlam'] == 0){
                                    $bg_progress_bar = "bg-danger";
                                }else{
                                    $bg_progress_bar = "bg-success";
                                    $width = 100;
                                }
                            
                            ?>
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar <?php echo $bg_progress_bar; ?>" role="progressbar" style="width: <?php echo $width; ?>%;" aria-valuenow="88" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <div class="d-flex gap-3 mt-1 text-muted" style="font-size: 0.85rem;">
                                <span>Điểm làm lần đầu: <strong class="text-danger"><?php echo $thong_tin['Diemlandau']??""; ?>/10</strong></span>
                                <span>Điểm thấp nhất: <strong class="text-danger"><?php echo $thong_tin['Diemthapnhat']??""; ?>/10</strong></span>
                                <span>Điểm cao nhât: <strong class="text-danger"><?php echo $thong_tin['Diemcaonhat']??""; ?>/10</strong></span>
                            </div>
                        </div>
                <?php } ?>
            </div>
        </div>
    </div>
    <!-- Biểu đồ -->
    <div class="row g-4">
        <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 12px;">
            <div class="row align-items-center">
                <div class="col-12 col-md-6">
                    <h4 class="fw-bold text-dark mb-1">Xu hướng điểm số qua các lần làm</h4>
                </div>
                <div class="col-12 col-md-6 d-flex justify-content-end align-items-center">
                    <label for="selectDeThi" class="text-muted fw-bold small text-nowrap mb-0"><i class="fa-solid fa-filter me-1"></i> Chọn đề thi:</label>
                    <select class="form-select w-70 border-2 border-primary border-opacity-25" id="selectDeThi" style="border-radius: 8px; max-width: 350px;">
                        <?php 
                        if(isset($ds_de_duoc_giao)){
                            foreach($ds_de_duoc_giao as $de_thi){
                                echo '<option value="' . $de_thi['Madethi'] .'">'. $de_thi['Tendethi'] .'</option>';
                            }
                        }
                        ?>
                    </select>
                </div>
                <div class="card-body d-flex align-items-center justify-content-center" style="min-height: 320px;">
                    <canvas id="line-chart-xu-huong-diem"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="row mx-2 g-4">
        <div class="card border-0 shadow-sm" style="border-radius: 10px; border-top: 3px solid #dc3545 !important;">
            <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 text-dark"><i class="fa-solid fa-history text-muted me-2"></i>Lịch sử luyện đề</h5>
                <a href="#" class="text-decoration-none small text-primary"></a>
            </div>
            <div class="card-body pt-0">
                <div class="d-flex flex-column gap-3">
                    <?php 
                        if(isset($lich_su_luyen_de)){
                            foreach($lich_su_luyen_de as $ket_qua){ ?>
                            <div class="border-bottom pb-2">
                                <?php 
                                    $diem_color = "";
                                    if($ket_qua['Tongdiem'] < 5){
                                        $diem_color = "text-danger";
                                    }elseif($ket_qua['Tongdiem'] < 8){
                                        $diem_color = "text-warning";
                                    }else{
                                        $diem_color = "text-success";
                                    } 
                                ?>
                                <p class="mb-1 text-dark" style="font-size: 0.9rem;">
                                    Hoàn thành đề <strong><?php echo $ket_qua['Tendethi']?></strong> – đạt 
                                    <span class="<?php echo $diem_color; ?> fw-bold"><?php echo $ket_qua['Tongdiem'] ?>/10</span>
                                    <a href="<?php echo _WEB_ROOT . "/KetQuaController/index/". $ket_qua['Malichsulamde']; ?>" target="_blank" class="text-decoration-none small text-primary">Xem bài làm →</a>
                                </p>
                                <small class="text-muted d-block" style="font-size: 0.8rem;">
                                    <i class="fa-regular fa-clock me-1"></i><?php $thoi_gian_nop = new DateTime($ket_qua['Thoigiannop']); echo $thoi_gian_nop->format('H:i d/m/y'); ?>
                                </small>
                            </div>
                    <?php        
                        }      
                    }
                        ?>
                </div>
            </div>
        </div>
    </div>
</div>
