<section class="exam-body">

    <div class="container">

        <div class="question-content">

            <h1 class="mb-4">
                Đáp án chi tiết
            </h1>

            <?php foreach ($dsCauHoi as $index => $cauHoi): ?>

                <div class="question-card mb-4">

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

                    <!-- HÌNH -->

                    <?php if (!empty($cauHoi['HinhAnh'])): ?>

                        <img
                            src="<?= _WEB_ROOT . '/' . $cauHoi['HinhAnh'] ?>"
                            class="question-image">

                    <?php endif; ?>

                    <div class="answer-list mt-3">
                        <?php if ($cauHoi['Dangcauhoi'] == 'Trắc nghiệm'): ?>

                            <?php foreach ($cauHoi['luachon'] as $luaChon): ?>

                                <?php

                                $idLuaChon =
                                    $luaChon['Madethi_cauhoi_luachon'];

                                $isDung =
                                    (int)$luaChon['Ladapandung'] === 1;

                                $isChon = false;

                                $traLoiDung = null;

                                if (isset($chiTietTraLoi[$idLuaChon])) {

                                    $isChon = true;

                                    $traLoiDung =
                                        (int)$chiTietTraLoi[$idLuaChon]['Cotraloidung'];
                                }

                                $class = '';

                                $icon = '';



                                /*
        =========================
        USER CHỌN SAI
        =========================
        */

                                if ($isChon && $traLoiDung === 0) {

                                    $class = 'wrong';

                                    $icon = 'times';
                                }



                                /*
        =========================
        ĐÁP ÁN ĐÚNG
        =========================
        */

                                if ($isDung) {

                                    $class = 'correct';

                                    $icon = 'check';
                                }

                                ?>



                                <div class="result-answer-item <?php echo $class; ?>">

                                    <div class="result-radio">

                                        <?php if ($icon == 'check'): ?>

                                            <i class="fas fa-check"></i>

                                        <?php endif; ?>

                                        <?php if ($icon == 'times'): ?>

                                            <i class="fas fa-times"></i>

                                        <?php endif; ?>

                                    </div>

                                    <div class="result-answer-text">

                                        <?php echo $luaChon['Noidung']; ?>

                                    </div>

                                </div>

                            <?php endforeach; ?>

                        <?php endif; ?>


                        <?php if ($cauHoi['Dangcauhoi'] == 'Nhận định'): ?>

                            <div class="tf-result-list">

                                <?php foreach ($cauHoi['luachon'] as $luaChon): ?>

                                    <?php

                                    $idLuaChon =
                                        $luaChon['Madethi_cauhoi_luachon'];

                                    // đáp án đúng của hệ thống
                                    $dapAnDung =
                                        (int)$luaChon['Ladapandung'];



                                    /*
            =====================================
            LẤY CÂU TRẢ LỜI USER
            =====================================
            */

                                    $userDaChon = false;

                                    $userChon = null;

                                    if (isset($chiTietTraLoi[$idLuaChon])) {

                                        $userDaChon = true;

                                        $userChon =
                                            (int)$chiTietTraLoi[$idLuaChon]['Traloinhandinh'];
                                    }



                                    /*
            =====================================
            CLASS Ô ĐÚNG / SAI
            =====================================
            */

                                    $classDung = '';

                                    $classSai = '';



                                    /*
            =====================================
            USER CHỌN ĐÚNG
            =====================================
            */

                                    if ($userDaChon && $userChon === 1) {

                                        // đáp án đúng thật sự là ĐÚNG
                                        if ($dapAnDung === 1) {

                                            $classDung = 'correct';
                                        }

                                        // user chọn sai
                                        else {

                                            $classDung = 'wrong';

                                            $classSai = 'correct';
                                        }
                                    }



                                    /*
            =====================================
            USER CHỌN SAI
            =====================================
            */

                                    if ($userDaChon && $userChon === 0) {

                                        // đáp án đúng thật sự là SAI
                                        if ($dapAnDung === 0) {

                                            $classSai = 'correct';
                                        }

                                        // user chọn sai
                                        else {

                                            $classSai = 'wrong';

                                            $classDung = 'correct';
                                        }
                                    }



                                    /*
            =====================================
            USER KHÔNG CHỌN
            =====================================
            */

                                    if (!$userDaChon) {

                                        if ($dapAnDung === 1) {

                                            $classDung = 'correct';
                                        }

                                        if ($dapAnDung === 0) {

                                            $classSai = 'correct';
                                        }
                                    }

                                    ?>



                                    <div class="tf-result-row">

                                        <!-- NỘI DUNG -->

                                        <div class="tf-result-question">

                                            <?php echo $luaChon['Noidung']; ?>

                                        </div>



                                        <!-- ======================
                Ô ĐÚNG
                ======================= -->

                                        <div class="tf-result-option <?php echo $classDung; ?>">

                                            <div class="tf-circle"></div>

                                            <span>Đúng</span>

                                            <?php if ($classDung == 'correct'): ?>

                                                <i class="fas fa-check"></i>

                                            <?php endif; ?>

                                            <?php if ($classDung == 'wrong'): ?>

                                                <i class="fas fa-times"></i>

                                            <?php endif; ?>

                                        </div>




                                        <!-- ======================
                Ô SAI
                ======================= -->

                                        <div class="tf-result-option <?php echo $classSai; ?>">

                                            <div class="tf-circle"></div>

                                            <span>Sai</span>

                                            <?php if ($classSai == 'correct'): ?>

                                                <i class="fas fa-check"></i>

                                            <?php endif; ?>

                                            <?php if ($classSai == 'wrong'): ?>

                                                <i class="fas fa-times"></i>

                                            <?php endif; ?>

                                        </div>

                                    </div>

                                <?php endforeach; ?>

                            </div>

                        <?php endif; ?>
                        <!-- =========================
ĐIỀN ĐÁP ÁN
========================= -->

                        <?php if ($cauHoi['Dangcauhoi'] == 'Điền đáp án'): ?>

                            <?php

                            $userAnswer = '';

                            foreach ($cauHoi['traloi'] as $tl) {

                                $userAnswer =
                                    trim($tl['Traloidiendapan']);
                            }

                            $dapAnDung = '';

                            foreach ($cauHoi['luachon'] as $luaChon) {

                                if ($luaChon['Ladapandung'] == 1) {

                                    $dapAnDung =
                                        trim($luaChon['Noidung']);
                                }
                            }

                            $isCorrect =
                                strtolower($userAnswer)
                                ==
                                strtolower($dapAnDung);

                            ?>



                            <div class="
        fill-result-box

        <?php
                            echo $isCorrect
                                ? 'correct'
                                : 'wrong';
        ?>
    ">

                                <div class="fill-result-header">

                                    <div class="fill-result-icon">

                                        <?php if ($isCorrect): ?>

                                            <i class="fas fa-check"></i>

                                        <?php else: ?>

                                            <i class="fas fa-times"></i>

                                        <?php endif; ?>

                                    </div>

                                    <div>

                                        <div class="fill-result-label">

                                            Bạn trả lời
                                        </div>

                                        <div class="fill-result-value">

                                            <?php
                                            echo !empty($userAnswer)
                                                ? $userAnswer
                                                : 'Không trả lời';
                                            ?>

                                        </div>

                                    </div>

                                </div>

                            </div>



                            <?php if (!$isCorrect): ?>

                                <div class="fill-result-box correct mt-3">

                                    <div class="fill-result-header">

                                        <div class="fill-result-icon">

                                            <i class="fas fa-check"></i>

                                        </div>

                                        <div>

                                            <div class="fill-result-label">

                                                Đáp án đúng
                                            </div>

                                            <div class="fill-result-value">

                                                <?php echo $dapAnDung; ?>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            <?php endif; ?>

                        <?php endif; ?>
                    </div>
                    <!-- =========================
                    LỜI GIẢI
                    ========================= -->

                    <?php if (
                        !empty($cauHoi['Loigiai'])
                        ||
                        !empty($cauHoi['HinhanhLoigiai'])
                    ): ?>

                        <div class="mt-4">

                            <button
                                class="btn btn-primary"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#loigiai-<?php echo $index; ?>">

                                Xem lời giải

                            </button>

                            <div
                                class="collapse mt-3"
                                id="loigiai-<?php echo $index; ?>">

                                <div class="card card-body">

                                    <?php
                                    echo $cauHoi['Loigiai'];
                                    ?>

                                    <?php if (
                                        !empty($cauHoi['HinhanhLoigiai'])
                                    ): ?>

                                        <img
                                            src="<?= _WEB_ROOT . '/' . $cauHoi['HinhanhLoigiai'] ?>"
                                            class="img-fluid mt-3">

                                    <?php endif; ?>

                                </div>

                            </div>

                        </div>

                    <?php endif; ?>

                </div>

            <?php endforeach; ?>

        </div>

    </div>

</section>