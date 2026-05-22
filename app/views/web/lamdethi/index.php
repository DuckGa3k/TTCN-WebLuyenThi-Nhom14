<!-- =========================
EXAM HEADER
========================= -->

<form method="POST"
    action="<?php echo _WEB_ROOT ?>/LamDeThiController/nopBai">
    <!-- MÃ ĐỀ -->

    <input
        type="hidden"
        name="madethi"
        value="<?php echo $deThi['Madethi']; ?>">


    <!-- =========================
    HEADER
    ========================= -->

    <section class="exam-header">

        <div class="container">

            <div class="exam-header-box">

                <div class="exam-info">

                    <span class="exam-subject">
                        <?php echo $deThi['Tenmonhoc']; ?>
                    </span>

                    <h1>
                        <?php echo $deThi['Tendethi']; ?>
                    </h1>

                    <div class="exam-meta">

                        <span>
                            <i class="fas fa-user"></i>

                            <?php echo $deThi['Hoten']; ?>
                        </span>

                        <span>
                            <i class="fas fa-clock"></i>

                            <?php echo $deThi['Thoigianlam'] ?? 0; ?> phút
                        </span>

                        <span>
                            <i class="fas fa-list"></i>

                            <?php echo count($dsCauHoi); ?> câu hỏi
                        </span>

                    </div>

                </div>


                <!-- TIMER -->

                <div class="exam-timer">

                    <span>
                        Thời gian còn lại
                    </span>

                    <h2 id="timer">
                        00:00:00
                    </h2>
                    <input
                        type="hidden"
                        id="thoiGianLam"
                        value="<?php echo ($deThi['Thoigianlam'] ?? 0) * 60; ?>">
                </div>

            </div>

        </div>

    </section>



    <!-- =========================
    EXAM BODY
    ========================= -->

    <section class="exam-body">

        <div class="container">

            <div class="exam-layout">



                <!-- =========================
                SIDEBAR
                ========================= -->

                <div class="question-sidebar">

                    <div class="sidebar-top">

                        <h3>
                            Danh sách câu
                        </h3>

                        <div class="question-number-list">

                            <?php foreach ($dsCauHoi as $index => $cauHoi): ?>

                                <button
                                    type="button"
                                    class="question-number"
                                    data-question="<?php echo $index + 1; ?>">

                                    <?php echo $index + 1; ?>

                                </button>

                            <?php endforeach; ?>

                        </div>

                    </div>


                    <!-- NỘP BÀI -->

                    <button
                        type="submit"
                        class="btn-submit">

                        Nộp bài

                    </button>



                    <!-- CHÚ THÍCH -->

                    <div class="question-legend">

                        <div class="legend-item">

                            <span class="legend-color done"></span>

                            <span>
                                Câu đã làm
                            </span>

                        </div>

                        <div class="legend-item">

                            <span class="legend-color not-done"></span>

                            <span>
                                Câu chưa làm
                            </span>

                        </div>

                        <div class="legend-item">

                            <span class="legend-color review"></span>

                            <span>
                                Câu cần kiểm tra lại
                            </span>

                        </div>

                    </div>

                </div>




                <!-- =========================
                QUESTION CONTENT
                ========================= -->

                <div class="question-content">

                    <?php foreach ($dsCauHoi as $index => $cauHoi): ?>

                        <div
                            class="question-card"
                            id="question-<?php echo $index + 1; ?>"
                            data-question="<?php echo $index + 1; ?>">


                            <!-- HEADER -->

                            <div class="question-header">

                                <span>

                                    Câu <?php echo $index + 1; ?>

                                </span>

                            </div>



                            <!-- NỘI DUNG -->

                            <div class="question-title">

                                <?php echo $cauHoi['Noidung']; ?>

                            </div>



                            <!-- HÌNH ẢNH -->

                            <?php if (!empty($cauHoi['HinhAnh'])): ?>

                                <img
                                    src="<?= _WEB_ROOT . '/' . $cauHoi['HinhAnh'] ?>"
                                    class="question-image">

                            <?php endif; ?>



                            <!-- =========================
                            ANSWER LIST
                            ========================= -->

                            <div class="answer-list">



                                <!-- =========================
                                TRẮC NGHIỆM
                                ========================= -->

                                <?php if ($cauHoi['Dangcauhoi'] == 'Trắc nghiệm'): ?>

                                    <?php foreach ($cauHoi['luachon'] as $luaChon): ?>

                                        <label class="answer-item">

                                            <input
                                                type="radio"

                                                name="tracnghiem[<?php echo $cauHoi['Madethicauhoi']; ?>]"

                                                value="<?php echo $luaChon['Madethi_cauhoi_luachon']; ?>">

                                            <span class="custom-radio"></span>

                                            <span class="answer-text">

                                                <?php echo $luaChon['Noidung']; ?>

                                            </span>

                                        </label>

                                    <?php endforeach; ?>

                                <?php endif; ?>




                                <!-- =========================
                                NHẬN ĐỊNH
                                ========================= -->

                                <?php if ($cauHoi['Dangcauhoi'] == 'Nhận định'): ?>

                                    <div class="tf-result-list">

                                        <?php foreach ($cauHoi['luachon'] as $luaChon): ?>

                                            <div class="tf-result-row">

                                                <!-- NỘI DUNG -->

                                                <div class="tf-result-question">

                                                    <div class="tf-result-text">
                                                        <?php echo $luaChon['Noidung']; ?>
                                                    </div>

                                                </div>



                                                <!-- ĐÚNG -->

                                                <label class="tf-result-option">

                                                    <input
                                                        type="radio"
                                                        name="nhandinh[<?php echo $luaChon['Madethi_cauhoi_luachon']; ?>]"
                                                        value="1">

                                                    <div class="tf-circle"></div>

                                                    <span>Đúng</span>

                                                </label>



                                                <!-- SAI -->

                                                <label class="tf-result-option">

                                                    <input
                                                        type="radio"
                                                        name="nhandinh[<?php echo $luaChon['Madethi_cauhoi_luachon']; ?>]"
                                                        value="0">

                                                    <div class="tf-circle"></div>

                                                    <span>Sai</span>

                                                </label>

                                            </div>

                                        <?php endforeach; ?>

                                    </div>

                                <?php endif; ?>



                                <!-- =========================
                                ĐIỀN ĐÁP ÁN
                                ========================= -->

                                <?php if ($cauHoi['Dangcauhoi'] == 'Điền đáp án'): ?>

                                    <input
                                        type="text"

                                        class="fill-answer-input"

                                        placeholder="Nhập đáp án..."

                                        name="diendapan[<?php echo $cauHoi['Madethicauhoi']; ?>]">

                                <?php endif; ?>

                            </div>




                            <!-- =========================
                            LÁT KIỂM TRA LẠI
                            ========================= -->

                            <div class="review-box">

                                <label class="review-label">

                                    <input
                                        type="checkbox"
                                        class="review-checkbox">

                                    <span class="checkmark"></span>

                                    Lát kiểm tra lại

                                </label>

                            </div>

                        </div>

                    <?php endforeach; ?>

                </div>

            </div>

        </div>

    </section>

</form>