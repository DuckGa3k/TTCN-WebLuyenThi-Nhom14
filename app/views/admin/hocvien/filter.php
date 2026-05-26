<div class="card mb-4 border-0 shadow-sm" style="border-radius: 12px;">
    <div class="card-body p-4">
        <form action="<?= _WEB_ROOT ?>/admin/hocvien" method="GET">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Họ tên</label>
                    <input type="text" name="search" class="form-control" placeholder="Tên học viên..." value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold">Email</label>
                    <input type="text" name="email" class="form-control" placeholder="Email..." value="<?= htmlspecialchars($_GET['email'] ?? '') ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold">Số điện thoại</label>
                    <input type="text" name="sdt" class="form-control" placeholder="SĐT..." value="<?= htmlspecialchars($_GET['sdt'] ?? '') ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold">Lớp</label>
                    <select name="malop" class="form-select">
                        <option value="">Tất cả lớp</option>
                        <?php if (!empty($listLopHoc)): ?>
                            <?php foreach ($listLopHoc as $lop): ?>
                                <option value="<?= $lop['Malop'] ?>" <?= (isset($_GET['malop']) && $_GET['malop'] == $lop['Malop']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($lop['Tenlop']) ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold">Trạng thái</label>
                    <select name="trangthai" class="form-select">
                        <option value="">Tất cả</option>
                        <option value="Đang hoạt động" <?= (isset($_GET['trangthai']) && $_GET['trangthai'] == 'Đang hoạt động') ? 'selected' : '' ?>>Mở</option>
                        <option value="Khóa" <?= (isset($_GET['trangthai']) && $_GET['trangthai'] == 'Khóa') ? 'selected' : '' ?>>Khóa</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold">Giới tính</label>
                    <select name="gioitinh" class="form-select">
                        <option value="">Tất cả</option>
                        <option value="Nam" <?= (isset($_GET['gioitinh']) && $_GET['gioitinh'] == 'Nam') ? 'selected' : '' ?>>Nam</option>
                        <option value="Nữ" <?= (isset($_GET['gioitinh']) && $_GET['gioitinh'] == 'Nữ') ? 'selected' : '' ?>>Nữ</option>
                    </select>
                </div>
                 <div class="col-md-2">
                    <label class="form-label small fw-bold">Ngày sinh</label>
                    <input type="date" name="ngaysinh" class="form-control" value="<?= htmlspecialchars($_GET['ngaysinh'] ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Sắp xếp</label>
                    <select name="sort" class="form-select">
                        <option value="newest" <?= (isset($_GET['sort']) && $_GET['sort'] == 'newest') ? 'selected' : '' ?>>Mới nhất</option>
                        <option value="oldest" <?= (isset($_GET['sort']) && $_GET['sort'] == 'oldest') ? 'selected' : '' ?>>Cũ nhất</option>
                    </select>
                </div>
            </div>
            <div class="mt-3 d-flex justify-content-end gap-2">
                <a href="<?= _WEB_ROOT ?>/admin/hocvien" class="btn btn-outline-secondary px-4">Hủy bộ lọc</a>
                <button type="submit" class="btn btn-primary px-4">Lọc</button>
            </div>
        </form>
    </div>
</div>

<!-- Hiển thị số lượng kết quả khi có lọc -->
<?php if (!empty($_GET['search']) || !empty($_GET['email']) || !empty($_GET['sdt']) || !empty($_GET['malop']) || !empty($_GET['trangthai']) || !empty($_GET['gioitinh']) || !empty($_GET['ngaysinh']) || !empty($_GET['sort'])): ?>
    <div class="alert alert-light border shadow-sm py-2 mb-4 d-flex align-items-center" style="border-radius: 10px;">
        <span class="small text-muted"> 
            <i class="bi bi-info-circle-fill text-primary me-2"></i>Tìm thấy <strong><?= count($data['listHocVien'] ?? []) ?></strong> kết quả phù hợp.
        </span>
    </div>
<?php endif;?>