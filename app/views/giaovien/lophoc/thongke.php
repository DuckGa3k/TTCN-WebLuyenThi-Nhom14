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
?>
<input type="hidden" id="ma-lop" name="ma-lop" value="<?php echo $ma_lop??0 ?>">
<div class="container-fluid py-4" style="background-color: #f8f9fa; min-height: 100vh;">
    <div class="row mb-4">
        <div class="col-12">
            <h4 class="fw-bold text-dark mb-1">THỐNG KÊ LỚP HỌC</h4>
            <p class="text-muted small">THỐNG KÊ KẾT QUẢ HỌC TẬP – LỚP <?php echo isset($ten_lop)?mb_strtoupper($ten_lop):""; ?></p>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3 stat-card">
            <div class="card h-100 border-0 shadow-sm" style="border-left: 4px solid #0d6efd !important; border-right: 4px solid #0d6efd !important; border-radius: 10px;">
                <div class="card-body d-flex justify-content-center align-items-center">
                    <div class="text-center">
                        <p class="text-muted text-uppercase small fw-bold mb-1">SỐ HỌC VIÊN</p>
                        <h3 class="fw-bold text-dark mb-0"><?php echo $tong_so_hoc_vien??0; ?></h3>
                        <small class="text-primary fw-bold"><i class="fa-solid fa-arrow-trend-up"></i> +<?php echo $so_hoc_vien_tang_trong_tuan??0; ?> em tuần này</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3 stat-card">
            <div class="card h-100 border-0 shadow-sm" style="border-left: 4px solid #ffc107 !important; border-right: 4px solid #ffc107 !important; border-radius: 10px;">
                <div class="card-body d-flex justify-content-center align-items-center">
                    <div class="text-center">
                        <p class="text-muted text-uppercase small fw-bold mb-1">ĐIỂM TRUNG BÌNH LỚP</p>
                        <h3 class="fw-bold text-dark mb-0"><?php echo isset($diem_trung_binh_lop)?round($diem_trung_binh_lop, 2) . "/10" : "Không có dữ liệu"; ?></h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3 stat-card">
            <div class="card h-100 border-0 shadow-sm" style="border-left: 4px solid #198754 !important; border-right: 4px solid #198754 !important; border-radius: 10px;">
                <div class="card-body d-flex justify-content-center align-items-center">
                    <div class="text-center">
                        <p class="text-muted text-uppercase small fw-bold mb-1">SỐ LẦN HỌC VIÊN LUYỆN ĐỀ</p>
                        <h3 class="fw-bold mb-0"><?php echo $tong_so_lan_lam_de??0; ?> lượt</h3>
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
    <div class="row g-4 mb-4">
        <div class="card border-0 shadow-sm" style="border-radius: 10px;">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="fw-bold mb-0 text-dark"><i class="fa-solid fa-chart-line text-success me-2"></i>Tiến độ bài kiểm tra / bài tập về nhà</h5>
            </div>
            <div class="card-body">
                <?php if(isset($ds_tien_do_lam))
                    foreach($ds_tien_do_lam as $tien_do){ ?>
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-bold text-dark" style="font-size: 0.95rem;"> <?php echo $tien_do['Tendethi']; ?></span>
                                <span class="text-muted small">Tỷ lệ nộp bài: <strong><?php echo $tien_do['Sohocvienhoanthanh']; ?>/<?php echo $tong_so_hoc_vien??0; ?> em (<?php echo $tien_do['Tylehoanthanh']; ?>%)</strong></span>
                            </div>
                            <?php 
                                $bg_progress_bar = "";
                                if($tien_do['Tylehoanthanh'] <= 20){
                                    $bg_progress_bar = "bg-danger";
                                }elseif($tien_do['Tylehoanthanh'] <= 50){
                                    $bg_progress_bar = "bg-warning";
                                }else{
                                    $bg_progress_bar = "bg-success";
                                }
                            
                            ?>
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar <?php echo $bg_progress_bar; ?>" role="progressbar" style="width: <?php echo $tien_do['Tylehoanthanh']; ?>%;" aria-valuenow="88" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <div class="d-flex gap-3 mt-1 text-muted" style="font-size: 0.85rem;">
                                <span>Điểm trung bình lớp: <strong class="text-danger"><?php echo $tien_do['Diemtrungbinh']; ?>/10</strong></span>
                            </div>
                        </div>
                <?php } ?>
                

            </div>
        </div>
    </div>
    <div class="row g-4">
        <div class="col-lg-12">
            <p class="text-muted text-uppercase small fw-bold mb-1">KẾT QUẢ TRUNG BÌNH QUA CÁC ĐỢT LÀM ĐỀ</p>
            <!-- Biểu đồ đường điểm trung bình lớp qua các đợt làm đề -->
             <div style="width: 100%; height: 400px;">
                <canvas id="line-chart-diem-trung-binh"></canvas>
            </div>
        </div>

        <div class="col-lg-6">
            <p class="text-muted text-uppercase small fw-bold mb-1">ĐIỂM TRUNG BÌNH TÍCH LŨY HỌC VIÊN</p>
            <!-- Biểu đồ điểm trung bình học viên  -->
             <div style="width: 100%; height: 400px;">
                <canvas id="bar-chart-diem-trung-binh-hoc-vien"></canvas>
            </div>
        </div>

        <div class="col-lg-6">
            <p class="text-muted text-uppercase small fw-bold mb-1">TỶ LỆ ĐÚNG CHUYÊN ĐỀ</p>
            <!-- Biểu đồ mạng nhện tỷ lệ đúng theo chuyên đề -->
             <div style="width: 100%; height: 400px;">
                <canvas id="radar-chart-chuyen-de"></canvas>
            </div>
        </div>
    </div>
</div>
