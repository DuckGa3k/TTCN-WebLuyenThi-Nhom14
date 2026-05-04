<?php
class Login extends Controller {
    public function index() {
        if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
            header('Location: ' . _WEB_ROOT . '/admin/dashboard');
            exit;
        }

        $error = '';
        $this->render('admin/login/index', ['error' => $error]);
    }

    public function auth() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->index();
            return;
        }

        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $role = $_POST['role'] ?? '';

        // Demo accounts
        $valid_accounts = [
            ['username' => 'admin',   'password' => '123456', 'role' => 'admin',   'display' => 'Quản trị viên'],
            ['username' => 'teacher', 'password' => '123456', 'role' => 'teacher', 'display' => 'Giáo viên'],
            ['username' => 'student', 'password' => '123456', 'role' => 'student', 'display' => 'Học viên'],
        ];

        $found = false;
        foreach ($valid_accounts as $acc) {
            if ($acc['username'] === $username && $acc['password'] === $password && $acc['role'] === $role) {
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_username'] = $username;
                $_SESSION['admin_role'] = $role;
                $_SESSION['admin_display'] = $acc['display'];
                $found = true;
                break;
            }
        }

        if ($found) {
            // Redirect theo role
            if ($role === 'admin') {
                header('Location: ' . _WEB_ROOT . '/admin/dashboard');
            } else if ($role === 'teacher') {
                header('Location: ' . _WEB_ROOT . '/giaovien/dashboard');
            } else if ($role === 'monitor') {
                header('Location: ' . _WEB_ROOT . '/web/dashboard');
            }
            exit;
        }

        $this->render('admin/login/index', ['error' => 'Tên đăng nhập, mật khẩu hoặc vai trò không đúng. Vui lòng thử lại.']);
    }

    public function logout() {
        session_unset();
        session_destroy();
        header('Location: ' . _WEB_ROOT . '/login');
        exit;
    }
}

