<?php
    $routes['default_controller'] = 'dashboard';
    $routes['default_action'] = 'index';
    //Config cho các trang học viên
    $routes['web/trangchu'] = "web/trangchucontroller/index";













































    
    //Config cho các trang giáo viên
    $routes['giao-vien/lop-hoc/(\d+)'] = "giaovien/lophoc/chitietlop/$1";
    $routes['giao-vien/lop-hoc'] = "giaovien/lophoc/index";
    $routes['giao-vien/ngan-hang-cau-hoi'] = "giaovien/cauhoi/index";
    $routes['giao-vien/tao-cau-hoi'] = "giaovien/cauhoi/taocauhoi";
















































    //Config cho các trang Admin
    $routes['admin/trangchu'] = "admin/trangchu/index";
    $routes['admin/login'] = "admin/login/index";
    $routes['admin/hocvien'] = "admin/hocvien/index";
    $routes['admin/lophoc'] = "admin/lophoc/index";
    $routes['admin/lophoc/add'] = "admin/lophoc/add";
    $routes['admin/lophoc/edit'] = "admin/lophoc/edit";
    $routes['admin/lophoc/delete/(\d+)'] = "admin/lophoc/delete/$1";
    $routes['admin/lophoc/status/(\d+)'] = "admin/lophoc/status/$1";
    $routes['admin/monhoc'] = "admin/monhoc/index";
    $routes['admin/hocvien/add'] = "admin/hocvien/add";
    $routes['admin/hocvien/edit'] = "admin/hocvien/edit";
    $routes['admin/hocvien/delete/(\d+)'] = "admin/hocvien/delete/$1";
    $routes['admin/giaovien'] = "admin/giaovien/index";
    $routes['admin/giaovien/add'] = "admin/giaovien/add";
    $routes['admin/giaovien/edit'] = "admin/giaovien/edit";
    $routes['admin/giaovien/delete/(\d+)'] = "admin/giaovien/delete/$1";
    $routes['admin/login/index'] = "admin/login/index";











































// Cấu hình đăng nhập dùng chung cho hệ thống ProEx
$routes['login'] = "admin/login/index";
$routes['login/index'] = "admin/login/index";
$routes['login/auth'] = "admin/login/auth";
$routes['logout'] = "admin/login/logout";

//outes['login'] = "admin/login/index";
$routes['login/index'] = "admin/login/index";
$routes['login/auth'] = "admin/login/auth";
$routes['logout'] = "admin/login/logout";
//