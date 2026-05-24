<div class="modal fade" id="importHocVienModal" tabindex="-1" aria-labelledby="importHocVienModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="importHocVienForm" action="<?= _WEB_ROOT ?>/admin/hocvien/import" method="POST" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="importHocVienModalLabel">📥 Nhập danh sách học viên từ Excel</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Form chọn file -->
                    <div class="mb-4">
                        <label for="excelFile" class="form-label fw-bold">Chọn file Excel (.xlsx, .xls)</label>
                        <input type="file" class="form-control" id="excelFile" name="excelFile" accept=".xlsx, .xls" required>
                        <div class="form-text mt-2">
                            Bạn chưa có file mẫu? 
                            <a href="<?= _WEB_ROOT ?>/admin/hocvien/exportTemplate" class="text-primary fw-bold text-decoration-none">
                                <i class="bi bi-download me-1"></i>Tải file mẫu tại đây
                            </a>
                        </div>
                    </div>

                    <!-- Progress Bar (Ẩn mặc định) -->
                    <div id="importProgressContainer" class="mb-4 d-none">
                        <div class="progress" style="height: 25px; border-radius: 12px;">
                            <div id="importProgressBar" class="progress-bar progress-bar-striped progress-bar-animated bg-success" 
                                 role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">0%</div>
                        </div>
                        <p id="importStatusText" class="small text-muted mt-2 text-center">Đang tải tệp lên và xử lý dữ liệu...</p>
                    </div>

                    <!-- Ghi chú hướng dẫn -->
                    <div class="bg-light p-3 rounded border">
                        <h6 class="fw-bold mb-2"><i class="bi bi-info-circle me-2"></i>Ghi chú quan trọng:</h6>
                        <ul class="small text-muted mb-0">
                            <li>Đảm bảo định dạng file là Excel (.xlsx hoặc .xls).</li>
                            <li>Tiêu đề các cột bắt buộc (phải chính xác): <code class="text-danger">Mã học viên</code>, <code class="text-danger">Họ tên</code>, <code class="text-danger">Email</code>, <code class="text-danger">Số điện thoại</code>, <code class="text-danger">Ngày sinh</code>, <code class="text-danger">Giới tính</code>, <code class="text-danger">Lớp học</code>.</li>
                            <li>Cột không bắt buộc: <code class="text-primary">Lớp học</code> (Hệ thống sẽ tự động gán vào lớp nếu tên lớp tồn tại).</li>
                            <li>Đảm bảo học viên có độ tuổi từ <strong>15 đến 28 tuổi</strong>.</li>
                            <li>Họ tên không được chứa số hoặc ký tự đặc biệt.</li>
                        </ul>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-success px-4">Bắt đầu Import</button>
                </div>
            </form>
        </div>
    </div>
</div>