<?php
    $isLoggedIn   = isset($_SESSION['student_logged_in']) && $_SESSION['student_logged_in'] === true;
    $display_name = htmlspecialchars($_SESSION['user_display'] ?? '');
    // Tạo initials (chữ cái đầu) nếu đã đăng nhập
    $initials     = $isLoggedIn ? mb_strtoupper(mb_substr($display_name, 0, 2, 'UTF-8'), 'UTF-8') : '';
?>
<header class="proex-header">

    <div class="container">

        <nav class="navbar navbar-expand-lg navbar-dark py-3">

            <!-- LOGO -->
            <a class="navbar-brand proex-logo" href="<?= _WEB_ROOT ?>/TrangChuController">
                <i class="fas fa-graduation-cap"></i>
                <span>ProEx</span>
            </a>

            <!-- MOBILE BUTTON -->
            <button class="navbar-toggler border-0 shadow-none"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarProEx">

                <i class="fas fa-bars"></i>

            </button>

            <!-- MENU -->
            <div class="collapse navbar-collapse" id="navbarProEx">

                <ul class="navbar-nav mx-auto">

                    <li class="nav-item">
                        <a class="nav-link active" href="<?= _WEB_ROOT ?>/ttcn-webluyenthi-nhom14/web/trangchu">
                            Trang chủ
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="<?= _WEB_ROOT ?>/DeThiControll">
                            Đề thi
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#monhoc">
                            Môn học
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            Xếp hạng
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            Thành tích
                        </a>
                    </li>

                </ul>

                <!-- RIGHT -->
                <div class="d-flex align-items-center gap-3">
                    <?php if ($isLoggedIn): ?>
                        <!-- Hiển thị khi đã đăng nhập -->
                       >
                            <div class="hocvien-badge d-flex align-items-center gap-2 bg-dark bg-opacity-25 p-1 pe-3 rounded-pill">
                                <div class="hocvien-avatar bg-warning text-dark rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 35px; height: 35px; font-size: 12px;">
                                    <?= $initials ?>
                                </div>
                                <span class="hocvien-name text-white small fw-500"><?= $display_name ?></span>
                            </div>
                            <a href="<?= _WEB_ROOT ?>/logout" class="text-white-50 ms-2" title="Đăng xuất">
                                <i class="fas fa-sign-out-alt"></i>
                            </a>
                        </div>
                    <?php else: ?>
                        <!-- Hiển thị khi chưa đăng nhập -->
                         <div class="d-flex align-items-center gap-2">
                            <a href="<?= _WEB_ROOT ?>/login" class="btn-login">
                                Đăng nhập
                             </a>
                        </div>
                         <div class="d-flex align-items-center gap-2">
                            <a href="<?= _WEB_ROOT ?>/DeThiController" class="btn-register">
                                Bắt đầu học
                            </a>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

            </div>

        </nav>

    </div>

</header>