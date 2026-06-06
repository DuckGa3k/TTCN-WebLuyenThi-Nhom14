<?php
date_default_timezone_set('Asia/Ho_Chi_Minh');
class LamDeThiController extends Controller
{
    private $DeThiModel;
    private $lamDeThiModel;

    private $data = [];

    public function __construct()
    {
        $this->lamDeThiModel = $this->model("web", "LamDeThiModel");
        $this->DeThiModel = $this->model("web", "LamDeThiModel");
    }

    public function index($madethi = 0)
    {
        if (!isset($_SESSION['user_id'])) {

            echo "
    <script>
        alert('Bạn phải đăng nhập để làm bài thi!');
        window.location.href = '" . _WEB_ROOT . "/login';
    </script>
    ";

            exit;
        }
        /*
        =========================
        DATA
        =========================
        */

        // thông tin đề thi
        $deThi = $this->DeThiModel
            ->layThongTinDeThi($madethi);

        if (!isset($_SESSION['thoigian_batdau_' . $madethi])) {

            $_SESSION['thoigian_batdau_' . $madethi] = time();
        }

        // danh sách câu hỏi
        $dsCauHoi = $this->DeThiModel
            ->layDanhSachCauHoi($madethi);

        // lấy đáp án từng câu
        foreach ($dsCauHoi as &$cauHoi) {
            $cauHoi['luachon'] =
                $this->DeThiModel
                ->layLuaChonTheoCauHoi(
                    $cauHoi['Madethicauhoi']
                );
        }


        /*
        =========================
        VIEW
        =========================
        */

        $this->data['title'] = $deThi['Tendethi'];

        $this->data['content'] = "lamdethi/index";

        /*
        =========================
        CSS
        =========================
        */

        $this->data['custom_css'][] = "header";

        $this->data['custom_css'][] = "footer";

        $this->data['custom_css'][] = "lamdethi";

        /*
        =========================
        JS
        =========================
        */

        $this->data['custom_js'][] = "header";

        $this->data['custom_js'][] = "lamdethi";

        /*
        =========================
        SUB CONTENT
        =========================
        */

        $this->data['sub_content']['deThi'] = $deThi;

        $this->data['sub_content']['dsCauHoi'] = $dsCauHoi;
        $thoiGianLam = $deThi['Thoigianlam'] * 60;

        $thoiGianDaLam =
            time()
            -
            $_SESSION['thoigian_batdau_' . $madethi];

        $thoiGianConLai =
            $thoiGianLam - $thoiGianDaLam;

        if ($thoiGianConLai < 0) {

            $thoiGianConLai = 0;
        }

        $this->data['sub_content']['thoiGianConLai'] =
            $thoiGianConLai;

        /*
        =========================
        RENDER
        =========================
        */

        $this->render(
            "layouts/client_layout",
            $this->data
        );
    }
    public function chuanBi($madethi = 0)
    {
        // CHECK LOGIN
        if (!isset($_SESSION['user_id'])) {

            echo "
    <script>
        alert('Bạn phải đăng nhập để làm bài thi!');
        window.location.href = '" . _WEB_ROOT . "/login';
    </script>
    ";

            exit;
        }

        // =========================
        // LẤY THÔNG TIN ĐỀ
        // =========================
        $deThi =
            $this->DeThiModel
            ->layThongTinDeThi($madethi);

        // =========================
        // LẤY DANH SÁCH CÂU HỎI
        // =========================

        $dsCauHoi =
            $this->DeThiModel
            ->layDanhSachCauHoi($madethi);

        $soCau = count($dsCauHoi);

        // =========================
        // VIEW
        // =========================

        $this->data['title'] = 'Chuẩn bị làm bài';

        $this->data['content'] = 'lamdethi/chuanbi';

        // =========================
        // CSS
        // =========================

        $this->data['custom_css'][] = 'header';

        $this->data['custom_css'][] = 'footer';

        $this->data['custom_css'][] = 'lamdethi';

        $this->data['custom_css'][] = 'chuanbi';

        // =========================
        // JS
        // =========================

        $this->data['custom_js'][] = 'header';

        // =========================
        // SUB CONTENT
        // =========================

        $this->data['sub_content'] = [

            'deThi' => $deThi,

            'soCau' => $soCau
        ];

        // =========================
        // RENDER
        // =========================

        $this->render(
            'layouts/client_layout',
            $this->data
        );
    }
    public function nopBai()
    {
        if (!isset($_SESSION['user_id'])) {

            echo "
    <script>
        alert('Bạn phải đăng nhập để làm bài thi!');
        window.location.href = '" . _WEB_ROOT . "/login';
    </script>
    ";

            exit;
        }
        // =========================
        // LẤY DỮ LIỆU FORM
        // =========================

        $tracNghiem = $_POST['tracnghiem'] ?? [];

        $nhanDinh = $_POST['nhandinh'] ?? [];

        $dienDapAn = $_POST['diendapan'] ?? [];

        $madethi = $_POST['madethi'] ?? 0;

        $dsCauHoi =
            $this->lamDeThiModel
            ->layDanhSachCauHoi($madethi);

        $tongSoCau = count($dsCauHoi);

        $thoiGianBatDau =
            $_SESSION['thoigian_batdau_' . $madethi]
            ?? time();


        // =========================
        // TẠO LỊCH SỬ LÀM ĐỀ
        // =========================

        $dataLichSu = [

            'Thoigianbatdau' => date(
                'Y-m-d H:i:s',
                $thoiGianBatDau
            ),

            'Thoigiannop' => date('Y-m-d H:i:s'),

            'Tongdiem' => 0,



            'Mahocvien' => $_SESSION['user_id'],

            'Madethi' => $madethi
        ];


        $malichsulamde =
            $this->lamDeThiModel
            ->themLichSuLamDe($dataLichSu);


        // =========================
        // BIẾN CHẤM ĐIỂM
        // =========================

        $tongDiemRaw = 0;

        $soCauDung = 0;




        // =====================================================
        // TRẮC NGHIỆM
        // =====================================================

        foreach ($tracNghiem as $madethicauhoi => $madapan) {



            $luaChon =
                $this->lamDeThiModel
                ->layLuaChonTheoId($madapan);

            $coTraLoiDung = 0;

            // đúng
            if ($luaChon['Ladapandung'] == 1) {

                $tongDiemRaw++;

                $soCauDung++;

                $coTraLoiDung = 1;
            }

            // lưu câu trả lời
            $this->lamDeThiModel->themCauTraLoiHocVien([



                'Malichsulamde' => $malichsulamde,

                'Madethi_cauhoi' => $madethicauhoi,

                'Madethi_cauhoi_luachon' => $madapan,

                'Traloinhandinh' => null,

                'Traloidiendapan' => null,

                'Cotraloidung' => $coTraLoiDung
            ]);
        }


        // =====================================================
        // NHẬN ĐỊNH
        // =====================================================

        // gom theo câu hỏi
        $nhomNhanDinh = [];

        foreach ($nhanDinh as $madapan => $traloi) {

            $luaChon =
                $this->lamDeThiModel
                ->layLuaChonTheoId($madapan);

            $madethicauhoi =
                $luaChon['Madethi_cauhoi'];

            $nhomNhanDinh[$madethicauhoi][] = [

                'madapan' => $madapan,

                'traloi' => $traloi,

                'luaChon' => $luaChon
            ];
        }


        // chấm từng câu nhận định
        foreach ($nhomNhanDinh as $madethicauhoi => $cacY) {

            $soYDung = 0;

            foreach ($cacY as $item) {

                $luaChon = $item['luaChon'];

                $traloi = $item['traloi'];

                $dung = false;

                // đáp án đúng là đúng
                if (
                    $luaChon['Ladapandung'] == 1
                    &&
                    $traloi == 1
                ) {
                    $dung = true;
                }

                // đáp án đúng là sai
                if (
                    $luaChon['Ladapandung'] == 0
                    &&
                    $traloi == 0
                ) {
                    $dung = true;
                }

                if ($dung) {
                    $soYDung++;
                }

                // lưu câu trả lời
                $this->lamDeThiModel->themCauTraLoiHocVien([

                    'Malichsulamde' => $malichsulamde,

                    'Madethi_cauhoi' => $madethicauhoi,

                    'Madethi_cauhoi_luachon' =>
                    $item['madapan'],

                    'Traloinhandinh' => $traloi,

                    'Traloidiendapan' => null,

                    'Cotraloidung' => $dung ? 1 : 0
                ]);
            }

            $tongSoY = count($cacY);

            $diemMoiY = 1 / $tongSoY;

            $tongDiemCau = $soYDung * $diemMoiY;

            $tongDiemRaw += $tongDiemCau;

            // đúng toàn bộ câu
            if ($soYDung == $tongSoY) {

                $soCauDung++;
            }
        }


        // =====================================================
        // ĐIỀN ĐÁP ÁN
        // =====================================================

        foreach ($dienDapAn as $madethicauhoi => $traloi) {
            // bỏ qua nếu chưa nhập
            if (trim($traloi) == '') {
                continue;
            }


            $dapAnDung =
                $this->lamDeThiModel
                ->layDapAnDien($madethicauhoi);

            // chuẩn hóa đáp án
            $traloiUser =
                strtolower(trim((string)$traloi));

            $traloiDung =
                strtolower(
                    trim((string)$dapAnDung['Noidung'])
                );

            $coTraLoiDung = 0;

            // đúng
            if ($traloiUser == $traloiDung) {

                $tongDiemRaw++;

                $soCauDung++;

                $coTraLoiDung = 1;
            }

            // lưu câu trả lời
            $this->lamDeThiModel->themCauTraLoiHocVien([



                'Malichsulamde' => $malichsulamde,

                'Madethi_cauhoi' => $madethicauhoi,

                'Madethi_cauhoi_luachon' =>
                $dapAnDung['Madethi_cauhoi_luachon'],

                'Traloinhandinh' => null,

                'Traloidiendapan' => $traloi,

                'Cotraloidung' => $coTraLoiDung
            ]);
        }


        // =====================================================
        // TÍNH ĐIỂM THANG 10
        // =====================================================

        if ($tongSoCau > 0) {

            $tongdiem = round(
                ($tongDiemRaw / $tongSoCau) * 10,
                2
            );
        } else {

            $tongdiem = 0;
        }


        // =====================================================
        // UPDATE ĐIỂM
        // =====================================================

        $this->lamDeThiModel
            ->capNhatDiem(
                $malichsulamde,
                $tongdiem
            );


        // =====================================================
        // VIEW
        // =====================================================

        $this->data['title'] = 'Kết quả bài thi';

        $this->data['content'] = 'ketqua/detail';


        // =====================================================
        // CSS
        // =====================================================

        $this->data['custom_css'][] = 'header';

        $this->data['custom_css'][] = 'footer';

        $this->data['custom_css'][] = 'ketqua';


        // =====================================================
        // JS
        // =====================================================

        $this->data['custom_js'][] = 'header';


        // =====================================================
        // SUB CONTENT
        // =====================================================


        $diemTB = $this -> lamDeThiModel-> layTrungBinhKetQuaLamDeCaoNhatCuaHocVien($madethi);
        $this->data['sub_content'] = [

            'tongDiem' => $tongdiem,

            'tongDiemRaw' => $tongDiemRaw,

            'soCauDung' => $soCauDung,

            'tongSoCau' => $tongSoCau,

            'diemTB' => $diemTB
        ];


        unset($_SESSION['thoigian_batdau_' . $madethi]);


        // =====================================================
        // RENDER
        // =====================================================

        $this->render(
            'layouts/client_layout',
            $this->data
        );
    }
}
