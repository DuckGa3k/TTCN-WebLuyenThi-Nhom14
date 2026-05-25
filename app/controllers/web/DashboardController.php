<?php

class DashboardController extends Controller
{
    private $DashboardModel;

    private $data = [];

    public function __construct()
    {
        $this->DashboardModel =
            $this->model("web", "DashboardModel");
    }

    public function index()
    {
        /*
        =========================
        SESSION
        =========================
        */

        $mahocvien =
            $_SESSION['user_id'];

        /*
        =========================
        DATA
        =========================
        */

        $tongDeDaLam =
            $this->DashboardModel
                ->layTongDeDaLam($mahocvien);

        $diemTrungBinh =
            $this->DashboardModel
                ->layDiemTrungBinh($mahocvien);

        $diemCaoNhat =
            $this->DashboardModel
                ->layDiemCaoNhat($mahocvien);

        $thongKeTheoMonHoc =
            $this->DashboardModel
                ->layThongKeTheoMonHoc($mahocvien);

        $lanThiGanNhat =
            $this->DashboardModel
                ->lay7LanThiGanNhat($mahocvien);

        /*
        =========================
        VIEW
        =========================
        */

        $this->data['title'] =
            "Dashboard";

        $this->data['content'] =
            "dashboard/index";

        /*
        =========================
        CSS
        =========================
        */

        $this->data['custom_css'][] =
            "header";

        $this->data['custom_css'][] =
            "footer";

        $this->data['custom_css'][] =
            "dashboard";
          
         $this->data['custom_js'][] =
            "dashboard";

        /*
        =========================
        SUB CONTENT
        =========================
        */

        $this->data['sub_content']
        ['tongDeDaLam'] = $tongDeDaLam;

        $this->data['sub_content']
        ['diemTrungBinh'] = $diemTrungBinh;

        $this->data['sub_content']
        ['diemCaoNhat'] = $diemCaoNhat;

        $this->data['sub_content']
        ['thongKeTheoMonHoc'] = $thongKeTheoMonHoc;

        $this->data['sub_content']
        ['lanThiGanNhat'] = $lanThiGanNhat;

        $tongDung =
    $this->DashboardModel
        ->demTongCauDung($mahocvien);

$tongSai =
    $this->DashboardModel
        ->demTongCauSai($mahocvien);

$this->data['sub_content']
['tongCauDung']
    = $tongDung['TongDung'];

$this->data['sub_content']
['tongCauSai']
    = $tongSai['TongSai'];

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
}