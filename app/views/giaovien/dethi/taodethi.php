<?php 
    if(!isset($da_dang_nhap)){
        exit;
    }
    if($da_dang_nhap === false){
        echo "<p class='mt-2 fs-3 fw-bold text-center'>Thầy/Cô cần đăng nhập để sử dụng chức năng</p>"; 
        exit;
    }
?>
<div class="container-fluid py-4">
    <h2 class="mb-4">Tạo đề thi mới</h2>
    <form id="form-tao-de-thi" enctype="multipart/form-data">
        <div class="row">
            <div id="thong-tin-chung" class="col-12 mb-3">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Thông tin chung</h5>
                    </div>
                    <div class="card-body">
                        <!-- Tên đề thi và môn học -->
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label">Tên đề thi *</label>
                                <input type="text" name="ten-de-thi" class="form-control" placeholder="Nhập tên đề thi">
                                <small id="error-ten-de-thi" class="text-danger"></small>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Môn học *</label><br>
                                <select id="select-mon-hoc" name="mon-hoc" class="form-select">
                                    <option value="">-- Chọn môn học --</option>
                                    <?php 
                                    if(isset($dsMonHoc)){
                                        foreach($dsMonHoc as $mon_hoc){
                                            echo '<option value="'. $mon_hoc['Mamonhoc'] .'">'. $mon_hoc['Tenmonhoc'] .'</option>';
                                        }
                                    }  
                                    ?>
                                </select>
                                <small id="error-mon-hoc" class="text-danger"></small>
                            </div>
                            <div class="col-md-4 d-flex flex-column justify-content-center">
                                <label class="form-label">Độ khó *</label>
                                <select id="select-do-kho-de-thi" name="do-kho-de-thi" class="form-select">
                                    <option value="Dễ">Dễ</option>
                                    <option value="Trung bình">Trung bình</option>
                                    <option value="Khó">Khó</option>
                                </select>
                                <small id="error-do-kho-de-thi" class="text-danger"></small>
                            </div>
                        </div>
                        <!-- Thời gian làm và phạm vi (lớp) -->
                        <div class="row mb-3">
                            <div class="col-md-6 d-flex flex-column justify-content-center">
                                <label class="form-label">Thời gian (phút) *</label>
                                <input type="number" name="thoi-gian-lam" class="form-control" min="1">
                                <small id="error-thoi-gian-lam" class="text-danger"></small>
                            </div>
                            <div class="col-md-6 d-flex flex-column justify-content-center">
                                <label class="form-label">Phạm vi (Lớp)<i class="fa-solid fa-circle-exclamation ms-2" title="Danh sách các lớp có quyền truy cập vào đề thi, chỉ học viên trong lớp đó mới được làm đề"></i></label>
                                <div class="dropdown">
                                    <a id="btn-select-lop-hoc" class="btn btn-secondary dropdown-toggle w-100" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        Chọn lớp
                                    </a>
                                    <ul id="ds-checkbox-lop-hoc" class="dropdown-menu p-2">
                                        <!-- Lấy danh sách dựa vào môn học bằng AJAX -->
                                        <li>Thầy/Cô hãy chọn môn học để hệ thống hiển thị lớp phù hợp</li>
                                    </ul>
                                </div>
                                <small id="error-lop-lam-de" class="text-danger"></small>
                            </div>
                        </div>
                        <!-- Thời gian bắt đầu và kết thúc -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Thời gian bắt đầu<i class="fa-solid fa-circle-exclamation ms-2" title="Thầy/Cô có thể để trống trường này nếu đề thi không giới hạn thời gian làm"></i></label>
                                <input type="datetime-local" name="thoi-han-bat-dau" class="form-control">
                                <small id="error-thoi-han-bat-dau" class="text-danger"></small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Thời gian kết thúc<i class="fa-solid fa-circle-exclamation ms-2" title="Thầy/Cô có thể để trống trường này nếu đề thi không giới hạn thời gian làm"></i></label>
                                <input type="datetime-local" name="thoi-han-ket-thuc" class="form-control">
                                <small id="error-thoi-han-ket-thuc" class="text-danger"></small>
                            </div>
                        </div>
                        <!-- Trạng thái (mặc định là bản nháp) và giáo viên biên soạn (mặc định là giáo viên đang đăng nhập) -->
                        <div class="mb-3">
                            <label class="form-label">Mô tả đề thi</label>
                            <textarea name="mo-ta" class="form-control" rows="3"></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <label class="form-label text-muted">Tác giả: <?php if(isset($ten_giao_vien)) echo $ten_giao_vien; ?> (Chỉ đọc)</label>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted">Trạng thái: Bản nháp (Chỉ đọc)</label>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
            <hr>
            <div id="ds-cau-hoi-de-thi" class="col-12">
                <div class="card shadow-sm">
                    <div class="card-header d-flex justify-content-between align-items-center bg-light">
                        <h5 class="mb-0">Danh sách câu hỏi trong đề</h5>
                        <div class="btn-group">
                            <button id="btn-open-modal-chon-cau-hoi" type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalNganHang" disabled>
                                <i class="fas fa-search"></i> Chọn từ ngân hàng
                            </button>
                            <button type="button" id="btn-them-cau-hoi-thu-cong" class="btn btn-outline-success btn-sm" disabled>
                                <i class="fas fa-plus"></i> Thêm câu hỏi mới
                            </button>
                            <button type="button" id="btn-thong-ke-de-thi" class="btn btn-outline-info btn-sm" data-bs-toggle="modal" data-bs-target="#modalThongKeDeThi">
                                <i class="fas fa-plus"></i> Thống kê đề thi
                            </button>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <!-- Đổ dữ liệu câu hỏi vào đây -->
                        <div id="danh-sach-cau-hoi-de-thi" class="list-group list-group-flush p-3">
                            <div class="text-center py-5 text-muted" id="chua-co-cau-hoi-placeholder">
                                <i class="fas fa-file-invoice fa-3x mb-3"></i>
                                <p>Chưa có câu hỏi nào được chọn.</p>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer text-end bg-white">
                        <button type="reset" class="btn btn-secondary">Reset</button>
                        <button type="button" class="btn btn-info">Xem trước đề</button>
                        <button id="btn-save-de-thi" type="button" class="btn btn-primary">Lưu đề thi</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Modal tìm kiếm và chọn câu hỏi từ ngân hàng câu hỏi, giao diện tương tự trang Danh sách câu hỏi -->
<div class="modal fade" id="modalNganHang" tabindex="-1">
    <div class="modal-dialog" style="max-width: 95%;">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ngân hàng câu hỏi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="vung-loc-tai-su-dung">
                    <!-- Bộ lọc Ngân hàng câu hỏi -->
                    <div class="card shadow-sm border-0 mt-3 mb-4">
                        <div class="card-body p-2">
                            <form id="filter-cau-hoi-form" class="mx-auto">
                                <!-- Thanh tìm kiếm chính -->
                                <div class="row mb-4">
                                    <div class="col-md-10">
                                        <div class="input-group">
                                            <span class="input-group-text bg-white border-end-0">
                                                <i class="fa-solid fa-magnifying-glass text-muted"></i>
                                            </span>
                                            <input type="text" class="form-control border-start-0 ps-0" name="noidungcauhoi"
                                                placeholder="Nhập nội dung câu hỏi cần tìm..." id="searchContent">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <button id="btn-filter-cau-hoi" class="btn btn-primary w-100">
                                            <i class="fa-solid fa-filter me-1"></i> <span class="d-md-none d-lg-inline">Lọc</span>
                                        </button>
                                    </div>
                                </div>
                                <input type="hidden" name="monhoc">
                                <input type="hidden" name="trangthai" value="Đã phát hành">
                                <div class="row g-3">
                                    <div class="col-lg-6">
                                        <label class="form-label fw-bold small">Chuyên đề</label>
                                        <select class="form-select" name="chuyende" id="filter-chuyen-de" disabled>
                                            <option value="">Thầy/Cô hãy chọn môn học để hệ thống hiển thị chuyên đề phù hợp</option>
                                        </select>
                                    </div>
                                    <div class="col-lg-6">
                                        <label class="form-label fw-bold small">Tác giả biên soạn</label>
                                        <select class="form-select" name="giaovienbiensoan" id="filterAuthor">
                                            <option value="" selected>-- Tất cả giáo viên --</option>
                                            <?php 
                                            if(isset($dsGiaoVien)){ 
                                                foreach($dsGiaoVien as $giaovien){
                                                    if(isset($_SESSION['ma_giao_vien'])){
                                                        if($giaovien["Magiaovien"] == $_SESSION['ma_giao_vien']){
                                                            echo '<option selected value="' . htmlspecialchars($giaovien["Magiaovien"]) . '">' . htmlspecialchars($giaovien["Tengiaovien"]) . ' (Tôi)</option>';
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
                                    <!-- Checkboxes: Độ khó -->
                                    <div class="col-lg-6">
                                        <label class="form-label fw-bold small d-block">Độ khó</label>
                                        <div class="d-flex flex-wrap gap-3 mt-1">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="dokho[]" value="Nhận biết" id="diffNB">
                                                <label class="form-check-label" for="diffNB">Nhận biết</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="dokho[]" value="Thông hiểu" id="diffTH">
                                                <label class="form-check-label" for="diffTH">Thông hiểu</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="dokho[]" value="VD" id="diffVD">
                                                <label class="form-check-label" for="diffVD">Vận dụng</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="dokho[]" value="VDC" id="diffVDC">
                                                <label class="form-check-label" for="diffVDC">Vận dụng cao</label>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Checkboxes: Dạng câu hỏi -->
                                    <div class="col-lg-6">
                                        <label class="form-label fw-bold small d-block">Dạng câu hỏi</label>
                                        <div class="d-flex flex-wrap gap-3 mt-1">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="dangcauhoi[]" value="Trắc nghiệm" id="typeMulti">
                                                <label class="form-check-label" for="typeMulti">Trắc nghiệm</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="dangcauhoi[]" value="Nhận định" id="typeTF">
                                                <label class="form-check-label" for="typeTF">Nhận định đúng/sai</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="dangcauhoi[]" value="Điền đáp án" id="typeEssay">
                                                <label class="form-check-label" for="typeEssay">Điền đáp án</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Nút Reset -->
                                <div class="mt-4 pt-3 border-top d-flex justify-content-between align-items-center">
                                    <div id="resultCount" class="mx-auto text-success">
                                    </div>
                                    <button type="reset" class="btn btn-outline-secondary btn-sm" id="btnReset">
                                        <i class="fa-solid fa-rotate-left me-1"></i> Hủy bộ lọc
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <hr>
                <div id="danh-sach-cau-hoi-tai-su-dung" style="overflow-y: auto;">
                    <table id="table-cau-hoi" class="table mx-auto mt-2 text-start">
                        <thead>
                            <tr>
                            <th scope="col"><input id="check-all-cau-hoi" type="checkbox"></th>
                            <th scope="col">Nội dung</th>
                            <th scope="col">Chuyên đề</th>
                            <th scope="col">Độ khó</th>
                            <th scope="col">Dạng câu hỏi</th>
                            <th scope="col">Giáo viên biên soạn</th>
                            <th scope="col" class="text-center">Hành động</th>
                            </tr>
                        </thead>
                        <tbody id="table-cau-hoi-body">

                        </tbody>
                    </table>
                </div>
                <div id="my-pagination" class="d-flex flex-wrap justify-content-center gap-3 mt-3">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" id="btn-xac-nhan-them">Thêm vào đề thi</button>
            </div>
        </div>
    </div>
</div>

<!-- Model thống kê đề thi -->
<div class="modal" id="modalThongKeDeThi" tabindex="-1" style="z-index: 2000;">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Thống kê đề thi</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="stat-de-thi-body">
        <p>Tổng số câu: <span id="stat-tong-cau" class="fw-bold">0</span></p>
        <p>Tổng số điểm: <span id="stat-tong-diem" class="fw-bold">0</span></p>
        <p>Tỷ lệ chuyên đề:</p>
        <div id="stat-chuyen-de" class="p-2"> 
        </div>
        <p>Tỷ lệ độ khó:</p>
        <div id="stat-do-kho" class="p-2"> 
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>


<!-- Modal xem chi tiết câu hỏi, tái sử dụng từ Danh sách câu hỏi -->
<div class="modal" id="detailModal" tabindex="-1" style="z-index: 2000;">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Chi tiết câu hỏi</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="modalContent">
        <div class="text-center">
            <div class="spinner-border text-primary" role="status"></div>
            <p>Đang tải dữ liệu...</p>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Preview ảnh câu hỏi -->
<div class="modal" id="preview-anh-cau-hoi-modal" tabindex="-1">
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
<div class="modal" id="preview-anh-loi-giai-modal" tabindex="-1">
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
<div class="modal" id="preview-cau-hoi-modal" tabindex="-1">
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
