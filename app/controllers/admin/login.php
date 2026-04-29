<?php
session_start();

// Nếu đã đăng nhập, chuyển thẳng vào dashboard
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: ' . _WEB_ROOT . '/admin/dashboard');
    exit;
}

$error = '';

// Xử lý đăng nhập
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $role     = $_POST['role'] ?? '';

    // ==================================================
    // TODO: Thay thế bằng truy vấn CSDL thực tế
    // Ví dụ: SELECT * FROM admins WHERE username = ? AND role = ?
    // Sau đó dùng password_verify($password, $hash)
    // ==================================================
    $valid_accounts = [
        ['username' => 'admin',   'password' => '123456', 'role' => 'admin',   'display' => 'Quản trị viên'],
        ['username' => 'teacher', 'password' => '123456', 'role' => 'teacher', 'display' => 'Giáo viên'],
        ['username' => 'monitor', 'password' => '123456', 'role' => 'monitor', 'display' => 'Giám sát thi'],
    ];

    $found = false;
    foreach ($valid_accounts as $acc) {
        if ($acc['username'] === $username && $acc['password'] === $password && $acc['role'] === $role) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_username']  = $username;
            $_SESSION['admin_role']      = $role;
            $_SESSION['admin_display']   = $acc['display'];
            $found = true;
            break;
        }
    }

    if ($found) {
        header('Location: ' . _WEB_ROOT . '/admin/dashboard');
        exit;
    } else {
        $error = 'Tên đăng nhập, mật khẩu hoặc vai trò không đúng. Vui lòng thử lại.';
    }
}

class Login extends Controller {
    public function index() {
        global $error;
        $this->render('admin/login', ['error' => $error]);
    }

    public function auth() {
        // Logic đã được xử lý ở trên
        $this->index();
    }

    public function logout() {
        session_unset();
        session_destroy();
        header('Location: ' . _WEB_ROOT . '/admin/login');
        exit;
    }
}

