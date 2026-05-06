<?php
class Login extends Controller {
    private $TaiKhoanModel;

    public function __construct() {
        $this->TaiKhoanModel = $this->model('web', 'TaiKhoanModel');
    }

    public function index() {
        // Kiểm tra xem có phiên đăng nhập nào không
        if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
            $this->redirectByRole();
            return;
        }

        $error = '';
        if (isset($_GET['error'])) {
            $error = htmlspecialchars($_GET['error']);
        }
        $this->render('admin/login/index', ['error' => $error]);
    }

    public function auth() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->index();
            return;
        }

        $email = htmlspecialchars(trim($_POST['email'] ?? ''));
        $password = trim($_POST['password'] ?? '');
        $selectedRole = htmlspecialchars(trim($_POST['role'] ?? 'admin'));

        // Kiểm tra email và mật khẩu
        $user = $this->TaiKhoanModel->kiemTraDangNhap($email, $password);

        if (!$user) {
            header('Location: ' . _WEB_ROOT . '/login?error=' . urlencode('Email hoặc mật khẩu không chính xác.'));
            exit;
        }

        // Kiểm tra vai trò người dùng
        $userRole = $user['Vaitro']; 
        
        // Kiểm tra xem người dùng có quyền với vai trò được chọn không
        $isAuthorized = false;
        
        if ($selectedRole === 'admin' && (in_array($userRole, ['Admin', 'Quản trị viên']))) {
            $isAuthorized = true;
        } elseif ($selectedRole === 'giaovien' && ($userRole === 'Giáo viên')) {
            $isAuthorized = true;
        } elseif ($selectedRole === 'hocvien' && (in_array($userRole, ['Học viên', 'Sinh viên']))) {
            $isAuthorized = true;
        }

        if (!$isAuthorized) {
            header('Location: ' . _WEB_ROOT . '/login?error=' . urlencode('Tài khoản của bạn không có quyền truy cập với vai trò này.'));
            exit;
        }

        // Thiết lập session
        $_SESSION['user_id'] = $user['Manguoidung'];
        $_SESSION['user_email'] = $user['Email'];
        $_SESSION['user_display'] = $user['Hoten'];
        $_SESSION['selected_role'] = $selectedRole;
        
        // Chuyển hướng và thiết lập flag đăng nhập riêng cho từng vai trò
        if ($selectedRole === 'admin') {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_role'] = $userRole;
            $_SESSION['admin_display'] = $user['Hoten'];
            header('Location: ' . _WEB_ROOT . '/admin/dashboard');
        } elseif ($selectedRole === 'giaovien') {
            $_SESSION['teacher_logged_in'] = true;
            $_SESSION['ma_giao_vien'] = $user['Manguoidung'];
            header('Location: ' . _WEB_ROOT . '/giaovien/dashboard');
        } else {
            $_SESSION['student_logged_in'] = true;
            header('Location: ' . _WEB_ROOT . '/web/dashboard');
        }
        exit;
    }

    /**
     * Hỗ trợ hàm chuyển hướng dựa trên vai trò trong session
     */
    private function redirectByRole() {
        if (isset($_SESSION['selected_role'])) {
            $role = $_SESSION['selected_role'];

            if ($role === 'admin') {
                header('Location: ' . _WEB_ROOT . '/admin/dashboard');
            } elseif ($role === 'giaovien') {
                header('Location: ' . _WEB_ROOT . '/giaovien/dashboard');
            } else {
                header('Location: ' . _WEB_ROOT . '/web/dashboard');
            }
        }
        exit;
    }

    public function logout() {
        session_unset();
        session_destroy();
        header('Location: ' . _WEB_ROOT . '/login');
        exit;
    }
}
