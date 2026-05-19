<div class="chuanbi-wrapper">

    <div class="chuanbi-card">

        <div class="chuanbi-badge">
            <i class="fas fa-graduation-cap"></i>
        </div>

        <h1 class="chuanbi-title">
            <?php echo $deThi['Tendethi']; ?>
        </h1>

        <p class="chuanbi-desc">
            Hãy kiểm tra kỹ thông tin đề thi trước khi bắt đầu làm bài.
        </p>

        <div class="chuanbi-info">

            <div class="chuanbi-info-item">

                <div class="chuanbi-info-label">
                    Số câu hỏi
                </div>

                <div class="chuanbi-info-value">
                    <?php echo $soCau; ?>
                </div>

            </div>

            <div class="chuanbi-info-item">

                <div class="chuanbi-info-label">
                    Thời gian
                </div>

                <div class="chuanbi-info-value">
                    <?php echo $deThi['Thoigianlam']; ?>'
                </div>

            </div>

        </div>

        <div class="chuanbi-note">

            <h4>Lưu ý trước khi làm bài</h4>

            <ul>
                <li>Hệ thống sẽ tự động nộp bài khi hết giờ.</li>

                <li>Không reload trang trong quá trình làm bài.</li>

                <li>Bạn có thể bỏ qua câu và quay lại sau.</li>

                <li>Hãy kiểm tra kết nối mạng ổn định.</li>
            </ul>

        </div>

        <a
            href="<?php echo _WEB_ROOT ?>/LamDeThiController/index/<?php echo $deThi['Madethi']; ?>"
            class="btn-batdau"
        >
            Bắt đầu làm bài
        </a>

    </div>

</div>