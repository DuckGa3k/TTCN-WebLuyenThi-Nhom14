<?php
    class ChuyenDe extends Controller{
        private $data = [];
        private $ChuyenDeModel;
        private $MonHocModel;

        public function __construct() {
            // Kiểm tra quyền Admin ngay khi khởi tạo Controller
            if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
                header('Location: ' . _WEB_ROOT . '/admin/login');
                exit;
            }
            $this->ChuyenDeModel = $this->model('admin', 'ChuyenDeModel');
            $this->MonHocModel = $this->model('admin', 'MonHocModel');
        }
        public function index(){
            $this->data['title'] = 'Quản lý chuyên đề';
            $this->data['listChuyenDe'] = $this->ChuyenDeModel->getAllChuyenDe();
            $this->render('admin/chuyende/index', $this->data);
        }
        public function add(){
            $this->data['title'] = 'Thêm chuyên đề';
            $this->data['listMonHoc'] = $this->MonHocModel->getAllMonHoc();

            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $check = $this->ChuyenDeModel->addChuyenDe($_POST);
                if ($check) {
                    header('Location: ' . _WEB_ROOT . '/admin/chuyende');
                    exit;
                }
            }

            $this->render('admin/chuyende/add', $this->data);
        }
        public function edit($id){
            $this->data['title'] = 'Sửa chuyên đề';
            $this->data['chuyende'] = $this->ChuyenDeModel->getChuyenDeById($id);
            $this->data['listMonHoc'] = $this->MonHocModel->getAllMonHoc();

            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $check = $this->ChuyenDeModel->updateChuyenDe($id, $_POST);
                if ($check) {
                    header('Location: ' . _WEB_ROOT . '/admin/chuyende');
                    exit;
                }
            }

            $this->render('admin/chuyende/edit', $this->data);
        }
        public function delete($id){
            $this->ChuyenDeModel->deleteChuyenDe($id);
            header('Location: ' . _WEB_ROOT . '/admin/chuyende');
            exit;
        }
    }