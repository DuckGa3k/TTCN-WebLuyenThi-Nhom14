<?php

class Trangchu extends Controller {
    public function __construct() {
        // Kiểm tra quyền Admin ngay khi khởi tạo Controller
        if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
            header('Location: ' . _WEB_ROOT . '/admin/login');
            exit;
        }
    }

    public function index() {
      $nguoiDungModel = $this->model('admin', 'NguoiDungModel');
      $lopHocModel = $this->model('admin', 'LopHocModel');
        
        // 1. Lấy con số thống kê tổng quan
        $countHocVien = $nguoiDungModel->query("SELECT COUNT(*) FROM nguoidung WHERE Vaitro = 'Học viên'", [], true)->fetchColumn();
        $countGiaoVien = $nguoiDungModel->query("SELECT COUNT(*) FROM nguoidung WHERE Vaitro = 'Giáo viên'", [], true)->fetchColumn();
        $countChuyenDe = $nguoiDungModel->query("SELECT COUNT(*) FROM chuyende", [], true)->fetchColumn();
        $countLuotHocNay = $nguoiDungModel->query("SELECT COUNT(*) FROM lichsulamde WHERE DATE(Thoigianbatdau) = CURDATE()", [], true)->fetchColumn();
        $countCauHoi = $nguoiDungModel->query("SELECT COUNT(*) FROM cauhoi", [], true)->fetchColumn();

        $stats = [
            ['label' => 'Học viên',          'value' => number_format($countHocVien, 0, ',', '.'), 'change' => 'Tổng số học viên', 'color' => 'blue',  'icon' => '👥'],
            ['label' => 'Giáo viên',         'value' => number_format($countGiaoVien, 0, ',', '.'), 'change' => 'Tổng số giáo viên', 'color' => 'indigo', 'icon' => '🎓'],
            ['label' => 'Chuyên đề học tập', 'value' => $countChuyenDe,    'change' => 'Tổng số chuyên đề', 'color' => 'gold',  'icon' => '📋'],
            ['label' => 'Lượt học hôm nay',  'value' => $countLuotHocNay,   'change' => 'Lượt thi hôm nay',    'color' => 'green', 'icon' => '✅'],
            ['label' => 'Câu hỏi trong kho', 'value' => number_format($countCauHoi, 0, ',', '.'), 'change' => 'Tổng số câu hỏi',    'color' => 'red',   'icon' => '❓'],
        ];

        // 2. Lấy danh sách chuyên đề mới nhất kèm số lượng câu hỏi
        $latestTopicsRaw = $nguoiDungModel->query("
            SELECT cd.*, mh.Tenmonhoc, 
                   (SELECT COUNT(*) FROM cauhoi ch WHERE ch.Machuyende = cd.Machuyende) as QuestionCount
            FROM chuyende cd
            LEFT JOIN monhoc mh ON cd.Mamonhoc = mh.Mamonhoc
            ORDER BY cd.Machuyende DESC
            LIMIT 4
        ", [], true)->fetchAll();

        $topics = [];
        foreach($latestTopicsRaw as $row) {
            $topics[] = [
                'name'   => $row['Tenchuyende'],
                'meta'   => ($row['Tenmonhoc'] ?? 'Chưa rõ') . " · " . $row['QuestionCount'] . " câu hỏi",
                'status' => 'active',
                'label'  => 'Mở'
            ];
        }

        // 3. Bảng xếp hạng hôm nay (theo điểm số cao nhất của các bài thi trong ngày)
        $topStudentsRaw = $nguoiDungModel->query("
            SELECT nd.Hoten, MAX(ls.Tongdiem) as MaxDiem, mh.Tenmonhoc
            FROM lichsulamde ls
            JOIN nguoidung nd ON ls.Mahocvien = nd.Manguoidung
            JOIN dethi dt ON ls.Madethi = dt.Madethi
            JOIN monhoc mh ON dt.Mamonhoc = mh.Mamonhoc
            WHERE DATE(ls.Thoigiannop) = CURDATE()
            GROUP BY nd.Manguoidung, mh.Mamonhoc
            ORDER BY MaxDiem DESC
            LIMIT 4
        ", [], true)->fetchAll();

        $top_students = [];
        $colors = ['#fef9c3', '#dbeafe', '#dcfce7', '#fce7f3'];
        $tcolors = ['#854d0e', '#1e40af', '#166534', '#9d174d'];
        foreach($topStudentsRaw as $idx => $s) {
            $top_students[] = [
                'initials' => mb_strtoupper(mb_substr($s['Hoten'], 0, 2, 'UTF-8'), 'UTF-8'),
                'name'     => $s['Hoten'],
                'info'     => $s['Tenmonhoc'] . " · Điểm cao nhất",
                'score'    => $s['MaxDiem'],
                'color'    => $colors[$idx % 4],
                'tcolor'   => $tcolors[$idx % 4]
            ];
        }

        // 4. Hoạt động gần đây (Lượt nộp bài mới nhất)
        $recentRaw = $nguoiDungModel->query("
            SELECT nd.Hoten, ls.Tongdiem, dt.Tendethi, ls.Thoigiannop
            FROM lichsulamde ls
            JOIN nguoidung nd ON ls.Mahocvien = nd.Manguoidung
            JOIN dethi dt ON ls.Madethi = dt.Madethi
            ORDER BY ls.Thoigiannop DESC
            LIMIT 4
        ", [], true)->fetchAll();

        $activities = [];
        foreach($recentRaw as $act) {
            $activities[] = [
                'dot'  => 'green',
                'text' => "Học viên <strong>{$act['Hoten']}</strong> hoàn thành đề <strong>{$act['Tendethi']}</strong> — đạt <strong>{$act['Tongdiem']}/10</strong>",
                'time' => date('H:i d/m', strtotime($act['Thoigiannop']))
            ];
        }

        // 5. Dữ liệu cho biểu đồ: Lượt thi trong 7 ngày gần nhất (Biểu đồ Line/Bar)
        $chartRaw = $nguoiDungModel->query("
            SELECT DATE(Thoigianbatdau) as Date, COUNT(*) as Count
            FROM lichsulamde
            WHERE Thoigianbatdau >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
            GROUP BY DATE(Thoigianbatdau)
            ORDER BY Date ASC
        ", [], true)->fetchAll();

        $chartLabels = [];
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $chartLabels[] = date('d/m', strtotime($date));
            
            $val = 0;
            foreach($chartRaw as $row) {
                if ($row['Date'] == $date) { $val = (int)$row['Count']; break; }
            }
            $chartData[] = $val;
        }

        // 6. Thống kê tỷ lệ câu hỏi theo môn học (Biểu đồ Pie/Doughnut)
        $questionDistRaw = $nguoiDungModel->query("
            SELECT mh.Tenmonhoc, COUNT(ch.Macauhoi) as Count
            FROM monhoc mh
            LEFT JOIN chuyende cd ON mh.Mamonhoc = cd.Mamonhoc
            LEFT JOIN cauhoi ch ON cd.Machuyende = ch.Machuyende
            GROUP BY mh.Mamonhoc
        ", [], true)->fetchAll();

        $distLabels = array_column($questionDistRaw, 'Tenmonhoc');
        $distCounts = array_map('intval', array_column($questionDistRaw, 'Count'));

        // 7. Thống kê phân bố giáo viên theo môn (Dựa trên lớp đang phụ trách)
        $teacherDistRaw = $nguoiDungModel->query("
            SELECT mh.Tenmonhoc, COUNT(DISTINCT ctgd.Magiaovien) as Count
            FROM monhoc mh
            LEFT JOIN lophoc lh ON mh.Mamonhoc = lh.Mamonhoc
            LEFT JOIN chitietgiangday ctgd ON lh.Malop = ctgd.Malop
            WHERE ctgd.Magiaovien IS NOT NULL
            GROUP BY mh.Mamonhoc
        ", [], true)->fetchAll();

        $teacherLabels = array_column($teacherDistRaw, 'Tenmonhoc');
        $teacherCounts = array_map('intval', array_column($teacherDistRaw, 'Count'));

        // 9. Thống kê hiệu suất biên soạn câu hỏi của giáo viên (Top 5)
        $teacherPerfRaw = $nguoiDungModel->query("
            SELECT nd.Hoten, COUNT(ch.Macauhoi) as Count
            FROM nguoidung nd
            LEFT JOIN cauhoi ch ON nd.Manguoidung = ch.Magiaovien
            WHERE nd.Vaitro = 'Giáo viên'
            GROUP BY nd.Manguoidung, nd.Hoten
            ORDER BY Count DESC
            LIMIT 5
        ", [], true)->fetchAll();

        $perfLabels = array_column($teacherPerfRaw, 'Hoten');
        $perfCounts = array_map('intval', array_column($teacherPerfRaw, 'Count'));

        // 8. Lấy danh sách lớp học để phục vụ thống kê chi tiết theo yêu cầu
        $allLopHoc = $lopHocModel->getAllLopHoc();

        $data = [
            'title'        => 'Bảng điều khiển ProEx',
            'role'         => $_SESSION['admin_role'] ?? 'Quản trị viên',
            'display'      => $_SESSION['admin_display'] ?? 'Admin',
            'email'        => $_SESSION['user_email'] ?? '',
            'stats'        => $stats,
            'topics'       => $topics,
            'top_students' => $top_students,
            'listLopHoc'   => $allLopHoc,
            'activities'   => $activities,
            'charts'       => [
                'activities' => [
                    'labels' => $chartLabels,
                    'data'   => $chartData
                ],
                'distribution' => [
                    'labels' => $distLabels,
                    'data'   => $distCounts
                ],
                'teachers' => [
                    'labels' => $teacherLabels,
                    'data'   => $teacherCounts
                ],
                'teacher_performance' => [
                    'labels' => $perfLabels,
                    'data'   => $perfCounts
                ]
            ]
        ];
        $this->render('admin/trangchu/index', $data);
    //

    }
    public function logout() {
        // Hủy tất cả session liên quan đến đăng nhập
        session_unset();
        session_destroy();
        header('Location: ' . _WEB_ROOT . '/admin/login');
        exit;
    }
    public function profile() {
        $data = [
            'title' => 'Thông tin cá nhân',
            'display' => $_SESSION['admin_display'] ?? 'Admin',
            'email' => $_SESSION['user_email'] ?? ''
        ];
        $this->render('admin/trangchu/profile', $data);
    }    
}
