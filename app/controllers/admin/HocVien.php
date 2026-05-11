<?php
    class HocVien extends Controller{
        private $data = [];
        private $HocVienModel;
        public function __construct(){
            // Kiểm tra quyền Admin
            if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
                header('Location: ' . _WEB_ROOT . '/admin/login');
                exit;
            }
            // Load model từ thư mục admin
            $this->HocVienModel = $this->model('admin', 'NguoiDungModel'); 
        }
        public function index(){
            $this->data['title'] = 'Quản lý học viên';
            // Giả sử sử dụng NguoiDungModel để lấy danh sách theo vai trò
            $this->data['listHocVien'] = $this->HocVienModel->getAllNguoiDung(); 
            $this->render('admin/hocvien/index', $this->data);
        }
        public function add(){
            $this->data['title'] = 'Thêm học viên';
            
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $postData = $_POST;
                $postData['Vaitro'] = 'Học viên';
                $check = $this->HocVienModel->addNguoiDung($postData);
                if ($check) {
                    header('Location: ' . _WEB_ROOT . '/admin/hocvien');
                    exit;
                }
            }
            
            $this->render('admin/hocvien/add', $this->data);
        }
        public function edit($id){
            $this->data['title'] = 'Sửa học viên';
            $this->data['hocvien'] = $this->HocVienModel->getNguoiDungById($id);
            
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $postData = $_POST;
                $check = $this->HocVienModel->updateNguoiDung($id, $postData);
                if ($check) {
                    header('Location: ' . _WEB_ROOT . '/admin/hocvien');
                    exit;
                }
            }

            $this->render('admin/hocvien/edit', $this->data);
        }
        public function delete($id){
            $this->HocVienModel->deleteNguoiDung($id);
            header('Location: ' . _WEB_ROOT . '/admin/hocvien');
            exit;
        }
        
    }