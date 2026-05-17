<!-- BANNER -->
<section class="exam-banner">
    <div class="container">

        <span class="banner-tag">
            Kho đề thi chất lượng cao
        </span>

        <h1>
            Danh sách đề thi THPT Quốc Gia
        </h1>

        <p>
            Luyện đề theo từng môn học với giao diện hiện đại,
            chấm điểm tự động và cập nhật liên tục.
        </p>

    </div>
</section>

<!-- FILTER -->
<section class="exam-filter-section">
    <div class="container">

        <div class="exam-filter-box">

            <input type="text"
                placeholder="Tìm kiếm đề thi...">

            <select>
                <option>Tất cả môn học</option>

                <?php foreach ($dsMonHoc as $monHoc): ?>
                    <option>
                        <?php echo $monHoc['Tenmonhoc']; ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <select>
                <option>Mới nhất</option>
                <option>Lượt làm cao</option>
                <option>Độ khó cao</option>
            </select>

        </div>

    </div>
</section>

<!-- DANH SÁCH ĐỀ -->
<section class="exam-list-section">
    <div class="container">

        <?php foreach ($dsDeThi as $de): ?>

            <div class="exam-card-horizontal">

                <div class="exam-left">

                    <div class="exam-top">

                        <span class="subject-badge">
                            <?= $de['Tenmonhoc'] ?>
                        </span>

                        <span class="difficulty-badge">
                            <?= $de['Dokho'] ?>
                        </span>

                        <span class="status-badge <?= $de['Trangthai'] == 'Đã phát hành' ? 'published' : 'draft' ?>">
                            <?= $de['Trangthai'] ?>
                        </span>

                    </div>

                    <h3 class="exam-title">
                        <?= $de['Tendethi'] ?>
                    </h3>

                    <div class="exam-meta">

                        <span>
                            <i class="fas fa-user"></i>
                            GV: <?= $de['Hoten'] ?>
                        </span>

                        <span>
                            <i class="fas fa-clock"></i>
                            <?= $de['Thoigianlam'] ?> phút
                        </span>

                        <span>
                            <i class="fas fa-calendar"></i>
                            <?= date('d/m/Y', strtotime($de['Ngaytao'])) ?>
                        </span>

                        <span>
                            <i class="fas fa-users"></i>
                            <?= $de['LuotLam'] ?> lượt làm
                        </span>

                    </div>

                </div>

                <div class="exam-right">

                    <a
                        href="<?php echo _WEB_ROOT; ?>/LamDeThiController/index/<?php echo $de['Madethi']; ?>"
                        class="btn-lam-bai">

                        Làm bài

                    </a>

                </div>

            </div>

        <?php endforeach; ?>

    </div>
</section>