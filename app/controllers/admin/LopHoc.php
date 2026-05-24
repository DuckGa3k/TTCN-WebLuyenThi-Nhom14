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

            // Lấy toàn bộ danh sách để tính toán phân trang
            $allLopHoc = $this->LopHocModel->getAllLopHoc();
            $this->data['perPage'] = 10; // Số lượng mục mỗi trang
            $this->data['currentPage'] = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            $this->data['totalPages'] = ceil(count($allLopHoc) / $this->data['perPage']);
            
            // Cắt mảng để hiển thị đúng dữ liệu cho trang hiện tại
            $offset = ($this->data['currentPage'] - 1) * $this->data['perPage'];
            $this->data['listLopHoc'] = array_slice($allLopHoc, $offset, $this->data['perPage']);

            $this->data['listMonHoc'] = $this->model('admin', 'MonHocModel')->getAllMonHoc();
             $this->data['listGiaoVien'] = $this->NguoiDungModel->getNguoiDungbyRole('Giáo viên');
             $this->data['listHocVien'] = $this->NguoiDungModel->getNguoiDungbyRole('Học viên');

            // Lấy hoạt động gần đây để hiển thị ở panel phía dưới, tránh lỗi Undefined array key
            $recentRaw = $this->NguoiDungModel->query("
                SELECT nd.Hoten, ls.Tongdiem, dt.Tendethi, ls.Thoigiannop
                FROM lichsulamde ls
                JOIN nguoidung nd ON ls.Mahocvien = nd.Manguoidung
                JOIN dethi dt ON ls.Madethi = dt.Madethi
                ORDER BY ls.Thoigiannop DESC
                LIMIT 5
            ", [], true)->fetchAll();

            $this->data['activities'] = [];
            foreach($recentRaw as $act) {
                $this->data['activities'][] = [
                    'dot'  => 'green',
                    'text' => "Học viên <strong>{$act['Hoten']}</strong> hoàn thành đề <strong>{$act['Tendethi']}</strong> — đạt <strong>{$act['Tongdiem']}/10</strong>",
                    'time' => date('H:i d/m', strtotime($act['Thoigiannop']))
                ];
            }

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
                // Lấy ID lớp học (hỗ trợ cả hoa/thường để tránh lỗi mismatch với view)
                $id = $_POST['Malop'] ?? $_POST['malop'] ?? '';
                
                if (empty($id)) {
                    header('Location: ' . _WEB_ROOT . '/admin/lophoc?error=' . urlencode('Mã lớp học không hợp lệ hoặc bị thiếu.'));
                    exit;
                }

                // 2. Kiểm tra tính hợp lệ của dữ liệu trước khi lưu
                $tenLop = trim($_POST['Tenlop'] ?? '');
                if(empty($tenLop) || mb_strlen($tenLop) < 3) {
                    header('Location: ' . _WEB_ROOT . '/admin/lophoc?error=' . urlencode('Tên lớp học phải từ 3 ký tự trở lên'));
                    exit;
                }
                if(!preg_match('/^[\p{L}\d\s]+$/u', $tenLop)) {
                    header('Location: ' . _WEB_ROOT . '/admin/lophoc?error=' . urlencode('Tên lớp học không được chứa ký tự đặc biệt'));
                    exit;
                }

                $postData = [
                    'Tenlop'    => $tenLop,
                    'Mamonhoc'  => $_POST['Mamonhoc'] ?? '',
                    'Mota'      => $_POST['mota'] ?? '',
                    'Trangthai' => trim($_POST['trangthai'] ?? 'Đang hoạt động')
                ];

                // 3. Thực hiện cập nhật sau khi đã validate thành công
                $this->LopHocModel->updateLopHoc($id, $postData);

                // Cập nhật giáo viên (vào bảng chitietgiangday)
                $giangVienId = $_POST['Giangvien'] ?? '';
                if (!empty($giangVienId)) {
                    $this->LopHocModel->updateGiaoVien($id, $giangVienId);
                }

                // Cập nhật danh sách học viên
                $hocvienIds = $_POST['hocvien'] ?? [];
                $this->LopHocModel->syncStudents($id, $hocvienIds);
                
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

        /**
         * Cung cấp dữ liệu thống kê phổ điểm cho Chart.js
         * Đáp ứng yêu cầu: Trực quan hóa dữ liệu đánh giá chất lượng
         */
        public function getStatistics($id) {
            // Giả định Model có hàm lấy phân phối điểm số của lớp
            // Phổ điểm từ 0-10
            $scoreDistribution = $this->LopHocModel->getScoreDistributionByClass($id);
            
            // Tính tỷ lệ hoàn thành (Học viên đã thi / Tổng học viên)
            $totalStudents = $this->LopHocModel->countStudentsInClass($id);
            $completedStudents = $this->LopHocModel->countStudentsFinishedExam($id);
            
            // Lấy danh sách chi tiết học viên và điểm số cao nhất của họ trong lớp này
            $studentDetails = $this->LopHocModel->getStudentScoresByClass($id);

            $response = [
                'status' => 'success',
                'data' => [
                    'labels' => ['0-2', '2-4', '4-6', '6-8', '8-10'],
                    'scores' => $scoreDistribution,
                    'completion' => [
                        'total' => $totalStudents,
                        'completed' => $completedStudents,
                        'rate' => ($totalStudents > 0) ? round(($completedStudents / $totalStudents) * 100, 2) : 0
                    ],
                    'studentDetails' => $studentDetails
                ]
            ];

            header('Content-Type: application/json');
            echo json_encode($response);
            exit;
        }
        
    }