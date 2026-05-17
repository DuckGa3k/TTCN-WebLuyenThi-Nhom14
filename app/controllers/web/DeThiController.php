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
        DATA
        =========================
        */

        $dsDeThi = $this->DeThiModel->layTatCaDeThi();

        $dsMonHoc = $this->DeThiModel->layTatCaMonHoc();

        /*
        =========================
        VIEW
        =========================
        */

        $this->data['title'] = "Danh sách đề thi";

        $this->data['content'] = "dethi/index";

        /*
        =========================
        CSS
        =========================
        */

        $this->data['custom_css'][] = "header";

        $this->data['custom_css'][] = "footer";

        $this->data['custom_css'][] = "dethi";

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

        $this->data['sub_content']['dsDeThi'] = $dsDeThi;

        $this->data['sub_content']['dsMonHoc'] = $dsMonHoc;

        /*
        =========================
        RENDER
        =========================
        */

        $this->render("layouts/client_layout", $this->data);
    }
}