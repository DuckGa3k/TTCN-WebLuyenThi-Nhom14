<?php
    $this->loadView('admin/chuyende/index', $this->data);
    $this->loadView('admin/chuyende/add', $this->data);
    $this->loadView('admin/chuyende/edit', $this->data);
?>  
<!doctype html>
<html lang="vi">    
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?= $data['title'] ?? 'Quản lý chuyên đề' ?></title>
        <link href="<?= _WEB_ROOT ?>/public/css/bootstrap.min.css" rel="stylesheet">
        <link href="<?= _WEB_ROOT ?>/public/css/admin.css" rel="stylesheet">
    </head>
    <body>  
        <div class="container"> 
            chuyên đề
            <div class="row">   
                
            </div>
        </div>
    </body>
</html>