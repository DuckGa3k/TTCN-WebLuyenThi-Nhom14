<!-- <?php print_r($pagination_info??""); ?> -->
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
//   echo "<pre>"; print_r($_GET); echo "</pre>";
  if(!isset($dsDeThi)){ 
    echo "<p class='mt-2 fs-3 fw-bold text-center'>Lỗi dữ liệu</p>"; 
    exit;
  }
?>
<?php 
  // Xác định giá trị của cột STT và gán các giá trị cho việc phân trang
  $trang_hien_tai = $pagination_info['trang_hien_tai']??1;;
  $so_ban_ghi_moi_trang = $pagination_info['so_ban_ghi_moi_trang']??5;
  $so_trang = $pagination_info['so_trang']??1;
  $stt_table = ($trang_hien_tai-1) * $so_ban_ghi_moi_trang + 1;
  $stt_card = $stt_table;
?>
<!-- Bộ lọc Đề thi -->
<div class="card shadow-sm border-0 mt-3 mb-4">
    <div class="card-body p-4">
        <form id="filter-form" class="mx-auto">
            <!-- Thanh tìm kiếm chính -->
            <div class="row mb-4">
                <div class="col-md-10">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="fa-solid fa-magnifying-glass text-muted"></i>
                        </span>
                        <input type="text" class="form-control border-start-0 ps-0" name="tendethi"
                               placeholder="Nhập tên đề thi cần tìm..." id="searchContent">
                    </div>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fa-solid fa-filter me-1"></i> <span class="d-md-none d-lg-inline">Lọc</span>
                    </button>
                </div>
            </div>

            <div class="row g-3">
                <!-- Dropdowns -->
                <div class="col-md-6">
                    <label class="form-label fw-bold small">Môn học</label>
                    <select class="form-select" name="monhoc" id="filterSubject">
                        <option value="">-- Tất cả môn học --</option>
                        <?php if(isset($dsMonHoc)){ foreach($dsMonHoc as $monhoc){ ?>
                        <option value="<?php echo htmlspecialchars($monhoc["Mamonhoc"]); ?>"><?php echo  htmlspecialchars($monhoc["Tenmonhoc"]); ?></option>
                        <?php }} ?>
                    </select>
                </div>

                <!-- Checkboxes: Độ khó -->
                <div class="col-md-6">
                    <label class="form-label fw-bold small d-block">Độ khó</label>
                    <div class="d-flex flex-wrap gap-3 mt-1">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="dokho[]" value="Dễ" id="diffDe">
                            <label class="form-check-label" for="diffDe">Dễ</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="dokho[]" value="Trung bình" id="diffTB">
                            <label class="form-check-label" for="diffTB">Trung bình</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="dokho[]" value="Khó" id="diffKho">
                            <label class="form-check-label" for="diffKho">Khó</label>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold small">Trạng thái</label>
                    <select class="form-select" name="trangthai" id="filterStatus">
                        <option value="" selected>-- Tất cả trạng thái --</option>
                        <option value="Bản nháp">Bản nháp</option>
                        <option value="Đã phát hành">Đã phát hành</option>
                        <option value="Lưu trữ">Lưu trữ</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold small">Tác giả biên soạn</label>
                    <select class="form-select" name="giaovienbiensoan" id="filterAuthor">
                        <option value="" selected>-- Tất cả giáo viên --</option>
                        <?php 
                        if(isset($dsGiaoVien)){ 
                            foreach($dsGiaoVien as $giaovien){
                                if(isset($_SESSION['ma_giao_vien'])){
                                    if($giaovien["Magiaovien"] == $_SESSION['ma_giao_vien']){
                                        echo '<option value="' . htmlspecialchars($giaovien["Magiaovien"]) . '">' . htmlspecialchars($giaovien["Tengiaovien"]) . ' (Tôi)</option>';
                                    }else{
                                        echo '<option value="' . htmlspecialchars($giaovien["Magiaovien"]) . '">' . htmlspecialchars($giaovien["Tengiaovien"]) . '</option>';
                                    }
                                }else{
                                    echo '<option value="' . htmlspecialchars($giaovien["Magiaovien"]) . '">' . htmlspecialchars($giaovien["Tengiaovien"]) . '</option>';
                                } 
                            }
                        } 
                        ?>
                    </select>
                </div>
            </div>
            <!-- Nút Reset -->
            <div class="mt-4 pt-3 border-top d-flex justify-content-between align-items-center">
                <div id="resultCount" class="mx-auto text-success">
                    <?php 
                        $so_de_thi = $so_de_thi??0;
                        if(isset($is_filterd)){
                            if($is_filterd){
                                echo "<strong>Đã tìm thấy " . $so_de_thi . " đề thi phù hợp với điều kiện lọc!</strong>";
                            }
                        } 
                    ?>
                </div>
                <button type="reset" class="btn btn-outline-secondary btn-sm" id="btnReset">
                    <i class="fa-solid fa-rotate-left me-1"></i> Hủy bộ lọc
                </button>
            </div>
        </form>
    </div>
</div>
<div class="row mb-2 mx-auto" style="width:95%">
    <div class="col-8 col-sm-6 col-md-4 col-lg-3 col-xl-2 mx-auto mx-lg-0 p-0">
        <a href="<?php echo _WEB_ROOT . "/giaovien/dethi/taodethi"; ?>" class="btn btn-primary w-100">
            <i class="fa-solid fa-circle-plus me-2"></i>Tạo đề thi
        </a>
    </div>
</div>
<!-- Hiển thị dạng bảng từ breakpoint lg -->
<table id="table-de-thi" class="d-none d-lg-table table mx-auto mt-2 text-start">
  <thead>
    <tr>
      <th scope="col">STT</th>
      <th scope="col">Tên đề thi</th>
      <th scope="col">Môn học</th>
      <th scope="col">Độ khó</th>
      <th scope="col">Thời gian làm</th>
      <th scope="col">Thời gian bắt đầu</th>
      <th scope="col">Thời gian kết thúc</th>
      <th scope="col">Ngày tạo</th>
      <th scope="col">Trạng thái</th>
      <th scope="col">Giáo viên biên soạn</th>
      <th scope="col" class="text-center">Hành động</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach($dsDeThi as $dethi){ ?>
    <tr>
      <td scope="row"><?php echo $stt_table; ?></td>
      <td scope="row" class="text-truncate" style="max-width: 150px;"><?php echo isset($dethi['Tendethi'])?strip_tags($dethi['Tendethi']):""; ?></td>
      <td scope="row"><?php echo isset($dethi['Monhoc'])?htmlspecialchars($dethi['Monhoc']):""; ?></td>
      <td scope="row"><?php echo isset($dethi['Dokho'])?htmlspecialchars($dethi['Dokho']):""; ?></td>
      <td scope="row"><?php echo isset($dethi['Thoigianlam'])?htmlspecialchars($dethi['Thoigianlam']):""; ?></td>
      <td scope="row"><?php echo isset($dethi['Thoigianbatdau'])?htmlspecialchars($dethi['Thoigianbatdau']):""; ?></td>
      <td scope="row"><?php echo isset($dethi['Thoigianketthuc'])?htmlspecialchars($dethi['Thoigianketthuc']):""; ?></td>
      <td scope="row"><?php echo isset($dethi['Ngaytao'])?htmlspecialchars($dethi['Ngaytao']):""; ?></td>
      <td scope="row"><?php echo isset($dethi['Trangthai'])?htmlspecialchars($dethi['Trangthai']):""; ?></td>
      <td scope="row"><?php echo isset($dethi['Giaovienbiensoan'])?htmlspecialchars($dethi['Giaovienbiensoan']):""; ?></td>
      <td scope="row"> 
        <div class="dropdown d-flex justify-content-center">
          <button class="btn dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fa-solid fa-ellipsis-vertical"></i>
          </button>
          <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
            <li><a href="<?php echo _WEB_ROOT . "/giaovien/dethi/chitietdethi/" . $dethi['Madethi'] ?>" class="btn dropdown-item">Xem chi tiết</a></li>
            <li><a href="<?php echo _WEB_ROOT . "/giaovien/dethi/suadethi/" . $dethi['Madethi'] ?>" target="_blank" class="btn dropdown-item">Chỉnh sửa</a></li>
            <li><button class="dropdown-item btn-delete" data-exams-id="<?php echo htmlspecialchars($dethi['Madethi']); ?>">Xóa</button></li>
            <li><button class="dropdown-item btn-copy" data-exams-id="<?php echo htmlspecialchars($dethi['Madethi']); ?>">Tạo bản sao</button></li>
          </ul>
        </div>
      </td>
    </tr>
    <?php $stt_table++; } ?>
  </tbody>
</table>
<div id="list-de-thi" class="d-lg-none mx-auto">
     <div class="col-12 col-xl-6">
      <?php foreach($dsDeThi as $dethi){ ?>
        <div class="card shadow-sm mb-3" style="border-radius: 10px;">
            <div class="card-body p-3">
                <div class="mb-3">
                    <p class="mb-1">
                        <strong>STT:</strong> <?php echo $stt_card; ?>
                    </p>
                    <p class="mb-1 nd-truncate" style="text-align: justify;">
                        <strong>Tên đề thi:</strong> <?php echo isset($dethi['Tendethi'])?strip_tags($dethi['Tendethi']):""; ?>
                    </p>
                    <p class="mb-1">
                        <strong>Môn học:</strong> <?php echo isset($dethi['Monhoc'])?htmlspecialchars($dethi['Monhoc']):""; ?>
                    </p>
                    <p class="mb-1">
                        <strong>Độ khó:</strong> <?php echo isset($dethi['Dokho'])?htmlspecialchars($dethi['Dokho']):""; ?>
                    </p>
                    <p class="mb-1">
                        <strong>Thời gian làm:</strong> <?php echo isset($dethi['Thoigianlam'])?htmlspecialchars($dethi['Thoigianlam']):""; ?>
                    </p>
                    <p class="mb-1">
                        <strong>Thời gian bắt đầu:</strong> <?php echo isset($dethi['Thoigianbatdau'])?htmlspecialchars($dethi['Thoigianbatdau']):""; ?>
                    </p>
                    <p class="mb-1">
                        <strong>Thời gian kết thúc:</strong> <?php echo isset($dethi['Thoigiankettthuc'])?htmlspecialchars($dethi['Thoigiankettthuc']):""; ?>
                    </p>
                    <p class="mb-1">
                        <strong>Ngày tạo:</strong> <?php echo isset($dethi['Ngaytao'])?htmlspecialchars($dethi['Ngaytao']):""; ?>
                    </p>
                    <?php 
                        $color = "";
                        switch($dethi['Trangthai']){
                            case "Bản nháp": $color = "style='color: #F39C12;'";break;
                            case "Đã phát hành": $color = "style='color: #00ff3c;'";break;
                            case "Lưu trữ": $color = "style='color: #7F8C8D;'";break;
                            default: $color = "text-secondary";
                        } 
                    ?>
                    <p class="mb-1">
                        <strong>Trạng thái: </strong><span <?php echo $color; ?>><?php echo isset($dethi['Trangthai'])?htmlspecialchars($dethi['Trangthai']):""; ?></span> 
                    </p>
                    <p class="mb-1">
                        <strong>Giáo viên biên soạn:</strong> <?php echo isset($dethi['Giaovienbiensoan'])?htmlspecialchars($dethi['Giaovienbiensoan']):""; ?>
                    </p>
                    <div class="dropdown">
                      <button class="btn btn-primary dropdown-toggle w-100" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Tùy chọn
                      </button>
                      <ul class="dropdown-menu">
                        <li><a href="<?php echo _WEB_ROOT . "/giaovien/dethi/chitietdethi/" . $dethi['Madethi'] ?>" class="btn dropdown-item">Xem chi tiết</a></li>
                        <li><a href="<?php echo _WEB_ROOT . "/giaovien/dethi/suadethi/" . $dethi['Madethi'] ?>" target="_blank" class="btn dropdown-item">Chỉnh sửa</a></li>
                        <li><button class="dropdown-item btn-delete" data-exams-id="<?php echo htmlspecialchars($dethi['Madethi']); ?>">Xóa</button></li>
                        <li><button class="dropdown-item btn-copy" data-exams-id="<?php echo htmlspecialchars($dethi['Madethi']); ?>">Tạo bản sao</button></li>
                      </ul>
                    </div>
                </div>
            </div>
        </div>
      <?php $stt_card++; } ?>
    </div>
</div>
<?php 
  //Dùng để giữ lại thông tin về điều kiện tìm kiếm khi chuyển trang
  $params = $_GET;
  unset($params['page']);
  $query_string = http_build_query($params);
  $search_string = !empty($query_string)?("&" . $query_string):""; //nếu ko tìm kiếm gì thì ko nối thêm gì vào URL 
 ?>
<div id="my-pagination" class="d-flex flex-wrap justify-content-center gap-3 mt-3">
  <a href="<?php echo (_WEB_ROOT . "/giaovien/dethi/index/?page=1" . $search_string); ?>" class="pagination-arrow p-2 px-3 d-flex align-items-center 
          border border-secondary rounded text-dark text-decoration-none"><i class="fa fa-angle-double-left fs-3"></i></a>
    <!-- chặn tương tác khi ở trang đầu -->
  <?php if ($trang_hien_tai <= 1) { ?>
      <a class="disabled-pagination-item p-2 px-3 d-flex align-items-center border border-secondary
          rounded text-dark text-decoration-none"><i class="fa fa-angle-left fs-3"></i></a>
  <?php }else{ ?>
      <a href="<?php echo _WEB_ROOT . "/giaovien/dethi/index/?page=" . ($trang_hien_tai - 1) . $search_string; ?>" class="pagination-arrow p-2 px-3 d-flex align-items-center 
          border border-secondary rounded text-dark text-decoration-none"><i class="fa fa-angle-left fs-3"></i></a>
  <?php } ?>
  <?php for ($i = 1; $i <= $so_trang; $i++) { ?>
      <a href="<?php echo _WEB_ROOT . "/giaovien/dethi/index/?page=" . $i . $search_string; ?>" class="pagination-item d-none p-1 px-3 
          border border-secondary rounded fs-4 text-dark text-decoration-none"><?php echo $i; ?></a>
  <?php } ?>
  <!-- chặn tương tác khi ở trang cuối -->
  <?php if ($trang_hien_tai >= $so_trang) { ?>
      <a class="disabled-pagination-item p-2 px-3 d-flex align-items-center border border-secondary
          rounded text-dark text-decoration-none"><i class="fa fa-angle-right fs-3"></i></a>
  <?php }else{ ?>
      <a href="<?php echo _WEB_ROOT . "/giaovien/dethi/index/?page=" . ($trang_hien_tai + 1) . $search_string; ?>" class="pagination-arrow p-2 px-3 d-flex align-items-center 
          border border-secondary rounded text-dark text-decoration-none"><i class="fa fa-angle-right fs-3"></i></a>
  <?php } ?>
  <a href="<?php echo _WEB_ROOT . "/giaovien/dethi/index/?page=" . $so_trang . $search_string; ?>" class="pagination-arrow p-2 px-3 d-flex align-items-center 
          border border-secondary rounded text-dark text-decoration-none"><i class="fa fa-angle-double-right fs-3"></i></a>
</div>

<!-- Modal xác nhận xóa đề thi  -->
<div class="modal fade" id="deleteModal" tabindex="-1">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Xác nhận xóa</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="deleteModalContent">
        
      </div>
      <div class="modal-footer">
        <button id="btn-confirm-delete" data-id="" type="button" class="btn btn-danger">Xác nhận</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal xác nhận tạo bản sao đề thi  -->
<div class="modal" id="copyModal" tabindex="-1">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Xác nhận xóa</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="copyModalContent">
        
      </div>
      <div class="modal-footer">
        <button id="btn-confirm-copy" data-id="" type="button" class="btn btn-primary">Xác nhận</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
      </div>
    </div>
  </div>
</div>
<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1060; ">
  <div id="taoBanSaoThanhCongToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="toast-header">
      <strong class="me-auto">Thông báo</strong>
      <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
    <div class="toast-body">
    </div>
  </div>
</div>

<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1060; ">
  <div id="xoaThanhCongToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="toast-header">
      <strong class="me-auto">Thông báo</strong>
      <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
    <div class="toast-body">
    </div>
  </div>
</div>