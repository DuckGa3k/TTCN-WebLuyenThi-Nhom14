<?php

class TrangChuController extends Controller
{
    private $TrangChuModel;

    private $data = [];

    public function __construct()
    {
        $this->TrangChuModel = $this->model("web", "TrangChuModel");
    }

    public function index()
    {
        /*
        =========================
        DATA
        =========================
        */

        $dsMonHoc = $this->TrangChuModel->layTatCaMonHoc();

        $dsDeThiMoi = $this->TrangChuModel->layDeThiMoi();

        //$tongHocSinh = $this->TrangChuModel->tongHocSinh();

        //$tongDeThi = $this->TrangChuModel->tongDeThi();

        //$tongLuotThi = $this->TrangChuModel->tongLuotThi();

        /*
        =========================
        VIEW
        =========================
        */

        $this->data['title'] = "Trang chủ";

        $this->data['content'] = "trangchu/index";

        /*
        =========================
        CSS
        =========================
        */

        $this->data['custom_css'][] = "header";

        $this->data['custom_css'][] = "footer";

        $this->data['custom_css'][] = "trangchu";

        /*
        =========================
        JS
        =========================
        */

        $this->data['custom_js'][] = "header";

        /*
        =========================
        SUB CONTENT
        =========================
        */

        $this->data['sub_content'] = [];

        $this->data['sub_content']['dsMonHoc'] = $dsMonHoc;

        $this->data['sub_content']['dsDeThiMoi'] = $dsDeThiMoi;

        //$this->data['sub_content']['tongHocSinh'] = $tongHocSinh;

        //$this->data['sub_content']['tongDeThi'] = $tongDeThi;

        //$this->data['sub_content']['tongLuotThi'] = $tongLuotThi;

        /*
        =========================
        RENDER
        =========================
        */

        $this->render("layouts/client_layout", $this->data);
    }
}