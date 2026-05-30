  <?php 
 function time_elapsed_string($datetime, $full = false) {
    // Thiết lập múi giờ Việt Nam
    date_default_timezone_set('Asia/Ho_Chi_Minh');
    
    $now = new DateTime;
    $ago = new DateTime($datetime);
    $diff = $now->diff($ago);

    $diff->w = floor($diff->d / 7);
    $diff->d -= $diff->w * 7;

    $string = array(
        'y' => 'năm',
        'm' => 'tháng',
        'w' => 'tuần',
        'd' => 'ngày',
        'h' => 'giờ',
        'i' => 'phút',
        's' => 'giây',
    );
    
    foreach ($string as $k => &$v) {
        if ($diff->$k) {
            $v = $diff->$k . ' ' . $v . ' trước';
        } else {
            unset($string[$k]);
        }
    }

    if (!$full) $string = array_slice($string, 0, 1);
    return $string ? implode(', ', $string) : 'vừa xong';
  }  
?>

<div class="container-fluid py-4" style="background-color: #f8f9fa; min-height: 100vh;">
    <div class="row mb-4">
        <div class="col-12">
            <h4 class="fw-bold text-dark mb-1">Trang chủ Giáo viên</h4>
            <p class="text-muted small">Tổng quan tình hình giảng dạy và học tập – <?php echo date('d/m/Y'); ?></p>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3 stat-card">
            <div class="card h-100 border-0 shadow-sm" style="border-left: 4px solid #0d6efd !important; border-radius: 10px;">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted text-uppercase small fw-bold mb-1">Học viên của tôi</p>
                        <h3 class="fw-bold text-dark mb-0"><?php echo $tong_so_hoc_vien_giang_day??0; ?></h3>
                        <small class="text-primary fw-bold"><i class="fa-solid fa-arrow-trend-up"></i> +<?php echo $so_hoc_vien_tang_trong_tuan??0; ?> em tuần này</small>
                    </div>
                    <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle">
                        <i class="fa-solid fa-users fa-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3 stat-card">
            <div class="card h-100 border-0 shadow-sm" style="border-left: 4px solid #ffc107 !important; border-radius: 10px;">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted text-uppercase small fw-bold mb-1">Lớp đang dạy</p>
                        <h3 class="fw-bold text-dark mb-0"><?php echo $so_lop_giang_day??0; ?></h3>
                        <a href="<?php echo _WEB_ROOT . "/giaovien/lophoc/index"; ?>" class="text-warning fw-bold text-decoration-none"><i class="fas fa-external-link-alt"></i> Xem chi tiết</a>
                    </div>
                    <div class="bg-warning bg-opacity-10 text-warning p-3 rounded-circle">
                        <i class="fa-solid fa-chalkboard fa-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3 stat-card">
            <div class="card h-100 border-0 shadow-sm" style="border-left: 4px solid #198754 !important; border-radius: 10px;">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted text-uppercase small fw-bold mb-1">Câu hỏi đang biên soạn</p>
                        <h3 class="fw-bold mb-0"><?php echo $so_cau_hoi_dang_bien_soan??0; ?></h3>
                        <a href="<?php echo _WEB_ROOT . "/giaovien/cauhoi/index?trangthai=Bản+nháp&giaovienbiensoan=" . ($ma_giao_vien??""); ?>" class="text-success fw-bold text-decoration-none"><i class="fa-solid fa-pen"></i> Tiếp tục chỉnh sửa</a>
                    </div>
                    <div class="bg-success bg-opacity-10 text-success p-3 rounded-circle">
                        <i class="fa-solid fa-file-pen fa-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3 stat-card">
            <div class="card h-100 border-0 shadow-sm" style="border-left: 4px solid #dc3545 !important; border-radius: 10px;">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted text-uppercase small fw-bold mb-1">Đề thi của tôi</p>
                        <h3 class="fw-bold text-dark mb-0"><?php echo $so_de_thi_da_tao??0; ?></h3>
                        <a href="<?php echo _WEB_ROOT . "/giaovien/dethi/index?giaovienbiensoan=" . ($ma_giao_vien??""); ?>" class="text-danger fw-bold text-decoration-none"><i class="fa-solid fa-eye"></i> Xem chi tiết</a>

                    </div>
                    <div class="bg-danger bg-opacity-10 text-danger p-3 rounded-circle">
                        <i class="fa-solid fa-folder-open fa-xl"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 10px;">
                <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 text-dark"><i class="fas fa-file-alt text-primary me-2"></i>Đề thi đã tạo gần đây</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">Tên đề thi</th>
                                    <th>Môn học</th>
                                    <th>Thời gian tạo</th>
                                    <th>Trạng thái</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                if(isset($dsDeGanDay)){
                                    foreach($dsDeGanDay as $dethi){ ?>
                                    <tr>
                                        <td class="ps-3 fw-bold text-primary"><?php echo $dethi['Tendethi']??""; ?></td>
                                        <td><span class="fw-bold"><?php echo $dethi['Tenmonhoc']; ?></span></td>
                                        <td><?php echo time_elapsed_string($dethi['Ngaytao']); ?></td>
                                        <?php 
                                            $bg = "badge bg-success";
                                            if($dethi['Trangthai'] == "Bản nháp"){
                                                $bg = "badge bg-secondary";
                                            }
                                            if($dethi['Trangthai'] == "Lưu trữ"){
                                                $bg = "badge bg-dark";
                                            }
                                        ?>
                                        <td><span class="<?php echo $bg; ?>">
                                            <?php echo $dethi['Trangthai']; ?></span>
                                        </td>
                                    </tr>
                                <?php     
                                } }?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm" style="border-radius: 10px; border-top: 3px solid #dc3545 !important;">
                <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 text-dark"><i class="fa-solid fa-history text-muted me-2"></i>Nộp bài gần đây</h5>
                    <a href="#" class="text-decoration-none small text-primary">Xem log →</a>
                </div>
                <div class="card-body pt-0">
                    <div class="d-flex flex-column gap-3">
                        <?php 
                            if(isset($ket_qua_lam_de_gan_day)){
                                foreach($ket_qua_lam_de_gan_day as $ket_qua){ ?>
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
                                        Học viên <strong><?php echo $ket_qua['Tenhocvien']; ?></strong> 
                                        hoàn thành đề <strong><?php echo $ket_qua['Tendethi']?></strong> – đạt 
                                        <span class="<?php echo $diem_color; ?> fw-bold"><?php echo $ket_qua['Tongdiem'] ?>/10</span>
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
</div>