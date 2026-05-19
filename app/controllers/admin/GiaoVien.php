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
                
                // Kiểm tra email tồn tại
                if ($this->GiaoVienModel->checkExistAccount($postData['Email'] ?? '')) {
                    header('Location: ' . _WEB_ROOT . '/admin/giaovien?error=' . urlencode('Email này đã được đăng ký cho một giáo viên khác.'));
                    exit;
                }
                $postData['Matkhau'] = $postData['Matkhau'] ?? '123456'; // Mật khẩu mặc định nếu không được cung cấp từ form
                $postData['Matkhau'] = password_hash($postData['Matkhau'], PASSWORD_DEFAULT); // Hash mật khẩu

                $check = $this->GiaoVienModel->addNguoiDung($postData);
                if ($check) {
                    header('Location: ' . _WEB_ROOT . '/admin/giaovien');
                    exit;
                }
            }

            $this->render('admin/giaovien/add', $this->data);
        }
           public function edit(){
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $id = $_POST['Manguoidung'] ?? '';
                $postData = $_POST;
                
                // Tạm thời loại bỏ Malop để không gây lỗi khi cập nhật bảng nguoidung
                unset($postData['Malop']);
                
                if (!empty($postData['Matkhau'])) {
                    $postData['Matkhau'] = password_hash($postData['Matkhau'], PASSWORD_DEFAULT); // Hash mật khẩu nếu được cung cấp
                }

                $check = $this->GiaoVienModel->updateNguoiDung($id, $postData);
                if ($check) {
                    header('Location: ' . _WEB_ROOT . '/admin/giaovien');
                    exit;
                }
            }
        }
        public function toggleStatus($id) {
            $status = $_POST['status'] ?? 'Khóa';
            $this->GiaoVienModel->updateStatus($id, $status);
            header('Location: ' . _WEB_ROOT . '/admin/giaovien');
            exit;
        }
        public function delete($id){
            // Kiểm tra giáo viên có câu hỏi trong ngân hàng không
            if ($this->GiaoVienModel->countQuestionsByTeacher($id) > 0) {
                header('Location: ' . _WEB_ROOT . '/admin/giaovien?error=' . urlencode('Không thể xóa giáo viên này vì đã có câu hỏi trong ngân hàng đề.'));
                exit;
            }

            $this->GiaoVienModel->deleteNguoiDung($id);
            header('Location: ' . _WEB_ROOT . '/admin/giaovien');
            exit;
        }
    }