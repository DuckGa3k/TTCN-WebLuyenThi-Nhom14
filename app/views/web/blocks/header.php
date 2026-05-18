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
                        <a class="nav-link active" href="http://localhost/TTCN-WebLuyenThi-Nhom14/TrangChuController/">
                            Trang chủ
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="http://localhost/TTCN-WebLuyenThi-Nhom14/DeThiController/">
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

                    <a href="<?= _WEB_ROOT ?>/login" class="btn-login">
                        Đăng nhập
                    </a>

                    <a href="<?= _WEB_ROOT ?>/DeThiController" class="btn-register">
                        Bắt đầu học
                    </a>

                </div>

            </div>

        </nav>

    </div>

</header>