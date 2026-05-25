<?php
$isLoggedIn   = isset($_SESSION['student_logged_in']) && $_SESSION['student_logged_in'] === true;
$display_name = htmlspecialchars($_SESSION['user_display'] ?? '');
$avatar       = $_SESSION['user_avatar'] ?? ''; // Lấy đường dẫn avatar từ session
$avatar_colors = ['bg-primary', 'bg-secondary', 'bg-success', 'bg-danger', 'bg-warning', 'bg-info', 'bg-dark'];
$selected_avatar_color = $avatar_colors[crc32($display_name) % count($avatar_colors)]; // Chọn màu ngẫu nhiên dựa trên tên hiển thị
$random_color_class = $avatar_colors[array_rand($avatar_colors)]; // Chọn màu ngẫu nhiên từ danh sách
?>
<?php

$currentUrl = $_SERVER['REQUEST_URI'];

function activeMenu($keyword)
{
    global $currentUrl;

    return strpos($currentUrl, $keyword) !== false
        ? 'active'
        : '';
}
?>
<header class="proex-header">

    <div class="container">

        <nav class="navbar navbar-expand-lg navbar-dark py-3">

            <!-- LOGO -->
            <a class="navbar-brand proex-logo" href="<?= _WEB_ROOT ?>/web/trangchu">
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
                        <a class="nav-link <?= activeMenu('/web/trangchu') ?>"
                            href="<?= _WEB_ROOT ?>/web/trangchu">
                            Trang chủ
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= activeMenu('/DeThiController') ?>"
                            href="<?= _WEB_ROOT ?>/DeThiController">
                            Đề thi
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="<?= _WEB_ROOT ?>/web/trangchu#monhoc">
                            Môn học
                        </a>
                    </li>

                    <a class="nav-link <?= activeMenu('/HoSoCaNhanController') ?>"
                        href="<?= _WEB_ROOT ?>/HoSoCaNhanController">
                        Hồ sơ
                    </a>

                    <li class="nav-item">
                        <a class="nav-link" href="<?= _WEB_ROOT ?>/web/trangchu#thanhtich">
                            Thành tích
                        </a>
                    </li>
                    <a class="nav-link <?= activeMenu('/HoSoCaNhanController') ?>"
                        href="<?= _WEB_ROOT ?>/DashboardController">
                        Thống kê học tập
                    </a>
                </ul>

                <!-- RIGHT -->
                <div class="d-flex align-items-center gap-3">
                    <?php if ($isLoggedIn): ?>
                        <!-- Hiển thị khi đã đăng nhập -->
                        <div class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center gap-2"
                                href="#"
                                role="button"
                                id="dropdownMenuLink"
                                data-bs-toggle="dropdown"
                                aria-expanded="false">
                                <span class="avatar">
                                    <?php if (!empty($avatar)): ?>
                                        <img src="<?= htmlspecialchars($avatar) ?>" alt="Avatar" class="avatar">
                                    <?php else: ?>
                                        <div class="avatar <?= $selected_avatar_color ?> text-white d-flex justify-content-center align-items-center">
                                            <i class="fas fa-user"></i>
                                        </div>
                                    <?php endif; ?>
                                </span>
                                <span><?= $display_name ?></span>
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                <li>
                                    <a class="dropdown-item" href="<?= _WEB_ROOT ?>/HoSoCaNhanController">
                                        <i class="fas fa-user"></i> Hồ sơ cá nhân
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="<?= _WEB_ROOT ?>/logout">
                                        <i class="fas fa-sign-out-alt"></i> Đăng xuất
                                    </a>
                                </li>
                            </ul>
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
                    <?php endif; ?>
                </div>

            </div>

        </nav>

    </div>

</header>