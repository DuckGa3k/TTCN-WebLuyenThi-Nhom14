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
        
        // 1. Lấy con số thống kê tổng quan
        $countHocVien = $nguoiDungModel->query("SELECT COUNT(*) FROM nguoidung WHERE Vaitro = 'Học viên'", [], true)->fetchColumn();
        $countChuyenDe = $nguoiDungModel->query("SELECT COUNT(*) FROM chuyende", [], true)->fetchColumn();
        $countLuotHocNay = $nguoiDungModel->query("SELECT COUNT(*) FROM lichsulamde WHERE DATE(Thoigianbatdau) = CURDATE()", [], true)->fetchColumn();
        $countCauHoi = $nguoiDungModel->query("SELECT COUNT(*) FROM cauhoi", [], true)->fetchColumn();

        $stats = [
            ['label' => 'Học viên',          'value' => number_format($countHocVien, 0, ',', '.'), 'change' => 'Tổng số học viên', 'color' => 'blue',  'icon' => '👥'],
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

        $data = [
            'title'        => 'Bảng điều khiển ProEx',
            'role'         => $_SESSION['admin_role'] ?? 'Quản trị viên',
            'display'      => $_SESSION['admin_display'] ?? 'Admin',
            'email'        => $_SESSION['user_email'] ?? '',
            'stats'        => $stats,
            'topics'       => $topics,
            'top_students' => $top_students,
            'activities'   => $activities
        ];
        $this->render('admin/trangchu/index', $data);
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
