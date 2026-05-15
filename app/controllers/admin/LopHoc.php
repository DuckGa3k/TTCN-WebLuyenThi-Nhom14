<?php
    class LopHoc extends Controller{
        private $data = [];
        private $LopHocModel;
        public function __construct(){
            if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
                header('Location: ' . _WEB_ROOT . '/admin/login');
                exit;
            }
            $this->LopHocModel = $this->model('admin', 'LopHocModel');
        }
        public function index(){
            $this->data['listLopHoc'] = $this->LopHocModel->getAllLopHoc();
            $this->render('admin/lophoc/index', $this->data);
        }
        public function add(){
            $this->data['title'] = 'Thêm lớp học';
            $this->data['listMonHoc'] = $this->model('admin', 'MonHocModel')->getAllMonHoc();

            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                // Kiểm tra tên lớp tồn tại
                if ($this->LopHocModel->checkExistClassName($_POST['Tenlop'])) {
                    $this->data['error'] = 'Tên lớp đã tồn tại, vui lòng nhập tên khác';
                    $this->render('admin/lophoc/add', $this->data);
                    return;
                }

                $check = $this->LopHocModel->addLopHoc($_POST);
                if ($check) {
                    header('Location: ' . _WEB_ROOT . '/admin/lophoc');
                    exit;
                }
            }

            $this->render('admin/lophoc/add', $this->data);
        }
        public function edit($id){
            $this->data['title'] = 'Sửa lớp học';
            $this->data['lophoc'] = $this->LopHocModel->getLopHocById($id);

            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $check = $this->LopHocModel->updateLopHoc($id, $_POST);
                if ($check) {
                    header('Location: ' . _WEB_ROOT . '/admin/lophoc');
                    exit;
                }
            }

            $this->render('admin/lophoc/edit', $this->data);
        }
        public function delete($id){
            // Kiểm tra lớp có học viên không
            if ($this->LopHocModel->countStudentsInClass($id) > 0) {
                // Chuyển hướng kèm thông báo lỗi (cần xử lý hiển thị ở view)
                header('Location: ' . _WEB_ROOT . '/admin/lophoc?error=' . urlencode('Không thể xóa lớp đang có học viên'));
                exit;
            }

            $this->LopHocModel->deleteLopHoc($id);
            header('Location: ' . _WEB_ROOT . '/admin/lophoc');
            exit;
        }
        
    }