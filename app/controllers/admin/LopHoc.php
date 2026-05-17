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
            $this->data['listMonHoc'] = $this->model('admin', 'MonHocModel')->getAllMonHoc();
            $this->render('admin/lophoc/index', $this->data);
        }
        public function add(){
            $this->data['title'] = 'Thêm lớp học';
            $this->data['listMonHoc'] = $this->model('admin', 'MonHocModel')->getAllMonHoc();

            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                // Kiểm tra tên lớp tồn tại
                $tenLop = $_POST['Tenlop'] ?? '';
                $maMonHoc = $_POST['Mamonhoc'] ?? '';

                if (empty($maMonHoc)) {
                    header('Location: ' . _WEB_ROOT . '/admin/lophoc?error=' . urlencode('Vui lòng chọn môn học'));
                    exit;
                }

                if ($this->LopHocModel->checkExistClassName($tenLop)) {
                    header('Location: ' . _WEB_ROOT . '/admin/lophoc?error=' . urlencode('Tên lớp học đã tồn tại'));
                    exit;
                }
                
                // Chuẩn hóa dữ liệu POST để khớp với tên cột CSDL (viết hoa chữ cái đầu)
                $postData = [
                    'Tenlop'    => $tenLop,
                    'Mamonhoc'  => $maMonHoc,
                    'Mota'      => $_POST['mota'] ?? '',
                    'Trangthai' => $_POST['trangthai'] ?? 'Đang hoạt động'
                ];

                $check = $this->LopHocModel->addLopHoc($postData);
                if ($check) {
                    header('Location: ' . _WEB_ROOT . '/admin/lophoc');
                    exit;
                }
            }

            $this->render('admin/lophoc/add', $this->data);
        }

 public function update(){
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $id = $_POST['Malop'] ?? '';
        
        $postData = [
            'Tenlop'    => $_POST['Tenlop'] ?? '',
            'Mamonhoc'  => $_POST['Mamonhoc'] ?? '',
            'Mota'      => $_POST['mota'] ?? '',
            'Trangthai' => trim($_POST['trangthai'] ?? 'Đang hoạt động')
        ];

        // Thực hiện cập nhật
        $this->LopHocModel->updateLopHoc($id, $postData);
        
        // Đưa lệnh chuyển hướng ra ngoài câu điều kiện if để luôn luôn quay về trang danh sách
        header('Location: ' . _WEB_ROOT . '/admin/lophoc');
        exit;
    }
}

        public function status($id){
            $lophoc = $this->LopHocModel->getLopHocById($id);
            if($lophoc){
                $currentStatus = $lophoc['Trangthai'] ?? '';
                // Kiểm tra linh hoạt: nếu chứa chữ "Đang" thì coi là đang hoạt động
                $isActive = (mb_stripos($currentStatus, 'Đang') !== false);
                $newStatus = $isActive ? 'Dừng hoạt động' : 'Đang hoạt động';
                $this->LopHocModel->updateStatus($id, $newStatus);
            }
            header('Location: ' . _WEB_ROOT . '/admin/lophoc');
            exit;
        }

        public function edit($id){
            $this->data['title'] = 'Sửa lớp học';
            $this->data['lophoc'] = $this->LopHocModel->getLopHocById($id);
            $this->data['listMonHoc'] = $this->model('admin', 'MonHocModel')->getAllMonHoc();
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