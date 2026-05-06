<?php
    class ChuyenDe extends Controller{
        private $data = [];
        public function __construct() {
            // Kiểm tra quyền Admin ngay khi khởi tạo Controller
            if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
                header('Location: ' . _WEB_ROOT . '/admin/login');
                exit;
            }
        }
        public function index(){
            $this->data['title'] = 'Quản lý chuyên đề';
            $this->render('admin/chuyende/index', $this->data);
        }
        public function add(){
            $this->data['title'] = 'Thêm chuyên đề';
            $this->render('admin/chuyende/add', $this->data);
        }
        public function edit($id){
            $this->data['title'] = 'Sửa chuyên đề';
            $this->data['id'] = $id;
            $this->render('admin/chuyende/edit', $this->data);
        }
        
    }