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
            $this->data['listGiaoVien'] = $this->GiaoVienModel->getAllNguoiDung(); 
            $this->render('admin/giaovien/index', $this->data);
        }
        public function add(){
            $this->data['title'] = 'Thêm giáo viên';

            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $postData = $_POST;
                $postData['Vaitro'] = 'Giáo viên';
                $check = $this->GiaoVienModel->addNguoiDung($postData);
                if ($check) {
                    header('Location: ' . _WEB_ROOT . '/admin/giaovien');
                    exit;
                }
            }

            $this->render('admin/giaovien/add', $this->data);
        }
        public function edit($id){
            $this->data['title'] = 'Sửa giáo viên';
            $this->data['giaovien'] = $this->GiaoVienModel->getNguoiDungById($id);

            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $check = $this->GiaoVienModel->updateNguoiDung($id, $_POST);
                if ($check) {
                    header('Location: ' . _WEB_ROOT . '/admin/giaovien');
                    exit;
                }
            }

            $this->render('admin/giaovien/edit', $this->data);
        }
        public function delete($id){
            $this->GiaoVienModel->deleteNguoiDung($id);
            header('Location: ' . _WEB_ROOT . '/admin/giaovien');
            exit;
        }
    }