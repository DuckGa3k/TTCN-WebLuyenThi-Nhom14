<?php

class KetQuaController extends Controller
{
    private $ketQuaModel;

    private $data = [];

    public function __construct()
    {
        $this->ketQuaModel =
            $this->model("web", "KetQuaModel");
    }

    public function index($malichsulamde = 0)
    {
        // LOGIN

        if (!isset($_SESSION['user_id'])) {

            echo "
            <script>
                alert('Bạn phải đăng nhập!');
                window.location.href = '" . _WEB_ROOT . "/login';
            </script>
            ";

            exit;
        }


        // LỊCH SỬ

        $lichSu =
            $this->ketQuaModel
            ->layLichSuLamDe($malichsulamde);

        if (!$lichSu) {

            die("Không tìm thấy bài làm");
        }


        // ĐỀ THI

        $deThi =
            $this->ketQuaModel
            ->layThongTinDeThi(
                $lichSu['Madethi']
            );


        // DANH SÁCH CÂU

        $dsCauHoi =
            $this->ketQuaModel
            ->layDanhSachCauHoi(
                $lichSu['Madethi']
            );


        /*
        =====================================
        MAP CHI TIẾT TRẢ LỜI
        =====================================
        */

        $chiTietTraLoi = [];


        foreach ($dsCauHoi as &$cauHoi) {

            // lấy lựa chọn

            $cauHoi['luachon'] =
                $this->ketQuaModel
                ->layLuaChonTheoCauHoi(
                    $cauHoi['Madethicauhoi']
                );


            // lấy câu trả lời

            $cauHoi['traloi'] =
                $this->ketQuaModel
                ->layCauTraLoiHocVien(
                    $malichsulamde,
                    $cauHoi['Madethicauhoi']
                );


            /*
            =====================================
            MAP THEO ID LỰA CHỌN
            =====================================
            */

            foreach ($cauHoi['traloi'] as $tl) {

                $chiTietTraLoi[
                    $tl['Madethi_cauhoi_luachon']
                ] = $tl;
            }
        }


        // VIEW

        $this->data['title'] =
            "Đáp án chi tiết";

        $this->data['content'] =
            "ketqua/index";


        // CSS

        $this->data['custom_css'][] = "header";

        $this->data['custom_css'][] = "footer";

        $this->data['custom_css'][] = "ketqua1";


        // JS

        $this->data['custom_js'][] = "header";


        // SUB CONTENT

        $this->data['sub_content'] = [

            'deThi' => $deThi,

            'dsCauHoi' => $dsCauHoi,

            'lichSu' => $lichSu,

            'diemTB' => $diemTB,

            // QUAN TRỌNG
            'chiTietTraLoi' => $chiTietTraLoi
        ];


        // RENDER

        $this->render(
            "layouts/client_layout",
            $this->data
        );
    }
}