<?php

class Dashboard extends Controller {
    public function __construct() {
        // Kiểm tra quyền Admin ngay khi khởi tạo Controller
        if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
            header('Location: ' . _WEB_ROOT . '/admin/login');
            exit;
        }
    }

    public function index() {
        $data = [
            'title'   => 'Bảng điều khiển ProEx',
            'role'    => $_SESSION['admin_role'] ?? 'Quản trị viên',
            'display' => $_SESSION['admin_display'] ?? 'Admin',
            'email'   => $_SESSION['user_email'] ?? ''
        ];
        $this->render('admin/dashboard/index', $data);
    }
}
