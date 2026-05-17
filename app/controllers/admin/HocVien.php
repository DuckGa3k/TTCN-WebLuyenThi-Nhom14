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
                if ($this->HocVienModel->checkExistAccount($postData['Email'] ?? '')) {
                    header('Location: ' . _WEB_ROOT . '/admin/hocvien?error=' . urlencode('Email này đã được đăng ký cho một học viên khác.'));
                    exit;
                }

                $check = $this->HocVienModel->addNguoiDung($postData);
                if ($check) {
                    header('Location: ' . _WEB_ROOT . '/admin/hocvien');
                    exit;
                }
            }
            
            $this->render('admin/hocvien/add', $this->data);
        }

        public function update(){
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $id = $_POST['Manguoidung'] ?? '';
                $check = $this->HocVienModel->updateNguoiDung($id, $_POST);
                if ($check) {
                    header('Location: ' . _WEB_ROOT . '/admin/hocvien');
                    exit;
                }
            }
        }

        public function edit($id){
            $this->data['title'] = 'Sửa học viên';
            $this->data['hocvien'] = $this->HocVienModel->getNguoiDungById($id);
            $this->data['listLopHoc'] = $this->LopHocModel->getAllLopHoc();
            $this->render('admin/hocvien/edit', $this->data);
        }
        public function import(){
            $this->data['title'] = 'Nhập học viên từ Excel';
            
            if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['excel_file'])) {
                $file = $_FILES['excel_file'];
                $filePath = $file['tmp_name'];
                
                // Kiểm tra định dạng file
                $allowedTypes = ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/vnd.ms-excel'];
                if (!in_array($file['type'], $allowedTypes)) {
                    $this->data['error'] = 'Vui lòng tải lên file Excel (.xlsx hoặc .xls).';
                    $this->render('admin/hocvien/import', $this->data);
                    return;
                }

                // Xử lý import file Excel
                require_once _DIR_ROOT . '/vendor/autoload.php';
                $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($filePath);
                $worksheet = $spreadsheet->getActiveSheet();
                $rows = $worksheet->toArray();

                // Bỏ qua hàng tiêu đề
                array_shift($rows);

                foreach ($rows as $row) {
                    $postData = [
                        'Hoten' => $row[0],
                        'Email' => $row[1],
                        'Sdt' => $row[2],
                        'Malop' => $row[3],
                        'Vaitro' => 'Học viên',
                        'Ngaytao' => date('Y-m-d H:i:s')
                    ];
                    // Thêm học viên vào database
                    $this->HocVienModel->addNguoiDung($postData);
                }

                header('Location: ' . _WEB_ROOT . '/admin/hocvien');
                exit;
            }
            
            $this->render('admin/hocvien/import', $this->data);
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