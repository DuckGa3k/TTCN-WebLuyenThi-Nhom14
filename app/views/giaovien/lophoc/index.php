<?php 
    if(!isset($da_dang_nhap)){
        exit;
    }
    if($da_dang_nhap === false){
        echo "<p class='mt-2 fs-3 fw-bold text-center'>Thầy/Cô cần đăng nhập để sử dụng chức năng</p>"; 
        exit;
    }
?>
<div class="row m-2 g-3">
    <?php 
        if(!isset($dsLopHoc)){
            exit;
        } 
        if(empty($dsLopHoc)){
            echo "<p class='mt-2 fs-3 fw-bold text-center'>Chưa có thông tin giảng dạy của Thầy/Cô</p>"; 
            exit;
        }
    ?>
    <?php foreach($dsLopHoc as $lop){ ?>
    <div class="col-12 col-xl-6">
        <div class="card shadow-sm" style="border-left: 4px solid #198754 !important; border-radius: 10px;">
            <div class="card-body p-4">
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center mb-2">
                    <h5 class="card-title text-primary fw-bold mb-0">
                        <?php echo htmlspecialchars($lop['Tenlop']);  ?>
                    </h5>
                    <span class="text-dark fw-bold">
                        <i class="fas fa-user"></i> <?php echo htmlspecialchars($lop['Sohocvien']); ?> học viên
                    </span>
                </div>

                <div class="mb-3">
                    <p class="text-muted small mb-1">
                        <strong>Môn học:</strong> <?php echo htmlspecialchars($lop['Tenmonhoc']); ?>
                    </p>
                    <p class="text-muted small mb-2">
                        <strong>Mô tả:</strong> <?php echo htmlspecialchars($lop['Mota']); ?>
                    </p>
                   
                    <?php 
                        $bg = "";
                        if($lop['Trangthai'] == 'Đang hoạt động') 
                            $bg = "bg-success"; 
                        else 
                            $bg = "bg-danger"; 
                    ?>
                    <span class="badge bg-opacity-10 text-white <?php echo $bg; ?>">
                        <?php echo htmlspecialchars($lop['Trangthai']); ?>
                    </span>
                </div>

                <hr class="text-muted opacity-25">

                <div class="d-flex align-items-center mt-3">
                    <a href="<?php echo _WEB_ROOT . "/giaovien/lophoc/chitietlop/" . htmlspecialchars($lop['Malop']); ?>" class="btn btn-link text-primary text-decoration-none p-0 me-2 me-sm-4 me-md-5">
                        <i class="fas fa-eye"></i> Xem chi tiết
                    </a>
                    <a href="#" class="btn btn-link text-warning text-decoration-none p-0 me-2 me-sm-4 me-md-5">
                        <i class="fas fa-download"></i> Tải về
                    </a>
                    <a href="<?php echo _WEB_ROOT . "/giaovien/lophoc/thongkelop/" . htmlspecialchars($lop['Malop']); ?>" class="btn btn-link text-info text-decoration-none p-0">
                        <i class="fa-solid fa-chart-column"></i> Thống kê lớp
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php } ?>
</div>
