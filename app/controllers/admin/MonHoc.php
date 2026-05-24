<?php
class MonHoc extends Controller
{
    private $data = [];
    private $MonHocModel;
    public function __construct()
    {
        if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
            header('Location: ' . _WEB_ROOT . '/admin/login');
            exit;
        }
        $this->MonHocModel = $this->model('admin', 'MonHocModel');
    }
    public function index()
    {
        $this->data['listMonHoc'] = $this->MonHocModel->getAllMonHoc();
        $this->render('admin/monhoc/index', $this->data);
    }
    public function add()
    {
        $this->data['title'] = 'Thêm môn học';

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if ($this->MonHocModel->checkExistSubjectName($_POST['Tenmonhoc'])) {
                header('Location: ' . _WEB_ROOT . '/admin/monhoc?error=' . urlencode('Tên môn học đã tồn tại'));
                exit;
            }
            if (!preg_match('/^[\p{L}\d\s]+$/u', $_POST['Tenmonhoc'])) {
                header('Location: ' . _WEB_ROOT . '/admin/monhoc?error=' . urlencode('Tên môn học không được chứa ký tự đặc biệt'));
                exit;
            }
            if (empty($_POST['Tenmonhoc']) || mb_strlen($_POST['Tenmonhoc']) < 2) {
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
    public function edit($id = null)
    {
        // Nếu có id từ URL (GET request), lấy thông tin môn học để hiển thị form
        if ($id) {
            $monHoc = $this->MonHocModel->getMonHocById($id);
            if (!$monHoc) {
                header('Location: ' . _WEB_ROOT . '/admin/monhoc?error=' . urlencode('Môn học không tồn tại'));
                exit;
            }
            $this->data['monHoc'] = $monHoc;
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['Mamonhoc'] ?? '';
            $tenMonHoc = trim($_POST['Tenmonhoc'] ?? '');

            if (empty($id)) {
                header('Location: ' . _WEB_ROOT . '/admin/monhoc?error=' . urlencode('Mã môn học không hợp lệ'));
                exit;
            }

            if (empty($tenMonHoc) || mb_strlen($tenMonHoc) < 2) {
                header('Location: ' . _WEB_ROOT . '/admin/monhoc?error=' . urlencode('Tên môn học phải từ 2 ký tự trở lên'));
                exit;
            }

            if (!preg_match('/^[\p{L}\d\s]+$/u', $tenMonHoc)) {
                header('Location: ' . _WEB_ROOT . '/admin/monhoc?error=' . urlencode('Tên môn học không được chứa ký tự đặc biệt'));
                exit;
            }

            if ($this->MonHocModel->checkExistSubjectName($tenMonHoc, $id)) {
                header('Location: ' . _WEB_ROOT . '/admin/monhoc?error=' . urlencode('Tên môn học đã tồn tại'));
                exit;
            }
            if ($this->model('admin', 'LopHocModel')->checkSubjectInUse($id)) {
                header('Location: ' . _WEB_ROOT . '/admin/monhoc?error=' . urlencode('Không thể sửa môn học đang được sử dụng trong lớp học'));
                exit;
            }

            $check = $this->MonHocModel->updateMonHoc($id, ['Tenmonhoc' => $tenMonHoc]);

            if ($check) {
                header('Location: ' . _WEB_ROOT . '/admin/monhoc?success=' . urlencode('Cập nhật thông tin môn học thành công'));
                exit;
            }
        }
        $this->render('admin/monhoc/edit', $this->data);
    }

    public function delete($id)
    {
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