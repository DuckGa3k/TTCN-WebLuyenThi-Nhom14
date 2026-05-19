<header class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand d-flex align-items-center" href="<?php echo _WEB_ROOT; ?>/giaovien">
            <img src="<?php echo _WEB_ROOT; ?>/public/assets/images/logo.png" alt="PROEX Logo" height="40" class="me-2">
            <span class="fw-bold d-none d-md-inline">PROEX</span>
        </a>
        <button class="btn btn-outline-light me-3" id="sidebarCollapse"><i class="fas fa-bars"></i></button>
        <div class="ms-auto d-flex align-items-center">
            <div class="dropdown">
    <?php 
    if(isset($da_dang_nhap)){
        if($da_dang_nhap){ ?>
        <a href="#" class="text-white text-decoration-none dropdown-toggle" id="userDropdown" data-bs-toggle="dropdown">
            <i class="fas fa-user-circle me-2"></i><span class="d-none d-md-inline">Xin chào, Giáo viên <?php echo isset($ten_giao_vien)?htmlspecialchars($ten_giao_vien):"Không tồn tại"; ?></span>
        </a>
        <ul class="dropdown-menu dropdown-menu-end shadow border-0">
            <li><a class="dropdown-item" href="<?php echo _WEB_ROOT . "/giaovien/hosocanhan/index"; ?>"><i class="fas fa-user-cog me-2"></i> Hồ sơ</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="<?php echo _WEB_ROOT . "/giaovien/hosocanhan/logout"; ?>"><i class="fas fa-sign-out-alt me-2"></i> Đăng xuất</a></li>
        </ul>
    <?php }else{ ?>
        <a class="btn btn-secondary" href="<?php echo _WEB_ROOT . "/admin/login"; ?>">Đăng nhập</a>
    <?php }} ?>
            </div>
        </div>
    </div>
</header>