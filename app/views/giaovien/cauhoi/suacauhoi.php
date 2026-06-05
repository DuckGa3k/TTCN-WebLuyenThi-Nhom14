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
  if(!isset($duoc_chinh_sua)){
      exit;
    }
  if($duoc_chinh_sua === false){ 
    echo "<p class='mt-2 fs-3 fw-bold text-center'>Thầy/Cô không có quyển chỉnh sửa câu hỏi câu hỏi do thầy/cô khác biên soạn</p>"; 
    exit;
  } 
  if(!isset($la_ban_nhap)){
      exit;
    }
  if($la_ban_nhap === false){ 
    echo "<p class='mt-2 fs-3 fw-bold text-center'>Thầy/Cô chỉ có thể chỉnh sửa câu hỏi ở trạng thái bản nháp</p>"; 
    exit;
  } 
  if(!isset($cau_hoi)){
    echo "<p class='mt-2 fs-3 fw-bold text-center'>Lỗi dữ liệu</p>"; 
    exit;
  }
?>
<div class="container mt-4">
    <h2 class="mb-4">Sửa câu hỏi</h2>
    <form action="" method="POST" id="form-sua-cau-hoi" enctype="multipart/form-data">
        <!-- Thông tin chung -->
         <!-- Nội dung câu hỏi -->
        <input type="hidden" name='ma-cau-hoi' value="<?php echo $cau_hoi['Macauhoi'] ?>">
        <div class="row mb-3">
            <div class="col-md-12">
                <label class="form-label">Nội dung câu hỏi <span class="text-danger">*</span></label>
                <div id="editor-noidung" style="height: 150px;"></div>
                <textarea id="noi-dung-cau-hoi-raw" class="d-none"><?php echo strip_tags($cau_hoi['Noidung']); ?></textarea>
                <small id="error-noi-dung-cau-hoi" class="text-danger"></small>
            </div> 
        </div>
        <!-- Hình ảnh câu hỏi -->
        <div class="row mb-3">
            <div class="col-lg-6">
                <label class="form-label">Hình ảnh câu hỏi<?php if($cau_hoi['Hinhanh'] !== null) echo '<span class="text-success"> (Câu hỏi này có hình ảnh)'; ?></label>
                <div class="row">
                    <div class="col-8 col-sm-9 col-md-10"><input id="input-anh-cau-hoi" type="file" class="form-control" name="anh-cau-hoi" accept="image/*"></div>
                    <div class="col-4 col-sm-3 col-md-2 d-flex justify-content-center gap-1 ps-0 pe-xxl-4">
                        <button id="btn-preview-anh-cau-hoi" type="button" class="btn btn-primary"><i class="fas fa-eye"></i></button>
                        <button id="btn-remove-anh-cau-hoi" type="button" class="btn btn-danger"><i class="fa-solid fa-x"></i></button>
                        <input type="hidden" name="remove-anh-cau-hoi" value="0">
                    </div>
                </div>
                <small id="error-hinh-anh-cau-hoi" class="text-danger"></small>
            </div>
            <!-- Chuyên đề -->
            <div class="col-lg-3">
                <label class="form-label">Chuyên đề <span class="text-danger">*</span></label>
                <select id="select-chuyen-de" class="form-select" name="chuyen-de">
                    <option value="">-- Chọn chuyên đề --</option>
                    <?php 
                    if(isset($dsChuyenDe)){ 
                      foreach($dsChuyenDe as $chuyende){ 
                        if($chuyende["Machuyende"] == $cau_hoi["Machuyende"]){?>
                          <option selected value="<?php echo isset($chuyende["Machuyende"])?htmlspecialchars($chuyende["Machuyende"]):""; ?>" data-ten-mon-hoc="<?php echo isset($chuyende["Tenmonhoc"])?htmlspecialchars($chuyende["Tenmonhoc"]):""; ?>"><?php echo  isset($chuyende["Tenchuyende"])?htmlspecialchars($chuyende["Tenchuyende"]):""; ?></option>
                    
                    <?php }else{ ?>
                      <option value="<?php echo isset($chuyende["Machuyende"])?htmlspecialchars($chuyende["Machuyende"]):""; ?>" data-ten-mon-hoc="<?php echo isset($chuyende["Tenmonhoc"])?htmlspecialchars($chuyende["Tenmonhoc"]):""; ?>"><?php echo  isset($chuyende["Tenchuyende"])?htmlspecialchars($chuyende["Tenchuyende"]):""; ?></option>
                    <?php }}} ?>
                </select>
                <small id="error-chuyen-de" class="text-danger"></small>
            </div>
            <!-- Môn học -->
            <div class="col-lg-3">
                <label class="form-label">Môn học</label>
                <input id="input-mon-hoc" type="text" class="form-control" readonly disabled>
            </div>
        </div>
        <!-- Độ khó -->
        <div class="row mb-3">
            <div class="col-md-4">
                <label class="form-label">Độ khó <span class="text-danger">*</span></label>
                <select id="select-do-kho" class="form-select" name="do-kho">
                    <option value="">-- Chọn độ khó --</option>
                    <?php 
                      $cac_do_kho = ["Nhận biết"=>"Nhận biết", "Thông hiểu"=>"Thông hiểu", "VD"=>"Vận dụng", "VDC"=>"Vận dụng cao"];
                      foreach($cac_do_kho as $key=>$do_kho){
                        if($key == $cau_hoi['Dokho']){
                          echo '<option value="'. $key .'" selected>'. $do_kho .'</option>';
                        }else{
                          echo '<option value="'. $key .'">'. $do_kho .'</option>';
                        }
                      }
                     ?>
                </select>
                <small id="error-do-kho" class="text-danger"></small>
            </div>
            <!-- Dạng câu hỏi -->
            <div class="col-md-4">
                <label class="form-label">Dạng câu hỏi <span class="text-danger">*</span></label>
                <select class="form-select" name="dang-cau-hoi" id="select-dang-cau-hoi">
                  <?php 
                    $cac_dang_cau_hoi = ["Trắc nghiệm"=>"Trắc nghiệm", "Điền đáp án"=>"Điền đáp án", "Nhận định"=>"Nhận định đúng sai"];
                    foreach($cac_dang_cau_hoi as $key=>$dang_cau_hoi){
                      if($key == $cau_hoi['Dangcauhoi']){
                        echo '<option value="'. $key .'" selected>'. $dang_cau_hoi .'</option>';
                      }
                    }
                   ?>
                </select>
                <small id="error-dang-cau-hoi" class="text-danger"></small>
            </div>
            <!-- Giáo viên biên soạn -->
            <div class="col-md-4">
                <label class="form-label">Giáo viên biên soạn</label>
                <input type="text" class="form-control" value="<?php echo isset($ten_giao_vien)?(htmlspecialchars($ten_giao_vien) . "(Đang đăng nhập)"):"Không tồn tại"; ?> " readonly>
            </div>
        </div>

        <!-- Vùng hiển thị lựa chọn động -->
        <div class="card mb-3 bg-light">
            <div class="card-body" id="dynamic-options-container">
                <?php 
                switch($cau_hoi['Dangcauhoi']){
                  case "Trắc nghiệm": {
                    $label = ["A", "B", "C", "D"];
                    echo '<h5>Các lựa chọn trắc nghiệm</h5>';
                    foreach($cau_hoi['Luachon'] as $index=>$lua_chon){
                      echo '<div class="input-group mb-2">
                      <div class="input-group-text">';
                      if($lua_chon['Ladapandung'] == 1){
                        echo '<input type="radio" name="correct-index" value="'. $lua_chon['Maluachon'] .'" checked> <span class="ms-2">' . $label[$index] . '</span>';
                      }else{
                        echo '<input type="radio" name="correct-index" value="'. $lua_chon['Maluachon'] .'"> <span class="ms-2">' . $label[$index] . '</span>';
                      }
                        
                      echo '</div>
                        <input type="text" class="form-control opt-trac-nghiem" data-id="'.$lua_chon['Maluachon'].'" name="opt-trac-nghiem['.$lua_chon['Maluachon'].']" value="'. $lua_chon['Noidung'] .'">
                      </div>';
                    }   
                    break; 
                  }
                  case "Nhận định":{
                    echo '<div class="d-flex justify-content-between">
                        <h5>Danh sách nhận định</h5>
                    </div>
                    <div id="nhan-dinh-list" class="mt-2">';
                    foreach($cau_hoi['Luachon'] as $index=>$lua_chon){
                      echo '
                        <div class="input-group mb-2 nhandinh-item">
                            <input type="text" class="form-control opt-nhan-dinh" name="opt-nhan-dinh['.$lua_chon['Maluachon'].']" value="'. $lua_chon['Noidung'] .'">
                            <div class="input-group-text">';
                            if($lua_chon['Ladapandung'] == 1){
                              echo '<input checked class="correct-indexes" type="checkbox" name="correct-indexes['.$lua_chon['Maluachon'].']" value="'. $index .'">';
                            }else{
                              echo '<input type="checkbox" class="correct-indexes" name="correct-indexes['.$lua_chon['Maluachon'].']" value="'. $index .'">';
                            }
                                echo '<span class="ms-1">Đáp án đúng</span>
                            </div>
                        </div>';
                    }
                    echo '</div>';
                    break;
                  }
                  case "Điền đáp án":{
                    echo '<h5 class="form-label">Đáp án đúng</h5>
                    <input type="text" class="form-control" name="dap-an-dien" value="'. $cau_hoi['Luachon'][0]['Noidung'] .'">';
                    break;
                  }
                }
                ?>
            </div>
            <small id="error-lua-chon" class="text-danger"></small>
            <small id="error-dap-an" class="text-danger"></small>
        </div>
        <!-- Lời giải -->
        <div class="row mb-3">
            <div class="col-md-12">
                <label class="form-label">Lời giải (Giải thích)</label>
                <div id="editor-loigiai" style="height: 100px;"></div>
                <textarea id="loi-giai-cau-hoi-raw" class="d-none"><?php echo strip_tags($cau_hoi['Loigiai']); ?></textarea>
                <small id="error-loi-giai" class="text-danger"></small>
            </div>
        </div>
        <!-- Hình ảnh lời giải -->
        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Hình ảnh lời giải<?php if($cau_hoi['HinhanhLoigiai'] !== null) echo '<span class="text-success"> (Câu hỏi này có hình ảnh lời giải)'; ?></label>
                <div class="row">
                    <div class="col-8 col-sm-9 col-md-10"><input id="input-anh-loi-giai" type="file" class="form-control" name="anh-loi-giai" accept="image/*"></div>
                    <div class="col-4 col-sm-3 col-md-2 d-flex justify-content-center gap-1 ps-0 pe-xxl-4">
                        <button id="btn-preview-anh-loi-giai" type="button" class="btn btn-primary"><i class="fas fa-eye"></i></button>
                        <button id="btn-remove-anh-loi-giai" type="button" class="btn btn-danger"><i class="fa-solid fa-x"></i></button>
                        <input type="hidden" name="remove-anh-loi-giai" value="0">
                    </div>
                </div>
                <small id="error-hinh-anh-loi-giai" class="text-danger"></small>
            </div>
            <!-- Trạng thái câu hỏi -->
            <div class="col-md-6">
                <label class="form-label">Trạng thái</label>
                <select id="select-trang-thai" class="form-select" name="trang-thai">
                    <option value="Bản nháp">Bản nháp</option>
                    <option value="Đã phát hành">Đã phát hành</option>
                </select>
                <small id="error-trang-thai-cau-hoi" class="text-danger"></small>
            </div>
            
        </div>
        <!-- Các nút thao tác -->
        <hr>
        <div class="mb-5">
            <button type="button" class="btn btn-info" id="btn-preview-cau-hoi">Xem trước</button>
            <button type="submit" class="btn btn-primary" id="btn-luu-cau-hoi">Lưu câu hỏi</button>
            <button onclick="window.reload();" class="btn btn-secondary">Reset</button>
        </div>
    </form>
</div>

<!-- Preview ảnh câu hỏi -->
<div class="modal fade" id="preview-anh-cau-hoi-modal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Hình ảnh câu hỏi</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body d-flex justify-content-center">
        <?php 
        if($cau_hoi['Hinhanh'] !== null) 
          echo '<img id="preview-anh-cau-hoi-img" src='. (_WEB_ROOT . "/" . $cau_hoi['Hinhanh']) .' class="img-fluid">';
        else{
          echo '<img id="preview-anh-cau-hoi-img"  class="img-fluid">';
        }
        ?>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
<!-- Preview ảnh lời giải -->
<div class="modal fade" id="preview-anh-loi-giai-modal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Hình ảnh lời giải
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body d-flex justify-content-center">
        <?php 
        if($cau_hoi['HinhanhLoigiai'] !== null) 
          echo '<img id="preview-anh-loi-giai-img" src='. (_WEB_ROOT . "/" . $cau_hoi['HinhanhLoigiai']) .' class="img-fluid">';
        else{
          echo '<img id="preview-anh-loi-giai-img"  class="img-fluid">';
        }
        ?>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
<!-- Preview toàn bộ thông tin câu hỏi -->
<div class="modal fade" id="preview-cau-hoi-modal" tabindex="-1">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Xem trước câu hỏi</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="modal-cau-hoi-content">

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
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

<!-- Modal xác nhận xóa hình ảnh câu hỏi  -->
<div class="modal" id="remove-anh-cau-hoi-modal" tabindex="-1">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Xác nhận xóa hình ảnh câu hỏi</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p>Thao tác này sẽ xóa hình ảnh câu hỏi hiện có khi thầy/cô lưu, thầy/cô có xác nhận xóa?</p>
        <p class="small text-success">(Ghi chú: Nếu thầy/cô tải ảnh khác lên, hệ thống sẽ ưu tiên ảnh mới)</p>
      </div>
      <div class="modal-footer">
        <button id="btn-confirm-remove-anh-cau-hoi" data-id="" type="button" class="btn btn-danger" data-bs-dismiss="modal">Xác nhận</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal xác nhận xóa hình ảnh lời giải  -->
<div class="modal" id="remove-anh-loi-giai-modal" tabindex="-1">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Xác nhận xóa hình ảnh lời giải</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p>Thao tác này sẽ xóa hình ảnh lời giải hiện có khi thầy/cô lưu, thầy/cô có xác nhận xóa?</p>
        <p class="small text-success">(Ghi chú: Nếu thầy/cô tải ảnh khác lên, hệ thống sẽ ưu tiên ảnh mới)</p>
      </div>
      <div class="modal-footer">
        <button id="btn-confirm-remove-anh-loi-giai" data-id="" type="button" class="btn btn-danger" data-bs-dismiss="modal">Xác nhận</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
      </div>
    </div>
  </div>
</div>