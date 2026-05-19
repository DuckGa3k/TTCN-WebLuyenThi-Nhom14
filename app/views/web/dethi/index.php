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

        <!-- FORM FILTER -->
        <form
            method="GET"
            action="<?php echo _WEB_ROOT; ?>/DeThiController/index">

            <div class="exam-filter-box">

                <!-- SEARCH -->
                <input
                    type="text"
                    name="keyword"
                    placeholder="Tìm kiếm đề thi..."
                    value="<?php echo $_GET['keyword'] ?? ''; ?>">


                <!-- MÔN HỌC -->
                <select name="monhoc">

                    <option value="">
                        Tất cả môn học
                    </option>

                    <?php foreach ($dsMonHoc as $monHoc): ?>

                        <option
                            value="<?php echo $monHoc['Mamonhoc']; ?>"

                            <?php
                            if (
                                isset($_GET['monhoc'])
                                &&
                                $_GET['monhoc'] == $monHoc['Mamonhoc']
                            ) {
                                echo 'selected';
                            }
                            ?>>

                            <?php echo $monHoc['Tenmonhoc']; ?>

                        </option>

                    <?php endforeach; ?>

                </select>



                <!-- SẮP XẾP -->
                <select name="sapxep">

                    <option value="moinhat">
                        Mới nhất
                    </option>

                    <option
                        value="luotlam"

                        <?php
                        if (
                            isset($_GET['sapxep'])
                            &&
                            $_GET['sapxep'] == 'luotlam'
                        ) {
                            echo 'selected';
                        }
                        ?>>

                        Lượt làm cao

                    </option>

                    <option
                        value="dokhocao"

                        <?php
                        if (
                            isset($_GET['sapxep'])
                            &&
                            $_GET['sapxep'] == 'dokhocao'
                        ) {
                            echo 'selected';
                        }
                        ?>>

                        Độ khó cao

                    </option>

                </select>



                <!-- BUTTON -->
                <button
                    type="submit"
                    class="btn-lam-bai">

                    Tìm kiếm

                </button>

            </div>

        </form>

    </div>
</section>




<!-- DANH SÁCH ĐỀ -->
<section class="exam-list-section">

    <div class="container">

        <?php if (!empty($dsDeThi)): ?>

            <?php foreach ($dsDeThi as $de): ?>

                <div class="exam-card-horizontal">

                    <div class="exam-left">

                        <div class="exam-top">

                            <span class="subject-badge">
                                <?= $de['Tenmonhoc'] ?>
                            </span>

                            <span class="difficulty-badge">
                                <?= $de['Dokho']?>
                            </span>

                            <span class="status-badge <?= $de['Trangthai'] == 'Đã phát hành' ? 'published' : 'draft' ?>">

                                <?= $de['Trangthai'] ?>

                            </span>

                        </div>



                        <!-- TITLE -->

                        <h3 class="exam-title">

                            <?= $de['Tendethi'] ?>

                        </h3>



                        <!-- META -->

                        <div class="exam-meta">

                            <span>
                                <i class="fas fa-user"></i>

                                GV: <?= $de['Hoten'] ?>
                            </span>

                            <span>
                                <i class="fas fa-clock"></i>

                                <?= $de['Thoigianlam'] ?? 0 ?> phút
                            </span>

                            <span>
                                <i class="fas fa-calendar"></i>

                                <?= date(
                                    'd/m/Y',
                                    strtotime($de['Ngaytao'])
                                ) ?>
                            </span>

                            <span>
                                <i class="fas fa-users"></i>

                                <?= $de['LuotLam'] ?> lượt làm
                            </span>

                        </div>

                    </div>



                    <!-- BUTTON -->

                    <div class="exam-right">

                        <a
                            href="<?php echo _WEB_ROOT; ?>/LamDeThiController/chuanbi/<?php echo $de['Madethi']; ?>"
                            class="btn-lam-bai">

                            Làm bài

                        </a>

                    </div>

                </div>

            <?php endforeach; ?>



        <?php else: ?>

            <!-- KHÔNG CÓ DỮ LIỆU -->

            <div class="empty-result">

    <h2>
        Không tìm thấy đề thi phù hợp
    </h2>

    <p>
        Hãy thử tìm kiếm với từ khóa khác.
    </p>

</div>

        <?php endif; ?>

    </div>

</section>