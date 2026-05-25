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
  if(!isset($duoc_giang_day)){
    exit;
  }
  if($duoc_giang_day === false){ 
    echo "<p class='mt-2 fs-3 fw-bold text-center'>Thầy/Cô không có quyền truy cập lớp không được phân công giảng dạy</p>"; 
    exit;
  }
  if(!isset($dsHocVien)){ 
    echo "<p class='mt-2 fs-3 fw-bold text-center'>Lỗi dữ liệu</p>"; 
    exit;
  }
  $malop = isset($ma_lop)?htmlspecialchars($ma_lop):1; //nếu nhận được giá trị malop từ controller thì gán, ngược lại để bằng 1
?>
<?php 
  // Xác định giá trị của cột STT và gán các giá trị cho việc phân trang
  $trang_hien_tai = $pagination_info['trang_hien_tai']??1;;
  $so_ban_ghi_moi_trang = $pagination_info['so_ban_ghi_moi_trang']??5;
  $so_trang = $pagination_info['so_trang']??1;
  $stt_table = ($trang_hien_tai-1) * $so_ban_ghi_moi_trang + 1;
  $stt_card = $stt_table;
?>
<form action="<?php echo _WEB_ROOT . "/giaovien/lophoc/chitietlop/" . htmlspecialchars($malop); ?>" method="GET" 
class="input-group my-3 mx-auto w-75">
  <input type="search" class="form-control" name="ten-hoc-vien" placeholder="Tìm kiếm học viên theo tên...">
  <button type="submit" class="btn btn-outline-success">Tìm kiếm</button>
  <a href="<?php echo _WEB_ROOT . "/giaovien/lophoc/chitietlop/" . htmlspecialchars($malop); ?>" class="btn btn-outline-secondary">Reset</a>
</form>
<!-- Hiển thị dạng bảng từ breakpoint lg -->
<table id="table-hoc-vien" class="d-none d-lg-table table table-hover mx-auto mt-2 text-start">
  <thead>
    <tr>
      <th scope="col">STT</th>
      <th scope="col">Họ tên</th>
      <th scope="col">Giới tính</th>
      <th scope="col">Email</th>
      <th scope="col">SĐT</th>
      <th scope="col">Ngày sinh</th>
      <th scope="col">Ngày tham gia</th>
      <th scope="col">Trạng thái</th>
      <th scope="col" class="text-center">Hành động</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach($dsHocVien as $hocvien){ ?>
    <tr>
      <td scope="row"><?php echo $stt_table; ?></td>
      <td scope="row"><?php echo isset($hocvien['Hoten'])?htmlspecialchars($hocvien['Hoten']):""; ?></td>
      <td scope="row"><?php echo isset($hocvien['Gioitinh'])?htmlspecialchars($hocvien['Gioitinh']):""; ?></td>
      <td scope="row" class="text-truncate" style="max-width: 200px;"><?php echo $hocvien['Email']??""; ?></td>
      <td scope="row"><?php echo isset($hocvien['SDT'])?htmlspecialchars($hocvien['SDT']):""; ?></td>
      <td scope="row"><?php echo isset($hocvien['Ngaysinh'])?date("d/m/Y", strtotime($hocvien['Ngaysinh'])):""; ?></td>
      <td scope="row"><?php echo isset($hocvien['Ngaythamgia'])?date("d/m/Y", strtotime($hocvien['Ngaythamgia'])):""; ?></td>
      <?php 
          $bg = "";
          if($hocvien['Trangthai'] == 'Đang hoạt động') 
              $bg = "bg-success"; 
          else 
              $bg = "bg-danger"; 
      ?>
      <td scope="row"><span class="badge bg-opacity-10 text-white <?php echo $bg; ?>">
          <?php echo $hocvien['Trangthai']; ?></span>
      </td>
      <td scope="row" style="max-width: 50px;">
        <div class="d-flex justify-content-center"><a href="<?php echo _WEB_ROOT . "/giaovien/lophoc/thongkehocvien/" . $malop . "/" . $hocvien['Mahocvien']; ?>" class="btn"><i class="fa-solid fa-chart-column me-1"></i></a></div>
    </td>
    </tr>
    <?php $stt_table++; } ?>
  </tbody>
</table>
<div id="list-hoc-vien" class="d-lg-none w-75 mx-auto">
     <div class="col-12 col-xl-6">
      <?php foreach($dsHocVien as $hocvien){ ?>
        <div class="card shadow-sm mb-3" style="border-radius: 10px;">
            <div class="card-body p-3">
                <div class="mb-3">
                    <p class="mb-1">
                        <strong>STT:</strong> <?php echo $stt_card; ?>
                    </p>
                    <p class="mb-1">
                        <strong>Họ tên:</strong> <?php echo isset($hocvien['Hoten'])?htmlspecialchars($hocvien['Hoten']):""; ?>
                    </p>
                    <p class="mb-1">
                        <strong>Giới tính:</strong> <?php echo isset($hocvien['Gioitinh'])?htmlspecialchars($hocvien['Gioitinh']):""; ?>
                    </p>
                    <p class="mb-1">
                        <strong>Email:</strong> <?php echo isset($hocvien['Email'])?htmlspecialchars($hocvien['Email']):""; ?>
                    </p>
                    <p class="mb-1">
                        <strong>SĐT:</strong> <?php echo isset($hocvien['SDT'])?htmlspecialchars($hocvien['SDT']):""; ?>
                    </p>
                    <p class="mb-1">
                        <strong>Ngày sinh:</strong> <?php echo isset($hocvien['Ngaysinh'])?date("d/m/Y", strtotime($hocvien['Ngaysinh'])):""; ?>
                    </p>
                    <p class="mb-1">
                        <strong>Ngày tham gia:</strong> <?php echo isset($hocvien['Ngaythamgia'])?date("d/m/Y", strtotime($hocvien['Ngaythamgia'])):""; ?>
                    </p>
                    <?php 
                        $bg = "";
                        if($hocvien['Trangthai'] == 'Đang hoạt động') 
                            $bg = "bg-success"; 
                        else 
                            $bg = "bg-danger"; 
                    ?>
                    <p class="mb-2"><strong>Trạng thái:</strong> 
                        <span class="badge bg-opacity-10 text-white <?php echo $bg; ?>">
                        <?php echo isset($hocvien['Trangthai'])?htmlspecialchars($hocvien['Trangthai']):""; ?></span>
                    </p>
                    <p class="mb-0">
                        <a href="<?php echo _WEB_ROOT . "/giaovien/lophoc/thongkehocvien/" . $malop . "/" . $hocvien['Mahocvien']; ?>" class="btn btn-primary"><i class="fa-solid fa-chart-column me-1"></i><span class="d-none d-xl-inline">Thống kê</span>Thống kê</a>
                    </p>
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
  <a href="<?php echo (_WEB_ROOT . "/giaovien/lophoc/chitietlop/" . $malop . "?page=1" . $search_string); ?>" class="pagination-arrow p-2 px-3 d-flex align-items-center 
          border border-secondary rounded text-dark text-decoration-none"><i class="fa fa-angle-double-left fs-3"></i></a>
    <!-- chặn tương tác khi ở trang đầu -->
  <?php if ($trang_hien_tai <= 1) { ?>
      <a class="disabled-pagination-item p-2 px-3 d-flex align-items-center border border-secondary
          rounded text-dark text-decoration-none"><i class="fa fa-angle-left fs-3"></i></a>
  <?php }else{ ?>
      <a href="<?php echo _WEB_ROOT . "/giaovien/lophoc/chitietlop/" . $malop . "?page=" . ($trang_hien_tai - 1) . $search_string; ?>" class="pagination-arrow p-2 px-3 d-flex align-items-center 
          border border-secondary rounded text-dark text-decoration-none"><i class="fa fa-angle-left fs-3"></i></a>
  <?php } ?>
  <?php for ($i = 1; $i <= $so_trang; $i++) { ?>
      <a href="<?php echo _WEB_ROOT . "/giaovien/lophoc/chitietlop/" . $malop . "?page=" . $i . $search_string; ?>" class="pagination-item d-none p-1 px-3 
          border border-secondary rounded fs-4 text-dark text-decoration-none"><?php echo $i; ?></a>
  <?php } ?>
  <!-- chặn tương tác khi ở trang cuối -->
  <?php if ($trang_hien_tai >= $so_trang) { ?>
      <a class="disabled-pagination-item p-2 px-3 d-flex align-items-center border border-secondary
          rounded text-dark text-decoration-none"><i class="fa fa-angle-right fs-3"></i></a>
  <?php }else{ ?>
      <a href="<?php echo _WEB_ROOT . "/giaovien/lophoc/chitietlop/" . $malop . "?page=" . ($trang_hien_tai + 1) . $search_string; ?>" class="pagination-arrow p-2 px-3 d-flex align-items-center 
          border border-secondary rounded text-dark text-decoration-none"><i class="fa fa-angle-right fs-3"></i></a>
  <?php } ?>
  <a href="<?php echo _WEB_ROOT . "/giaovien/lophoc/chitietlop/" . $malop .  "?page=" . $so_trang . $search_string; ?>" class="pagination-arrow p-2 px-3 d-flex align-items-center 
          border border-secondary rounded text-dark text-decoration-none"><i class="fa fa-angle-double-right fs-3"></i></a>
</div>