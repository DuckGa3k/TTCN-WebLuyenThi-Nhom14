<?php
    $routes['default_controller'] = 'dashboard';
    $routes['default_action'] = 'index';
    //Config cho các trang học viên













































    
    //Config cho các trang giáo viên
    $routes['giao-vien/lop-hoc/(\d+)'] = "giaovien/lophoc/chitietlop/$1";
    $routes['giao-vien/lop-hoc'] = "giaovien/lophoc/index";
    $routes['giao-vien/ngan-hang-cau-hoi'] = "giaovien/cauhoi/index";
    $routes['giao-vien/tao-cau-hoi'] = "giaovien/cauhoi/taocauhoi";
















































    //Config cho các trang Admin
    $routes['admin/dashboard'] = "admin/dashboard/index";
    $routes['admin/login'] = "admin/login/index";
    $routes['admin/login/index'] = "admin/login/index";











































// Cấu hình đăng nhập dùng chung cho hệ thống ProEx
$routes['login'] = "admin/login/index";
$routes['login/index'] = "admin/login/index";
$routes['login/auth'] = "admin/login/auth";
$routes['logout'] = "admin/login/logout";
//