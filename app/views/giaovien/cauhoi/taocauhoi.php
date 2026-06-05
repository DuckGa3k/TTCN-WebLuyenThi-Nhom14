<?php 
    if(!isset($da_dang_nhap)){
        exit;
    }
    if($da_dang_nhap === false){
        echo "<p class='mt-2 fs-3 fw-bold text-center'>Thầy/Cô cần đăng nhập để sử dụng chức năng</p>"; 
        exit;
    }
?>
<div class="container mt-4">
    <h2 class="mb-4">Tạo câu hỏi mới</h2>
    <form action="<?php echo _WEB_ROOT . "/giaovien/cauhoi/postTaoCauHoi" ?>" method="POST" id="form-tao-cau-hoi" enctype="multipart/form-data">
        <!-- Thông tin chung -->
         <!-- Nội dung câu hỏi -->
        <div class="row mb-3">
            <div class="col-md-12">
                <label class="form-label">Nội dung câu hỏi <span class="text-danger">*</span></label>
                <div id="editor-noidung" style="height: 150px;"></div>
                <small id="error-noi-dung-cau-hoi" class="text-danger"></small>
            </div> 
        </div>
        <!-- Hình ảnh câu hỏi -->
        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Hình ảnh câu hỏi</label>
                <div class="row">
                    <div class="col-9 col-sm-10 col-md-9 col-lg-10"><input id="input-anh-cau-hoi" type="file" class="form-control" name="anh-cau-hoi" accept="image/*"></div>
                    <div class="col-3 col-sm-2 col-md-3 col-lg-2 ps-0 pe-xxl-4">
                        <button id="btn-preview-anh-cau-hoi" type="button" class="btn btn-primary w-100"><i class="fas fa-eye"></i></button>
                    </div>
                </div>
                <small id="error-hinh-anh-cau-hoi" class="text-danger"></small>
            </div>
            <!-- Chuyên đề -->
            <div class="col-md-3">
                <label class="form-label">Chuyên đề <span class="text-danger">*</span></label>
                <select id="select-chuyen-de" class="form-select" name="chuyen-de">
                    <option value="">-- Chọn chuyên đề --</option>
                    <?php if(isset($dsChuyenDe)){ foreach($dsChuyenDe as $chuyende){ ?>
                    <option value="<?php echo isset($chuyende["Machuyende"])?htmlspecialchars($chuyende["Machuyende"]):""; ?>" data-ten-mon-hoc="<?php echo isset($chuyende["Tenmonhoc"])?htmlspecialchars($chuyende["Tenmonhoc"]):""; ?>"><?php echo  isset($chuyende["Tenchuyende"])?htmlspecialchars($chuyende["Tenchuyende"]):""; ?></option>
                    <?php }} ?>
                </select>
                <small id="error-chuyen-de" class="text-danger"></small>
            </div>
            <!-- Môn học -->
            <div class="col-md-3">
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
                    <option value="Nhận biết">Nhận biết</option>
                    <option value="Thông hiểu">Thông hiểu</option>
                    <option value="VD">Vận dụng</option>
                    <option value="VDC">Vận dụng cao</option>
                </select>
                <small id="error-do-kho" class="text-danger"></small>
            </div>
            <!-- Dạng câu hỏi -->
            <div class="col-md-4">
                <label class="form-label">Dạng câu hỏi <span class="text-danger">*</span></label>
                <select class="form-select" name="dang-cau-hoi" id="select-dang-cau-hoi">
                    <option value="Trắc nghiệm" selected>Trắc nghiệm</option>
                    <option value="Điền đáp án">Điền đáp án</option>
                    <option value="Nhận định">Nhận định đúng sai</option>
                </select>
                <small id="error-dang-cau-hoi" class="text-danger"></small>
            </div>
            <!-- Giáo viên biên soạn -->
            <div class="col-md-4">
                <label class="form-label">Giáo viên biên soạn</label>
                <input type="text" class="form-control" value="<?php echo isset($ten_giao_vien)?(htmlspecialchars($ten_giao_vien) . "(Đang đăng nhập)"):"Không tồn tại"; ?> " readonly>
            </div>
        </div>
        <small class="text-danger">*Lưu ý: Thầy/Cô sẽ không thể thay đổi dạng câu hỏi và thêm/xóa đối với dạng nhận định sau khi đã lưu</small>
        <!-- Vùng hiển thị lựa chọn động -->
        <div class="card mb-3 bg-light">
            <div class="card-body" id="dynamic-options-container">
                <!-- Nội dung sẽ thay đổi theo JS dựa trên Dạng câu hỏi -->
            </div>
            <small id="error-lua-chon" class="text-danger"></small>
            <small id="error-dap-an" class="text-danger"></small>
        </div>
        <!-- Lời giải -->
        <div class="row mb-3">
            <div class="col-md-12">
                <label class="form-label">Lời giải (Giải thích)</label>
                <div id="editor-loigiai" style="height: 100px;"></div>
                <small id="error-loi-giai" class="text-danger"></small>
            </div>
        </div>
        <!-- Hình ảnh lời giải -->
        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Hình ảnh lời giải</label>
                <div class="row">
                    <div class="col-9 col-sm-10 col-md-9 col-lg-10"><input id="input-anh-loi-giai" type="file" class="form-control" name="anh-loi-giai" accept="image/*"></div>
                    <div class="col-3 col-sm-2 col-md-3 col-lg-2 ps-0 pe-xxl-4">
                        <button id="btn-preview-anh-loi-giai" type="button" class="btn btn-primary w-100"><i class="fas fa-eye"></i></button>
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
            <button onclick="window.location.reload();" class="btn btn-secondary">Reset</button>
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
        <img id="preview-anh-cau-hoi-img" class="img-fluid">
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
        <h5 class="modal-title">Hình ảnh lời giải</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body d-flex justify-content-center">
        <img id="preview-anh-loi-giai-img" class="img-fluid">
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