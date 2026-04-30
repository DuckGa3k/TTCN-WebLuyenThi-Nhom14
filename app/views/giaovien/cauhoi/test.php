<div class="p-3">
<?php foreach($dsCauHoi as $cau_hoi){ ?>
    <div class="question-container" style="margin-bottom: 30px; padding: 15px; border: 1px solid #ddd; border-radius: 8px;">
        <p><strong>Câu hỏi <?php echo $cau_hoi['Macauhoi'] ?> :</strong> <?php echo $cau_hoi['Noidung'] . " ({$cau_hoi['Dokho']} - {$cau_hoi['Chuyende']})"; ?></p>
        
        <?php if(!empty($cau_hoi['Hinhanh'])): ?>
            <img src="<?php echo _WEB_ROOT . "/" . $cau_hoi['Hinhanh']; ?>" style="max-width: 600px; display: block; margin: 10px 0;">
        <?php endif; ?>

        <div class="options" style="margin-left: 20px;">
            <?php 
            $labels = ['A', 'B', 'C', 'D'];
            foreach($cau_hoi['Luachon'] as $index => $option): 
            ?>
                <div class="option-item" style="margin-bottom: 5px;">
                    <strong><?php 
                        switch($cau_hoi['Dangcauhoi']){
                            case "Trắc nghiệm": echo ($labels[$index]  ?? ($index + 1)) . "."; break;
                            case "Nhận định": echo (strtolower($labels[$index])  ?? ($index + 1)) . "."; break;
                            case "Điền đáp án": echo "Đáp án:";
                        }
                    ?></strong> 
                    <span <?php if($option['Ladapandung']) echo "style='color: green; font-weight: bold;'" ?>><?php echo $option['Noidung']; ?></span>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="solution" style="margin-top: 15px; padding-top: 10px; border-top: 1px dashed #ccc; color: #000000;">
            <details>
                <summary>Xem lời giải mẫu (LaTeX hoặc ảnh)</summary>
                <?php if(!empty($cau_hoi['HinhanhLoigiai'])): ?>
                    <img src="<?php echo _WEB_ROOT . "/" . $cau_hoi['HinhanhLoigiai']; ?>" style="max-width: 600px; display: block; margin: 10px 0;">
                <?php endif; ?>
                <p><?php echo $cau_hoi['Loigiai']; ?></p>
            </details>
        </div>
    </div>
    <?php } ?>
</div>
