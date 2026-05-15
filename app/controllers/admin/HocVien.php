<?php
    class HocVien extends Controller{
        private $data = [];
        private $HocVienModel;
        private $LopHocModel;
        public function __construct(){
            // Kiểm tra quyền Admin
            if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
                header('Location: ' . _WEB_ROOT . '/admin/login');
                exit;
            }
            // Load model từ thư mục admin
            $this->HocVienModel = $this->model('admin', 'NguoiDungModel'); 
            $this->LopHocModel = $this->model('admin', 'LopHocModel');
        }

        public function index(){
            $this->data['title'] = 'Quản lý học viên';
            
            // Xử lý bộ lọc từ GET request
            $filters = [
                'Hoten' => $_GET['search'] ?? '',
                'Email' => $_GET['email'] ?? '',
                'Sdt'   => $_GET['sdt'] ?? '',
                'Malop' => $_GET['malop'] ?? '',
                'Trangthai' => $_GET['trangthai'] ?? '',
                'Vaitro' => 'Học viên'
            ];

            $this->data['listHocVien'] = $this->HocVienModel->getNguoiDungWithFilters($filters);
            $this->data['listLopHoc'] = $this->LopHocModel->getAllLopHoc();
            $this->render('admin/hocvien/index', $this->data);
        }

        public function add(){
            $this->data['title'] = 'Thêm học viên';
            $this->data['listLopHoc'] = $this->LopHocModel->getAllLopHoc();
            
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $postData = $_POST;
                $postData['Vaitro'] = 'Học viên';
                $postData['Ngaytao'] = date('Y-m-d H:i:s');
                
                // Kiểm tra tên tài khoản tồn tại
                if ($this->HocVienModel->checkExistAccount($postData['Tendangnhap'])) {
                    $this->data['error'] = 'Tên tài khoản đã tồn tại.';
                    $this->render('admin/hocvien/add', $this->data);
                    return;
                }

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
            $this->data['listLopHoc'] = $this->LopHocModel->getAllLopHoc();
            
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

        public function toggleStatus($id) {
            $status = $_POST['status'] ?? 'Khóa';
            $this->HocVienModel->updateStatus($id, $status);
            header('Location: ' . _WEB_ROOT . '/admin/hocvien');
            exit;
        }

        public function delete($id){
            $this->HocVienModel->deleteNguoiDung($id);
            header('Location: ' . _WEB_ROOT . '/admin/hocvien');
            exit;
        }
    }