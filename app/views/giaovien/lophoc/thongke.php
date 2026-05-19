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
?>