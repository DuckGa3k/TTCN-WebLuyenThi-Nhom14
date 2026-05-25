<?php

class HoSoCaNhanController extends Controller
{
    private $HoSoCaNhanModel;

    private $data = [];

    private $ma_hoc_vien;


    public function __construct()
    {
        // Kiểm tra quyền truy cập: Nếu chưa đăng nhập thì chuyển hướng về trang đăng nhập
        if (!isset($_SESSION['user_id'])) {
            header(
                'Location: ' .
                _WEB_ROOT .
                '/dangnhap'
            );
            exit;
        }
        $this->HoSoCaNhanModel =
            $this->model("web", "HoSoCaNhanModel");

        $this->ma_hoc_vien =
            $_SESSION['user_id'];
    }

    public function index()
    {
        $this->data['content'] =
            "hosocanhan/index";

        $this->data['title'] =
            "Hồ sơ cá nhân";

        $this->data['sub_content']['thong_tin_hoc_vien'] =
            $this->HoSoCaNhanModel
            ->layHocVienTheoMa(
                $this->ma_hoc_vien
            );

        $this->data['sub_content']['ten_hoc_vien'] =
            $this->HoSoCaNhanModel
            ->layTenHocVienTheoMa(
                $this->ma_hoc_vien
            );
 extract($this->data['sub_content']);
        $this->data['custom_css'][] = "header";
        $this->data['custom_css'][] = "footer";
        $this->data['custom_css'][] = "hosocanhan";
        $this->data['custom_js'][] = "hosocanhan";
        $this->render(
            "layouts/client_layout",
            $this->data
        );
    }

    public function logout()
    {
        session_unset();

        session_destroy();

        header(
            'Location: ' .
                _WEB_ROOT .
                '/dangnhap'
        );

        exit;
    }
    public function deDaLamAJAX(){

    $manguoidung = $_SESSION['user_id'];

    $model =
    $this->model("web", "BaiThiModel");

    $data['dsDeDaLam'] =
        $model->layDanhSachDeDaLam($manguoidung);

    extract($data);

    require_once
"./app/views/web/hosocanhan/dedalam.php";
}
public function hoSoAJAX()
{
    $thong_tin_hoc_vien =
        $this->HoSoCaNhanModel
        ->layHocVienTheoMa(
            $this->ma_hoc_vien
        );

    require_once
    "./app/views/web/hosocanhan/thongtincanhan.php";
}
}