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
            $this->data['listGiaoVien'] = $this->GiaoVienModel->getNguoiDungbyRole('Giáo viên'); 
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

                $check = $this->GiaoVienModel->addNguoiDung($postData);
                if ($check) {
                    header('Location: ' . _WEB_ROOT . '/admin/giaovien');
                    exit;
                }
            }

            $this->render('admin/giaovien/add', $this->data);
        }
           public function update(){
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $id = $_POST['Manguoidung'] ?? '';
                $check = $this->GiaoVienModel->updateNguoiDung($id, $_POST);
                if ($check) {
                    header('Location: ' . _WEB_ROOT . '/admin/giaovien');
                    exit;
                }
            }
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