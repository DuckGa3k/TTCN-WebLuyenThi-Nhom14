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
             $this->NguoiDungModel = $this->model('admin', 'NguoiDungModel');
        }
        public function index(){
            $this->data['title'] = 'Quản lý lớp học';
            $this->data['listLopHoc'] = $this->LopHocModel->getAllLopHoc();
            $this->data['listMonHoc'] = $this->model('admin', 'MonHocModel')->getAllMonHoc();
             $this->data['listGiaoVien'] = $this->NguoiDungModel->getNguoiDungbyRole('Giáo viên');
             $this->data['listHocVien'] = $this->NguoiDungModel->getNguoiDungbyRole('Học viên');
            $this->render('admin/lophoc/index', $this->data);
        }
        public function add(){
            $this->data['title'] = 'Thêm lớp học';
            $this->data['listMonHoc'] = $this->model('admin', 'MonHocModel')->getAllMonHoc();
            $this->data['listGiaoVien'] = $this->NguoiDungModel->getNguoiDungbyRole('Giáo viên');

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
                if(empty($tenLop) || mb_strlen($tenLop) < 3) {
                    header('Location: ' . _WEB_ROOT . '/admin/lophoc?error=' . urlencode('Tên lớp học phải từ 3 ký tự trở lên'));
                    exit;
                }
                if(!preg_match('/^[\p{L}\d\s]+$/u', $tenLop)) {
                    header('Location: ' . _WEB_ROOT . '/admin/lophoc?error=' . urlencode('Tên lớp học không được chứa ký tự đặc biệt'));
                    exit;
                }
                // Chuẩn hóa dữ liệu POST để khớp với tên cột CSDL (viết hoa chữ cái đầu)
                $postData = [
                    'Tenlop'    => $tenLop,
                    'Mamonhoc'  => $maMonHoc,
                    'Mota'      => $_POST['mota'] ?? '',
                    'Trangthai' => $_POST['trangthai'] ?? 'Đang hoạt động'
                ];

                $id = $this->LopHocModel->addLopHoc($postData);
                if ($id) {
                    // Gán giáo viên cho lớp (vào bảng chitietgiangday)
                    $giangVienId = $_POST['Giangvien'] ?? '';
                    if (!empty($giangVienId)) {
                        $this->LopHocModel->updateGiaoVien($id, $giangVienId);
                    }
                    // Đồng bộ học viên nếu có chọn từ form add
                    $hocvienIds = $_POST['hocvien'] ?? [];
                    if (!empty($hocvienIds)) {
                        $this->LopHocModel->syncStudents($id, $hocvienIds);
                    }
                    header('Location: ' . _WEB_ROOT . '/admin/lophoc?success=' . urlencode('Thêm lớp học thành công'));
                    exit;
                }
            }

            $this->render('admin/lophoc/add', $this->data);
        }

        public function edit(){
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

        // Cập nhật giáo viên (vào bảng chitietgiangday)
        $giangVienId = $_POST['Giangvien'] ?? '';
        if (!empty($giangVienId)) {
            $this->LopHocModel->updateGiaoVien($id, $giangVienId);
        }
        if(!preg_match('/^[\p{L}\d\s]+$/u', $postData['Tenlop'])) {
            header('Location: ' . _WEB_ROOT . '/admin/lophoc?error=' . urlencode('Tên lớp học không được chứa ký tự đặc biệt'));
            exit;
        }
         if(empty($postData['Tenlop']) || mb_strlen($postData['Tenlop']) < 3) {
                    header('Location: ' . _WEB_ROOT . '/admin/lophoc?error=' . urlencode('Tên lớp học phải từ 3 ký tự trở lên'));
                    exit;
                }

        // Cập nhật danh sách học viên
        $hocvienIds = $_POST['hocvien'] ?? [];
        $this->LopHocModel->syncStudents($id, $hocvienIds);
        
        // Đưa lệnh chuyển hướng ra ngoài câu điều kiện if để luôn luôn quay về trang danh sách
        header('Location: ' . _WEB_ROOT . '/admin/lophoc?success=' . urlencode('Cập nhật thông tin lớp học thành công'));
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
            header('Location: ' . _WEB_ROOT . '/admin/lophoc?success=' . urlencode('Cập nhật trạng thái lớp học thành công'));
            exit;
        }

        public function delete($id){
            // Kiểm tra lớp có học viên không
            if ($this->LopHocModel->countStudentsInClass($id) > 0) {
                // Chuyển hướng kèm thông báo lỗi (cần xử lý hiển thị ở view)
                header('Location: ' . _WEB_ROOT . '/admin/lophoc?error=' . urlencode('Không thể xóa lớp đang có học viên'));
                exit;
            }

            $this->LopHocModel->deleteLopHoc($id);
            header('Location: ' . _WEB_ROOT . '/admin/lophoc?success=' . urlencode('Xóa lớp học thành công'));
            exit;
        }
        
    }