<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title??"Không tồn tại"?></title>
    <!-- Thư viện JS được load ở đầu trước khi trang được render -->
    <?php
        if(isset($special_link)){
            foreach($special_link as $link){
                echo $link;
            }
        }
    ?>
    <link rel="stylesheet" href="<?php echo _WEB_ROOT; ?>/public/assets/giaovien/css/bootstrap.css">
    <link rel="stylesheet" href="<?php echo _WEB_ROOT; ?>/public/assets/giaovien/css/font.css">
    <link rel="stylesheet" href="<?php echo _WEB_ROOT; ?>/public/assets/giaovien/css/sidebar.css">
    <link rel="stylesheet" href="<?php echo _WEB_ROOT; ?>/public/assets/giaovien/css/layout.css">
    <?php
        if(isset($css_cdn)){
            foreach($css_cdn as $link){
                echo '<link rel="stylesheet" href="'. $link .'">';
            }
        }
    ?>
    <?php
        if(isset($custom_css)){
            foreach($custom_css as $css){
                echo '<link rel="stylesheet" href="' . _WEB_ROOT . '/public/assets/giaovien/css/'. $css .'.css">';
            }
        }
    ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Patrick+Hand&family=Quicksand:wght@300;500;700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Do file này sẽ được hiển thị trong class Controller nên có thể dùng $this->render() -->
    
    <div class="d-flex" id="wrapper">
        <?php $this->render("giaovien/blocks/sidebar") ?>
        <div id="page-content-wrapper" class="w-100">
            <?php 
                $this->render("giaovien/blocks/header", $sub_content??[]);
                $this->render("giaovien/" . ($content??"trangchu/index"), $sub_content??[]); 
                $this->render("giaovien/blocks/footer");
            ?>
        </div>
    </div>
     <!-- $sub_content ở đây thực chất là 1 biến mảng sau khi extract($data)
      Còn $content xác định xem file nào sẽ được mở -->
    <script>
        // Nhúng giá trị PHP vào JS
        const WEB_ROOT = '<?php echo _WEB_ROOT; ?>';
    </script>
    <script src="<?php echo _WEB_ROOT . "/public/assets/giaovien/js/bootstrap.bundle.js" ?>"></script>
    <script src="<?php echo _WEB_ROOT . "/public/assets/giaovien/js/sidebar.js" ?>"></script>
    <?php
        if(isset($js_cdn)){
            foreach($js_cdn as $link){
                echo '<script src="'. $link . '"></script>';
            }
        }
    ?>
    <?php
        if(isset($custom_js)){
            foreach($custom_js as $js){
                echo '<script src="' . _WEB_ROOT . '/public/assets/giaovien/js/'. $js .'.js"></script>';
            }
        }
    ?>
</body>
</html>