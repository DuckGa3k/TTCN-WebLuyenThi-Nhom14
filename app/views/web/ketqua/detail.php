<section class="result-page">

    <div class="result-container">

        <div class="result-card">

            <!-- TOP -->

            <div class="result-top">

                <div class="success-icon">

                    <i class="fas fa-check"></i>

                </div>

                <h1>
                    Hoàn thành bài thi
                </h1>

                <p class="result-desc">
                    Bạn đã nộp bài thành công
                </p>

            </div>

            <!-- SCORE -->

            <div class="score-wrapper">

                <div class="score-circle">

                    <span class="score-number">

                        <?php echo $tongDiem; ?>

                    </span>

                    <span class="score-text">
                       / 10 điểm
                    </span>

                </div>

            </div>

            <!-- STATS -->

            <div class="result-stats">

                <div class="stat-item">

                    <span class="stat-label">
                        Số câu đúng
                    </span>

                    <span class="stat-value">

                        <?php echo $soCauDung; ?>
                        /
                        <?php echo $tongSoCau; ?>

                    </span>

                </div>

                <div class="stat-item">

                    <span class="stat-label">
                        Tỷ lệ đúng
                    </span>

                    <span class="stat-value">

                        <?php
                        echo round(
                            ($soCauDung / $tongSoCau) * 100
                        );
                        ?>%

                    </span>

                </div>

            </div>

            <!-- BUTTONS -->

            <div class="result-actions">

                <a
                     href="<?= _WEB_ROOT ?>/web/trangchu"
                    class="btn-result btn-home">

                    <i class="fas fa-house"></i>

                    Trang chủ

                </a>

                <a
                    href="javascript:history.back()"
                    class="btn-result btn-back">

                    <i class="fas fa-rotate-left"></i>

                    Làm lại

                </a>

            </div>

        </div>

    </div>

</section>
