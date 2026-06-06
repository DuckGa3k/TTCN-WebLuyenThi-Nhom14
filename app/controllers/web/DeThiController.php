<?php

class DeThiController extends Controller
{
    private $DeThiModel;

    private $data = [];

    public function __construct()
    {
        $this->DeThiModel = $this->model("web", "DeThiModel");
    }

 public function index()
{
    /*
    =========================
    GET FILTER
    =========================
    */

    $keyword = $_GET['keyword'] ?? '';

    $monhoc = $_GET['monhoc'] ?? '';

    $sapxep = $_GET['sapxep'] ?? 'moinhat';

    /*
    =========================
    DATA
    =========================
    */

    $dsDeThi =
        $this->DeThiModel
            ->layDeThiTheoBoLoc(
                $keyword,
                $monhoc,
                $sapxep
            );

    $dsMonHoc =
        $this->DeThiModel
            ->layTatCaMonHoc();

    /*
    =========================
    VIEW
    =========================
    */

    $this->data['title'] =
        "Danh sách đề thi";

    $this->data['content'] =
        "dethi/index";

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
        "dethi";

    /*
    =========================
    JS
    =========================
    */

    $this->data['custom_js'][] =
        "header";

    /*
    =========================
    SUB CONTENT
    =========================
    */

    $this->data['sub_content']
    ['dsDeThi'] = $dsDeThi;

    $this->data['sub_content']
    ['dsMonHoc'] = $dsMonHoc;

    $this->data['sub_content']
    ['keyword'] = $keyword;

    $this->data['sub_content']
    ['monhoc'] = $monhoc;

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