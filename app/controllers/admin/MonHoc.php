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
                $check = $this->MonHocModel->addMonHoc($_POST);
                if ($check) {
                    header('Location: ' . _WEB_ROOT . '/admin/monhoc');
                    exit;
                }
            }

            $this->render('admin/monhoc/add', $this->data);
        }
        public function edit($id){
            $this->data['title'] = 'Sửa môn học';
            $this->data['monhoc'] = $this->MonHocModel->getMonHocById($id);

            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $check = $this->MonHocModel->updateMonHoc($id, $_POST);
                if ($check) {
                    header('Location: ' . _WEB_ROOT . '/admin/monhoc');
                    exit;
                }
            }

            $this->render('admin/monhoc/edit', $this->data);
        }
        public function delete($id){
            $this->MonHocModel->deleteMonHoc($id);
            header('Location: ' . _WEB_ROOT . '/admin/monhoc');
            exit;
        }
    }