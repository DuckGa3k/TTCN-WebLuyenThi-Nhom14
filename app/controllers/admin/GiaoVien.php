<?php
    class GiaoVien extends Controller{
        private $data = [];
        private $GiaoVienModel;
        public function __construct(){
            // Kiểm tra quyền Admin
            if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
                header('Location: ' . _WEB_ROOT . '/admin/login');
                exit;
            }
            $this->GiaoVienModel = $this->model('admin', 'NguoiDungModel');
        }
        public function index(){
            $this->data['title'] = 'Quản lý giáo viên';
            
            // Xử lý bộ lọc từ GET request
            $filters = [
                'Hoten' => $_GET['search'] ?? '',
                'Email' => $_GET['email'] ?? '',
                'Sdt'   => $_GET['sdt'] ?? '',
                'Trangthai' => $_GET['trangthai'] ?? '',
                'Gioitinh' => $_GET['gioitinh'] ?? '',
                'Ngaysinh' => $_GET['ngaysinh'] ?? '',
                'Vaitro' => 'Giáo viên',
                'Sort' => $_GET['sort'] ?? 'newest'
            ];

            $this->data['listGiaoVien'] = $this->GiaoVienModel->getNguoiDungWithFilters($filters);
            $this->render('admin/giaovien/index', $this->data);
        }
        public function add(){
            $this->data['title'] = 'Thêm giáo viên';

            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $postData = $_POST;
                $postData['Vaitro'] = 'Giáo viên';

                // Kiểm tra tính hợp lệ dữ liệu
                if (empty($postData['Hoten'])) {
                    header('Location: ' . _WEB_ROOT . '/admin/giaovien?error=' . urlencode('Vui lòng nhập họ tên')); exit;
                }
                if (!preg_match('/^[\p{L}\s]{3,}$/u', $postData['Hoten'])) {
                    header('Location: ' . _WEB_ROOT . '/admin/giaovien?error=' . urlencode('Họ tên giáo viên phải từ 3 ký tự trở lên và không chứa chữ số hay ký tự đặc biệt')); exit;
                }
                if (!isset($postData['Gioitinh']) || empty($postData['Gioitinh'])) {
                    header('Location: ' . _WEB_ROOT . '/admin/giaovien?error=' . urlencode('Chưa chọn giới tính')); exit;
                }
                if (empty($postData['SDT']) || !preg_match('/^[0-9]{10}$/', $postData['SDT'])) {
                    header('Location: ' . _WEB_ROOT . '/admin/giaovien?error=' . urlencode('Số điện thoại không hợp lệ (phải có 10 chữ số)')); exit;
                }
                if (!filter_var($postData['Email'], FILTER_VALIDATE_EMAIL)) {
                    header('Location: ' . _WEB_ROOT . '/admin/giaovien?error=' . urlencode('Email không hợp lệ')); exit;
                }

                // Kiểm tra ngày sinh hợp lý (Từ 22 - 65 tuổi)
                if (!empty($postData['Ngaysinh'])) {
                    $dob = new DateTime($postData['Ngaysinh']);
                    $now = new DateTime();
                    $age = $now->diff($dob)->y;
                    if ($dob > $now || $age < 22 || $age > 65) {
                        header('Location: ' . _WEB_ROOT . '/admin/giaovien?error=' . urlencode('Ngày sinh không hợp lệ (Giáo viên phải từ 22-65 tuổi)')); exit;
                    }
                } else {
                    header('Location: ' . _WEB_ROOT . '/admin/giaovien?error=' . urlencode('Vui lòng chọn ngày sinh')); exit;
                }
                
                // Kiểm tra email tồn tại
                if ($this->GiaoVienModel->checkExistAccount($postData['Email'] ?? '')) {
                    header('Location: ' . _WEB_ROOT . '/admin/giaovien?error=' . urlencode('Email này đã được đăng ký cho một giáo viên khác.'));
                    exit;
                }
                $postData['Matkhau'] = $postData['Matkhau'] ?? '123456'; // Mật khẩu mặc định nếu không được cung cấp từ form
                $postData['Matkhau'] = password_hash($postData['Matkhau'], PASSWORD_DEFAULT); // Hash mật khẩu

                $check = $this->GiaoVienModel->addNguoiDung($postData);
                if ($check) {
                    header('Location: ' . _WEB_ROOT . '/admin/giaovien?success=' . urlencode('Thêm giáo viên thành công'));
                    exit;
                }
            }

            $this->render('admin/giaovien/add', $this->data);
        }
           public function edit(){
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $id = $_POST['Manguoidung'] ?? '';
                $postData = $_POST;

                // Kiểm tra tính hợp lệ dữ liệu
                if (empty($postData['Hoten'])) {
                    header('Location: ' . _WEB_ROOT . '/admin/giaovien?error=' . urlencode('Vui lòng nhập họ tên')); exit;
                }
                if (!preg_match('/^[\p{L}\s]{3,}$/u', $postData['Hoten'])) {
                    header('Location: ' . _WEB_ROOT . '/admin/giaovien?error=' . urlencode('Họ tên phải từ 3 ký tự trở lên và không chứa chữ số hay ký tự đặc biệt')); exit;
                }
                if (!isset($postData['Gioitinh']) || empty($postData['Gioitinh'])) {
                    header('Location: ' . _WEB_ROOT . '/admin/giaovien?error=' . urlencode('Chưa chọn giới tính')); exit;
                }
                if (empty($postData['SDT']) || !preg_match('/^[0-9]{10}$/', $postData['SDT'])) {
                    header('Location: ' . _WEB_ROOT . '/admin/giaovien?error=' . urlencode('Số điện thoại không hợp lệ (10 chữ số)')); exit;
                }
                if (!filter_var($postData['Email'], FILTER_VALIDATE_EMAIL)) {
                    header('Location: ' . _WEB_ROOT . '/admin/giaovien?error=' . urlencode('Email không hợp lệ')); exit;
                }
                 // Kiểm tra email tồn tại (trừ chính giáo viên đang sửa)   
                 
                // Kiểm tra ngày sinh hợp lý (Từ 22 - 65 tuổi)
                if (!empty($postData['Ngaysinh'])) {
                    $dob = new DateTime($postData['Ngaysinh']);
                    $now = new DateTime();
                    $age = $now->diff($dob)->y;
                    if ($dob > $now || $age < 22 || $age > 65) {
                        header('Location: ' . _WEB_ROOT . '/admin/giaovien?error=' . urlencode('Ngày sinh không hợp lệ (Giáo viên phải từ 22-65 tuổi)')); exit;
                    }
                } else {
                    header('Location: ' . _WEB_ROOT . '/admin/giaovien?error=' . urlencode('Vui lòng chọn ngày sinh')); exit;
                }
                
                // Tạm thời loại bỏ Malop để không gây lỗi khi cập nhật bảng nguoidung
                unset($postData['Malop']);
                
                if (!empty($postData['Matkhau'])) {
                    $postData['Matkhau'] = password_hash($postData['Matkhau'], PASSWORD_DEFAULT); // Hash mật khẩu nếu được cung cấp
                }

                $check = $this->GiaoVienModel->updateNguoiDung($id, $postData);
                if ($check) {
                    header('Location: ' . _WEB_ROOT . '/admin/giaovien?success=' . urlencode('Cập nhật thông tin giáo viên thành công'));
                    exit;
                }
            }
        }
        public function toggleStatus($id) {
            $status = $_POST['status'] ?? 'Khóa';
            $this->GiaoVienModel->updateStatus($id, $status);
            header('Location: ' . _WEB_ROOT . '/admin/giaovien?success=' . urlencode('Cập nhật trạng thái giáo viên thành công'));
            exit;
        }
        public function delete($id){
            // Kiểm tra giáo viên có câu hỏi trong ngân hàng không
            if ($this->GiaoVienModel->countQuestionsByTeacher($id) > 0) {
                header('Location: ' . _WEB_ROOT . '/admin/giaovien?error=' . urlencode('Không thể xóa giáo viên này vì đã có câu hỏi trong ngân hàng đề.'));
                exit;
            }

            $this->GiaoVienModel->deleteNguoiDung($id);
            header('Location: ' . _WEB_ROOT . '/admin/giaovien?success=' . urlencode('Xóa giáo viên thành công'));
            exit;
        }
    }