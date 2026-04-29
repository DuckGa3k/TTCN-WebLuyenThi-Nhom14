<?php
session_start();

// Kiểm tra đăng nhập
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ' . _WEB_ROOT . '/admin/login');
    exit;
}

class Dashboard extends Controller {
    public function index() {
        $data = [
            'username' => $_SESSION['admin_username'] ?? 'Unknown',
            'role' => $_SESSION['admin_role'] ?? 'Unknown',
            'display' => $_SESSION['admin_display'] ?? 'Unknown'
        ];
        $this->render('admin/dashboard', $data);
    }
}
