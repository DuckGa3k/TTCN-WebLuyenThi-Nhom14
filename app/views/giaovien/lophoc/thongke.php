<?php 
  if(!isset($duoc_giang_day)){
      exit;
  }
  if($duoc_giang_day === false){ 
    echo "<p class='mt-2 fs-3 fw-bold text-center'>Thầy/Cô không có quyền truy cập lớp không được phân công giảng dạy</p>"; 
    exit;
  }
?>