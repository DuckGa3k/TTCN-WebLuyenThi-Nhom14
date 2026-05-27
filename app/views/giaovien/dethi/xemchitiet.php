  <?php 
    if(!isset($da_dang_nhap)){
        exit;
    }
    if($da_dang_nhap === false){
        echo "<p class='mt-2 fs-3 fw-bold text-center'>Thầy/Cô cần đăng nhập để sử dụng chức năng</p>"; 
        exit;
    }
    if(!isset($thong_tin_de_thi)){
        echo "<p class='mt-2 fs-3 fw-bold text-center'>Không tìm thấy đề thi</p>"; 
        exit;
    }
    
    if(!isset($de_thi_cau_hoi)){
        echo "<p class='mt-2 fs-3 fw-bold text-center'>Lỗi dữ liệu</p>"; 
        exit;
    }
    
?>
<!-- Thông tin đề thi -->
<div class="row m-2 mb-4 mt-4">
    <input type="hidden" id="ma-de-thi" value="<?php echo $thong_tin_de_thi['Madethi']; ?>">
    <div class="col-12">
        <div class="card shadow-sm border-info" style="top: 20px; border-radius: 10px;">
            <div class="card-body">
                <h5 class="card-title text-info fw-bold mb-3"><i class="fa-solid fa-chart-pie me-2"></i>Thông tin đề thi</h5>
                <ul class="list-unstyled mb-4">
                    <li class="mb-2 pb-2 border-bottom">Mã đề thi: <span class="fw-bold"><?php echo htmlspecialchars($thong_tin_de_thi['Madethi']); ?></span></li>
                    <li class="mb-2 pb-2 border-bottom">Tên đề thi: <span class="fw-bold"><?php echo htmlspecialchars($thong_tin_de_thi['Tendethi']); ?></span></li>
                    <li class="mb-2 pb-2 border-bottom">Độ khó: <span class="fw-bold"><?php echo htmlspecialchars($thong_tin_de_thi['Dokho']) ?></span></li>
                    <li class="mb-2 pb-2 border-bottom">Đã giao cho lớp: <span class="fw-bold">
                        <?php echo $lop_duoc_giao??""; ?></span>
                    </li>
                    <li class="mb-2 pb-2 border-bottom">Thời gian làm bài: <span class="fw-bold"><?php echo htmlspecialchars($thong_tin_de_thi['Thoigianlam']); ?> phút</span></li>
                    <li class="mb-2 pb-2 border-bottom">Thời gian mở: <span class="fw-bold"><?php echo $thong_tin_de_thi['Thoigianbatdau'] != null?date('d-m-Y H:i:s',strtotime($thong_tin_de_thi['Thoigianbatdau'])):"Không giới hạn"; ?></span></li>
                    <li class="mb-2 pb-2 border-bottom">Thời gian đóng: <span class="fw-bold"><?php echo $thong_tin_de_thi['Thoigianketthuc'] != null?date('d-m-Y H:i:s',strtotime($thong_tin_de_thi['Thoigianketthuc'])):"Không giới hạn"; ?></span></li>
                    <li class="mb-2 pb-2 border-bottom">Ngày tạo: <span class="fw-bold"><?php echo $thong_tin_de_thi['Ngaytao'] ?></span></li>
                    <li class="mb-2 pb-2 border-bottom">Giáo viên biên soạn: <span class="fw-bold"><?php echo $thong_tin_de_thi['Giaovienbiensoan']; ?></span></li>
                    <li class="mb-2 pb-2">Trạng thái: 
                        <span class="badge <?php echo $thong_tin_de_thi['Trangthai'] == "Đã phát hành" ? 'bg-success' : 'bg-secondary'; ?>">
                            <?php echo $thong_tin_de_thi['Trangthai']; ?>
                        </span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
<div class="row m-2 mt-4">
    <!-- Thống kê đề thi -->
    <div class="col-lg-4">
        <div class="card mb-2 shadow-sm border-info sticky-top" style="top: 20px; border-radius: 10px;">
            <div class="card-body">
                <h5 class="card-title text-info fw-bold mb-3"><i class="fa-solid fa-chart-pie me-2"></i>Thống kê tổng quan</h5>
                <ul class="list-unstyled mb-4">
                    <li class="mb-2 pb-2 border-bottom">Tổng số câu: <span class="fw-bold float-end text-primary"><?php echo count($de_thi_cau_hoi); ?> câu</span></li>
                    <li class="mb-2 pb-2 border-bottom">Tổng điểm: <span class="fw-bold float-end text-danger"><?php echo htmlspecialchars($thong_tin_de_thi['Tongdiem']) ?> điểm</span></li>
                    <li class="pb-2">Chuyên đề: <span class="fw-bold float-end text-primary"></li>
                    <div class="position-relative w-100 vh-50 mx-auto border-bottom">
                        <canvas id="stat-chuyen-de"></canvas>
                    </div>
                    <li class="pb-2 mt-2">Độ khó: <span class="fw-bold float-end text-primary"></li>
                    <div class="position-relative w-100 vh-50 mx-auto border-bottom">
                        <canvas id="stat-do-kho"></canvas>
                    </div>
                </ul>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
            <?php $stt = 1; ?>
            <?php foreach ($de_thi_cau_hoi as $cau_hoi){ ?>
                <div class="card shadow-sm mb-4" style="border-radius: 10px;">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center py-2">
                        <span class="fw-bold text-primary">Câu <span class="so-thu-tu"><?php echo $stt++; ?></span></span>
                        <span class="badge bg-info text-dark fw-bold px-3 py-2" style="font-size: 0.85rem;">
                            <?php echo number_format($cau_hoi['Sodiem'], 2); ?> Điểm
                        </span>
                    </div>

                    <div class="card-body p-3">
                        <div class="mb-0">
                            <div class="d-flex gap-3 mb-2 text-muted" style="font-size: 0.9rem;">
                                <span><i class="fa-solid fa-book-bookmark me-1"></i><strong>Chuyên đề:</strong> <?php echo htmlspecialchars($cau_hoi['Chuyende']); ?></span>
                                <span><i class="fa-solid fa-layer-group me-1"></i><strong>Độ khó:</strong> 
                                    <?php 
                                        if ($cau_hoi['Dokho'] == 'VD') echo 'Vận dụng';
                                        elseif ($cau_hoi['Dokho'] == 'VDC') echo 'Vận dụng cao';
                                        else echo htmlspecialchars($cau_hoi['Dokho']);
                                    ?>
                                </span>
                            </div>
                            <div class="mb-2 text-justify text-dark">
                                <strong>Nội dung:</strong> <?php echo $cau_hoi['Noidung']; ?>
                            </div>
                            <?php if (!empty($cau_hoi['HinhAnh'])): ?>
                                <div class="d-flex flex-column mb-3 text-center">
                                    <img class="img-fluid mx-auto border rounded p-1" style="max-height: 350px;" src="<?php echo _WEB_ROOT . '/' . $cau_hoi['HinhAnh']; ?>" alt="Hình ảnh câu hỏi">
                                </div>
                            <?php endif; ?>

                            <div class="luachon-container my-3">
                                <?php switch($cau_hoi['Dangcauhoi']): 
                                    case 'Trắc nghiệm': ?>
                                        <div class="d-flex flex-column">
                                            <strong>Lựa chọn:</strong>
                                            <?php 
                                                $labels = ['A', 'B', 'C', 'D']; 
                                                foreach ($cau_hoi['lua_chon'] as $index => $luachon){
                                                    $isCorrect = $luachon['Ladapandung'];
                                                    $classText = $isCorrect ? 'text-success fw-bold' : '';
                                            ?>
                                                <p class="my-1 ms-3 <?php echo $classText; ?>">
                                                    <?php echo $labels[$index] . '. ' . htmlspecialchars($luachon['Noidung']); ?>
                                                </p>
                                            <?php } ?>
                                        </div>
                                        <?php break; ?>

                                    <?php case 'Nhận định': ?>
                                        <div class="d-flex flex-column">
                                            <strong>Nhận định Đúng / Sai:</strong>
                                            <?php foreach ($cau_hoi['lua_chon'] as $index => $luachon){
                                                $isTrue = $luachon['Ladapandung'];
                                                $classText = $isTrue ? 'text-success' : 'text-danger';
                                            ?>
                                                <p class="my-1 ms-3 <?php echo $classText; ?>">
                                                    <strong><?php echo $index + 1; ?>.</strong> <?php echo htmlspecialchars($luachon['Noidung']); ?> 
                                                    <span class="fw-bold">(<?php echo $isTrue ? 'Đúng' : 'Sai'; ?>)</span>
                                                </p>
                                            <?php } ?>
                                        </div>
                                        <?php break; ?>

                                    <?php case 'Điền đáp án': ?>
                                        <p class="my-1 text-success">
                                            <i class="fa-solid fa-key me-1"></i><strong>Đáp án: <span><?php echo htmlspecialchars($cau_hoi['lua_chon'][0]['Noidung']); ?></span></strong> 
                                            
                                        </p>
                                        <?php break; ?>
                                <?php endswitch; ?>
                            </div>

                            <div class="text-center mt-3 border-top pt-2">
                                <a class="btn btn-link btn-sm text-decoration-none" data-bs-toggle="collapse" href="#detail-<?php echo $cau_hoi['Madethicauhoi']; ?>">
                                    <i class="fa-solid fa-eye me-1"></i>Xem lời giải chi tiết
                                </a>
                            </div>
                            <div class="collapse" id="detail-<?php echo $cau_hoi['Madethicauhoi']; ?>">
                                <div class="bg-light p-3 mt-2 rounded border" style="text-align: justify;">
                                    <?php if (!empty($cau_hoi['HinhanhLoigiai'])): ?>
                                        <div class="d-flex flex-column mb-2 text-center">
                                            <img class="img-fluid mx-auto border rounded p-1" src="<?php echo _WEB_ROOT . '/' . $cau_hoi['HinhanhLoigiai']; ?>" alt="Hình ảnh lời giải">
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="text-dark small">
                                        <?php echo !empty($cau_hoi['Loigiai']) ? $cau_hoi['Loigiai'] : 'Chưa có bài giải chi tiết cho câu hỏi này.'; ?>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            <?php } ?>
    </div>
</div>