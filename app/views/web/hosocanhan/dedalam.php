<div class="exam-history-card">

    <div class="exam-history-header">

        <h3>
            <i class="fa-solid fa-file-circle-check"></i>
            Danh sách đề đã làm
        </h3>

    </div>

    <div class="table-responsive">

        <table class="table custom-history-table align-middle">

            <thead>

                <tr>
                    <th>Tên đề</th>
                    <th>Môn học</th>
                    <th>Điểm</th>
                    <th>Ngày làm</th>
                    <th class="text-center">Chi tiết</th>
                </tr>

            </thead>

            <tbody>

                <?php if (!empty($dsDeDaLam)): ?>

                    <?php foreach ($dsDeDaLam as $de): ?>

                        <tr>

                            <td class="fw-semibold">
                                <?= $de['Tendethi'] ?>
                            </td>

                            <td>
                                <?= $de['Tenmonhoc'] ?>
                            </td>

                            <td>

                                <?php
                                $diem = floatval($de['Tongdiem']);

                                if ($diem >= 8) {
                                    $class = "score-excellent";
                                } elseif ($diem >= 5) {
                                    $class = "score-good";
                                } else {
                                    $class = "score-bad";
                                }
                                ?>

                                <span class="score-badge <?= $class ?>">
                                    <?= number_format($diem, 2) ?>
                                </span>

                            </td>

                            <td>
                                <?= date(
                                    "d/m/Y H:i",
                                    strtotime($de['Thoigiannop'])
                                ) ?>
                            </td>

                            <td class="text-center">

                                <?php

                                $thoigianNop = strtotime($de['Thoigiannop']);

                                $duocXem =
                                    (time() - $thoigianNop) >= 86400;

                                ?>

                                <?php if ($duocXem): ?>

                                    <a href="<?= _WEB_ROOT ?>/KetQuaController/index/<?= $de['Malichsulamde'] ?>"
                                        class="btn-detail-result">

                                        <i class="fa-solid fa-eye"></i>
                                        Xem chi tiết

                                    </a>

                                <?php else: ?>

                                    <button
                                        type="button"
                                        class="btn-detail-result btn-disabled"
                                        onclick="thongBaoKhoaChiTiet()">

                                        <i class="fa-solid fa-lock"></i>
                                        Chưa mở

                                    </button>

                                <?php endif; ?>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>

                        <td colspan="5"
                            class="text-center text-muted py-4">

                            Chưa có lịch sử làm đề

                        </td>

                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>