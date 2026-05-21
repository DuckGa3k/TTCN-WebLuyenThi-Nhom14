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
            $this->data['listMonHoc'] = $this->MonHocModel->getAllMonHoc();
            $this->render('admin/chuyende/index', $this->data);
        }
        public function add(){
            $this->data['title'] = 'Thêm chuyên đề';
            $this->data['listMonHoc'] = $this->MonHocModel->getAllMonHoc();

            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                if ($this->ChuyenDeModel->checkExistTopicName($_POST['Tenchuyende'], $_POST['Mamonhoc'])) {
                    $this->data['error'] = 'Tên chuyên đề đã tồn tại trong môn học này';
                    $this->render('admin/chuyende/add', $this->data);
                    return;
                }
                if(htmlspecialchars($_POST['Tenchuyende']) !== $_POST['Tenchuyende'] || !preg_match('/^[\p{L}\d\s]+$/u', $_POST['Tenchuyende'])) {
                    $this->data['error'] = 'Tên chuyên đề không được chứa ký tự đặc biệt hoặc biểu tượng';
                    $this->render('admin/chuyende/add', $this->data);
                    return;
                }
                 if(empty($_POST['Tenchuyende']) || mb_strlen($_POST['Tenchuyende']) < 3) {
                    $this->data['error'] = 'Tên chuyên đề phải từ 3 ký tự trở lên';
                    $this->render('admin/chuyende/add', $this->data);
                    return;
                }
                 if(empty($_POST['Mamonhoc'])) {
                    $this->data['error'] = 'Vui lòng chọn môn học cho chuyên đề';
                    $this->render('admin/chuyende/add', $this->data);
                    return;
                }

                $check = $this->ChuyenDeModel->addChuyenDe($_POST);
                if ($check) {
                    header('Location: ' . _WEB_ROOT . '/admin/chuyende');
                    exit;
                }
            }

            $this->render('admin/chuyende/add', $this->data);
        }
        public function edit(){
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $id = $_POST['id'] ?? '';
                
                $postData = [
                    'Tenchuyende' => $_POST['Tenchuyende'] ?? '',
                    'Mamonhoc'    => $_POST['Mamonhoc'] ?? ''
                ];
                if ($this->ChuyenDeModel->checkExistTopicName($postData['Tenchuyende'], $postData['Mamonhoc'], $id)) {
                    header('Location: ' . _WEB_ROOT . '/admin/chuyende?error=' . urlencode('Tên chuyên đề đã tồn tại trong môn học này'));
                    exit;
                }
                if( htmlspecialchars($_POST['Tenchuyende']) !== $_POST['Tenchuyende'] || !preg_match('/^[\p{L}\d\s]+$/u', $_POST['Tenchuyende'])||!preg_match('/^[\p{L}\d\s]+$/u', $_POST['Tenchuyende'])) {
                    $this->data['error'] = 'Tên chuyên đề không được chứa ký tự đặc biệt';
                    $this->render('admin/chuyende/index', $this->data);
                    return;
                }
                 if(empty($_POST['Tenchuyende']) || mb_strlen($_POST['Tenchuyende']) < 3) {
                    $this->data['error'] = 'Tên chuyên đề phải từ 3 ký tự trở lên';
                    $this->render('admin/chuyende/add', $this->data);
                    return;
                }
                 if(empty($_POST['Mamonhoc'])) {
                    $this->data['error'] = 'Vui lòng chọn môn học cho chuyên đề';
                    $this->render('admin/chuyende/add', $this->data);
                    return;
                }
                $check = $this->ChuyenDeModel->updateChuyenDe($id, $postData);
                if ($check) {
                    header('Location: ' . _WEB_ROOT . '/admin/chuyende');
                    exit;
                } else {
                    header('Location: ' . _WEB_ROOT . '/admin/chuyende?error=' . urlencode('Cập nhật chuyên đề thất bại'));
                    exit;
                }
            }
            
            header('Location: ' . _WEB_ROOT . '/admin/chuyende');
            exit;
        }
        public function delete($id){
            // Kiểm tra chuyên đề có câu hỏi không
            $countQuestions = $this->ChuyenDeModel->countQuestionsInTopic($id);
            if ($countQuestions > 0) {
                header('Location: ' . _WEB_ROOT . '/admin/chuyende?error=' . urlencode("Chuyên đề đang được sử dụng trong $countQuestions câu hỏi, không thể xóa."));
                exit;
            }

            $this->ChuyenDeModel->deleteChuyenDe($id);
            header('Location: ' . _WEB_ROOT . '/admin/chuyende');
            exit;
        }
    }