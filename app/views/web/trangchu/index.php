<!-- =========================
 HERO SECTION
========================= -->

<section class="hero-section">

    <div class="hero-blur hero-blur-1"></div>
    <div class="hero-blur hero-blur-2"></div>

    <div class="container">

        <div class="row align-items-center min-vh-100">

            <!-- LEFT -->
            <div class="col-lg-6">

                <div class="hero-content">

                    <span class="hero-badge">
                        #1 Nền tảng luyện thi trực tuyến
                    </span>

                    <h1>
                        Chinh phục điểm
                        <span>9+</span>
                        kỳ thi THPT Quốc Gia
                    </h1>

                    <p>
                        Hệ thống luyện đề thông minh với hàng nghìn đề thi sát thực tế,
                        chấm điểm tự động và lộ trình học cá nhân hóa.
                    </p>

                    <!-- BUTTON -->
                    <div class="hero-buttons">

                        <a href="#" class="btn-start">
                            Học thử miễn phí
                        </a>

                        <a href="#" class="btn-outline-custom">
                            Thi thử ngay
                        </a>

                    </div>

                    <!-- SEARCH -->
                    <form
                        action="<?= _WEB_ROOT ?>/DeThiController"
                        method="GET"
                        class="hero-search">

                        <div class="search-box">

                            <i class="fas fa-search"></i>

                            <input
                                type="text"
                                name="keyword"
                                placeholder="Tìm môn học, đề thi, khóa học...">

                            <button type="submit">
                                Tìm kiếm
                            </button>

                        </div>

                    </form>

                    <!-- STATS -->
                    <div class="hero-stats">

                        <div class="stat-item">

                            <h3>500K+</h3>

                            <span>Học sinh</span>

                        </div>

                        <div class="stat-item">

                            <h3>10K+</h3>

                            <span>Đề thi</span>

                        </div>

                        <div class="stat-item">

                            <h3>95%</h3>

                            <span>Hài lòng</span>

                        </div>

                    </div>

                </div>

            </div>

            <!-- RIGHT -->
            <div class="col-lg-6">

                <div class="hero-image">

                    <div class="hero-card card-1">

                        <i class="fas fa-chart-line"></i>

                        <div>
                            <h5>Tăng 250 điểm</h5>
                            <p>Sau 3 tháng luyện đề</p>
                        </div>

                    </div>

                    <div class="hero-card card-2">

                        <i class="fas fa-medal"></i>

                        <div>
                            <h5>Top 1 nền tảng</h5>
                            <p>Luyện thi THPT</p>
                        </div>

                    </div>

                    <img src="https://cdn-icons-png.flaticon.com/512/3135/3135755.png"
                        alt="PROEX">

                </div>

            </div>

        </div>

    </div>

</section>

<!-- =========================
 CATEGORY
========================= -->

<section 
    class="category-section"
    id="monhoc"
>

    <div class="container">

        <div class="section-header">

            <span>Môn học nổi bật</span>

            <h2>
                Chọn môn học bạn muốn luyện thi
            </h2>

        </div>

        <div class="row g-4">

            <?php foreach ($dsMonHoc as $monHoc): ?>

                <div class="col-lg-4 col-md-6">

                    <a
                        href="<?= _WEB_ROOT ?>/DeThiController?monhoc=<?= $monHoc['Mamonhoc'] ?>"
                        class="category-card-link">

                        <div class="category-card"> 

                            <div class="category-icon blue">

                                <i class="fas fa-book"></i>

                            </div>

                            <h4>
                                <?php echo $monHoc['Tenmonhoc']; ?>
                            </h4>

                            <p>
                                Luyện thi môn
                                <?php echo $monHoc['Tenmonhoc']; ?>
                                với hệ thống đề thi chất lượng cao,
                                cập nhật liên tục theo cấu trúc mới nhất.
                            </p>

                        </div>

                    </a>

                </div>

            <?php endforeach; ?>

        </div>

    </div>

</section>

<!-- =========================
ĐỀ THI MỚI NHẤT
========================= -->

<section class="exam-section">

    <div class="container">

        <div class="section-header">
            <span>Đề thi mới cập nhật</span>
            <h2>Luyện đề mới nhất</h2>
        </div>

        <div class="exam-list">

            <?php foreach ($dsDeThiMoi as $deThi): ?>

                <div class="exam-item">

                    <!-- LEFT -->
                    <div class="exam-left">

                        <div class="exam-free">
                            FREE
                        </div>

                        <div class="exam-content">

                            <div class="exam-tags">
                                <span>Ôn luyện</span>
                                <span><?php echo $deThi['Tenmonhoc']; ?></span>
                            </div>

                            <h3>
                                <?php echo $deThi['Tendethi']; ?>
                            </h3>

                            <p>
                                Có đáp án và lời giải chi tiết sau khi hoàn thành bài thi.
                            </p>

                            <div class="exam-meta">

                                <div>
                                    <i class="fa-solid fa-file-lines"></i>
                                    50 câu hỏi
                                </div>

                                <div>
                                    <i class="fa-regular fa-clock"></i>
                                    90 phút
                                </div>

                                <div>
                                    <i class="fa-solid fa-star"></i>
                                    4.9
                                </div>

                                <div>
                                    <i class="fa-solid fa-pen"></i>
                                    2000+ lượt làm
                                </div>

                            </div>

                        </div>

                    </div>

                    <!-- RIGHT -->
                    <div class="exam-right">

                        <a href="<?php echo _WEB_ROOT; ?>/LamDeThiController/chuanbi/<?php echo $deThi['Madethi']; ?>" class="btn-exam">
                            Làm bài
                        </a>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    </div>

</section>




<!-- =========================
 FEATURES
========================= -->

<section class="feature-section">

    <div class="container">

        <div class="section-header">

            <span>Tính năng nổi bật</span>

            <h2>
                Vì sao học sinh chọn PROEX?
            </h2>

        </div>

        <div class="row g-4">

            <!-- FEATURE -->
            <div class="col-lg-3 col-md-6">

                <div class="feature-card">

                    <div class="feature-icon">
                        <i class="fas fa-database"></i>
                    </div>

                    <h4>10.000+ đề thi</h4>

                    <p>
                        Ngân hàng đề thi khổng lồ được cập nhật liên tục.
                    </p>

                </div>

            </div>

            <!-- FEATURE -->
            <div class="col-lg-3 col-md-6">

                <div class="feature-card">

                    <div class="feature-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>

                    <h4>Chấm điểm tự động</h4>

                    <p>
                        Có đáp án và lời giải ngay sau khi hoàn thành.
                    </p>

                </div>

            </div>

            <!-- FEATURE -->
            <div class="col-lg-3 col-md-6">

                <div class="feature-card">

                    <div class="feature-icon">
                        <i class="fas fa-brain"></i>
                    </div>

                    <h4>Cá nhân hóa</h4>

                    <p>
                        AI đề xuất kiến thức còn yếu cần cải thiện.
                    </p>

                </div>

            </div>

            <!-- FEATURE -->
            <div class="col-lg-3 col-md-6">

                <div class="feature-card">

                    <div class="feature-icon">
                        <i class="fas fa-headset"></i>
                    </div>

                    <h4>Hỗ trợ 24/7</h4>

                    <p>
                        Đội ngũ hỗ trợ luôn sẵn sàng giải đáp.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- =========================
 TOP STUDENT
========================= -->

<section class="student-section" id="thanhtich">

    <div class="container">

        <div class="section-header">

            <span>Thành tích nổi bật</span>

            <h2>
                Học sinh tiêu biểu
            </h2>

        </div>

        <div class="row g-4">

            <!-- ITEM -->
            <div class="col-lg-4">

                <div class="student-card">

                    <img src="https://randomuser.me/api/portraits/women/44.jpg"
                        alt="Student">

                    <h4>Phạm Phúc Đức</h4>

                    <span>30 điểm khối D01</span>

                    <p>
                        “Nhờ PROEX mình luyện đề hiệu quả hơn rất nhiều.”
                    </p>

                </div>

            </div>

            <!-- ITEM -->
            <div class="col-lg-4">

                <div class="student-card">

                    <img src="https://randomuser.me/api/portraits/men/32.jpg"
                        alt="Student">

                    <h4>Mai Tiến Đức</h4>

                    <span>9.0 IELTS</span>

                    <p>
                        “Kho đề IELTS rất sát đề thật và lời giải chi tiết.”
                    </p>

                </div>

            </div>

            <!-- ITEM -->
            <div class="col-lg-4">

                <div class="student-card">

                    <img src="https://randomuser.me/api/portraits/women/68.jpg"
                        alt="Student">

                    <h4>Lê Minh Hiếu</h4>

                    <span>Thủ khoa quốc gia</span>

                    <p>
                        “AI phân tích điểm yếu giúp mình cải thiện nhanh.”
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- =========================
 BLOG
========================= -->

<section class="blog-section">

    <div class="container">

        <div class="section-header">

            <span>Tin tức giáo dục</span>

            <h2>
                Cập nhật mới nhất
            </h2>

        </div>

        <div class="row g-4">

            <!-- BLOG 1 -->
            <div class="col-lg-4">

                <a 
                    href="https://xaydungchinhsach.chinhphu.vn/van-ban-hop-nhat-so-02-vbhn-bgddt-quy-che-thi-tot-nghiep-trung-hoc-pho-thong-119260419130804242.htm"
                    target="_blank"
                    class="blog-link"
                >

                    <div class="blog-card">

                        <img 
                            src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?q=80&w=1200&auto=format&fit=crop"
                            alt="Blog"
                        >

                        <div class="blog-content">

                            <span>
                                12/05/2026
                            </span>

                            <h4>
                                Quy chế thi THPT Quốc Gia mới nhất
                            </h4>

                            <div class="blog-readmore">
                                Xem thêm
                            </div>

                        </div>

                    </div>

                </a>

            </div>



            <!-- BLOG 2 -->
            <div class="col-lg-4">

                <a 
                    href="https://quoctri.edu.vn/bi-quyet-dat-diem-cao-mon-toan-voi-ky-thi-tot-nghiep-thpt/"
                    target="_blank"
                    class="blog-link"
                >

                    <div class="blog-card">

                        <img 
                            src="https://images.unsplash.com/photo-1455390582262-044cdead277a?q=80&w=1200&auto=format&fit=crop"
                            alt="Blog"
                        >

                        <div class="blog-content">

                            <span>
                                10/05/2026
                            </span>

                            <h4>
                                Bí quyết đạt điểm cao môn Toán
                            </h4>

                            <div class="blog-readmore">
                                Xem thêm
                            </div>

                        </div>

                    </div>

                </a>

            </div>



            <!-- BLOG 3 -->
            <div class="col-lg-4">

                <a 
                    href="https://www.thegioididong.com/game-app/top-11-trang-web-tim-tai-lieu-hoc-tap-mien-phi-cho-hoc-sinh-1366743"
                    target="_blank"
                    class="blog-link"
                >

                    <div class="blog-card">

                        <img 
                            src="https://images.unsplash.com/photo-1503676260728-1c00da094a0b?q=80&w=1200&auto=format&fit=crop"
                            alt="Blog"
                        >

                        <div class="blog-content">

                            <span>
                                08/05/2026
                            </span>

                            <h4>
                                Top tài liệu PDF miễn phí nên tải
                            </h4>

                            <div class="blog-readmore">
                                Xem thêm
                            </div>

                        </div>

                    </div>

                </a>

            </div>

        </div>

    </div>

</section>