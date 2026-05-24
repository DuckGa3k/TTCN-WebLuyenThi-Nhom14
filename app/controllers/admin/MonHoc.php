<?php
    class MonHoc extends Controller{
        private $data = [];
        private $MonHocModel;
        public function __construct(){
            if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
                header('Location: ' . _WEB_ROOT . '/admin/login');
                exit;
            }
            $this->MonHocModel = $this->model('admin', 'MonHocModel');
        }
        public function index(){
            $this->data['listMonHoc'] = $this->MonHocModel->getAllMonHoc();
            $this->render('admin/monhoc/index', $this->data);
        }
        public function add(){
            $this->data['title'] = 'Thêm môn học';

            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                if ($this->MonHocModel->checkExistSubjectName($_POST['Tenmonhoc'])) {
                    header('Location: ' . _WEB_ROOT . '/admin/monhoc?error=' . urlencode('Tên môn học đã tồn tại'));
                    exit;
                }
                if(!preg_match('/^[\p{L}\d\s]+$/u', $_POST['Tenmonhoc'])) {
                    header('Location: ' . _WEB_ROOT . '/admin/monhoc?error=' . urlencode('Tên môn học không được chứa ký tự đặc biệt'));
                    exit;
                }
                if(empty($_POST['Tenmonhoc']) || mb_strlen($_POST['Tenmonhoc']) < 2) {
                    header('Location: ' . _WEB_ROOT . '/admin/monhoc?error=' . urlencode('Tên môn học phải từ 2 ký tự trở lên'));
                    exit;   
                }
                
                $check = $this->MonHocModel->addMonHoc($_POST);
                if ($check) {
                    header('Location: ' . _WEB_ROOT . '/admin/monhoc?success=' . urlencode('Thêm môn học thành công'));
                    exit;
                }
            }

            $this->render('admin/monhoc/add', $this->data);
        }
        public function edit(){
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $id = $_POST['id'];
                
                if ($this->MonHocModel->checkExistSubjectName($_POST['Tenmonhoc'], $id)) {
                    header('Location: ' . _WEB_ROOT . '/admin/monhoc?error=' . urlencode('Tên môn học đã tồn tại'));
                    exit;
                }
                if(!preg_match('/^[\p{L}\d\s]+$/u', $_POST['Tenmonhoc'])) {
                    header('Location: ' . _WEB_ROOT . '/admin/monhoc?error=' . urlencode('Tên môn học không được chứa ký tự đặc biệt'));
                    exit;
                }
                if(empty($_POST['Tenmonhoc']) || mb_strlen($_POST['Tenmonhoc']) < 2) {
                    header('Location: ' . _WEB_ROOT . '/admin/monhoc?error=' . urlencode('Tên môn học phải từ 2 ký tự trở lên'));
                    exit;   
                }
                if($this->MonHocModel->checkSubjectInUse($id)) {
                    header('Location: ' . _WEB_ROOT . '/admin/monhoc?error=' . urlencode('Tên môn học được gắn ở lớp học'));
                    exit;
                }

                $check = $this->MonHocModel->updateMonHoc($id, $_POST);
                if ($check) {
                    header('Location: ' . _WEB_ROOT . '/admin/monhoc?success=' . urlencode('Cập nhật thông tin môn học thành công'));
                    exit;
                }
            }
        }

        public function delete($id){
            // Kiểm tra môn học có đang được sử dụng trong lớp học nào không
            if ($this->model('admin', 'LopHocModel')->checkSubjectInUse($id)) {
                header('Location: ' . _WEB_ROOT . '/admin/monhoc?error=' . urlencode('Không thể xóa môn đang được sử dụng'));
                exit;
            }

            $this->MonHocModel->deleteMonHoc($id);
            header('Location: ' . _WEB_ROOT . '/admin/monhoc?success=' . urlencode('Xóa môn học thành công'));
            exit;
        }
    
    }