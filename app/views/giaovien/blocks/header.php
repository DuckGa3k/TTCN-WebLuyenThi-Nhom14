<header class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container-fluid">
        <button class="btn btn-outline-light me-3" id="sidebarCollapse"><i class="fas fa-bars"></i></button>
        <div class="ms-auto d-flex align-items-center">
            <div class="dropdown">
                <a href="#" class="text-white text-decoration-none dropdown-toggle" id="userDropdown" data-bs-toggle="dropdown">
                    <span class="d-none d-md-inline">Xin chào, Giáo viên <?php echo isset($ten_giao_vien)?htmlspecialchars($ten_giao_vien):"Không tồn tại"; ?></span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                    <li><a class="dropdown-item" href="#"><i class="fas fa-user-cog me-2"></i> Hồ sơ</a></li>
                    <li><a class="dropdown-item" href="#"><i class="fas fa-key me-2"></i> Đổi mật khẩu</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="#"><i class="fas fa-sign-out-alt me-2"></i> Đăng xuất</a></li>
                </ul>
            </div>
        </div>
    </div>
</header>