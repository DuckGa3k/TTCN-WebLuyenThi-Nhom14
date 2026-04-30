<?php
    class CauHoi extends Controller{
        private $CauHoiModel; 
        private $LuaChonModel;
        private $ChuyenDeModel;  
        private $NguoiDungModel;
        private $data = [];
        public function __construct()
        {
            $this->CauHoiModel = $this->model("giaovien", "CauHoiModel");
            $this->LuaChonModel = $this->model("giaovien", "LuaChonModel");
            $this->ChuyenDeModel = $this->model("giaovien", "ChuyenDeModel");
            $this->NguoiDungModel = $this->model("giaovien","NguoiDungModel");
        }
        public function index(){
            // print_r($this->CauHoiModel);
            $this->data['content'] = "cauhoi/index";
            $this->data['title'] = "Quản lý câu hỏi";
            //thư viện MathJax
            $this->data['special_link'][0] = '<script id="MathJax-scrsipt" async src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script>';
            //thư viện Quill.js tạo vùng nhập văn bản
            $this->data['css_cdn'][0] = "https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css";
            $this->data['js_cdn'][0] = "https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js";
            $this->data['custom_js'][0] = "cauhoi";
            $dsCauHoi = $this->CauHoiModel->layDSCauHoi();
            for ($i = 0; $i < count($dsCauHoi); $i++) {
                $dsCauHoi[$i]['Luachon'] = $this->LuaChonModel->layLuaChonTheoMaCauHoi($dsCauHoi[$i]['Macauhoi']);
                $dsCauHoi[$i]['Chuyende'] = $this->ChuyenDeModel->layChuyenDeTheoMa($dsCauHoi[$i]['Machuyende'])['Tenchuyende'];
            }
            $this->data['sub_content']['dsCauHoi'] = $dsCauHoi;
            $this->data['sub_content']['ten_giao_vien'] = $this->NguoiDungModel->layTenGiaoVienTheoMa("11")['Hoten'];
            $this->render("layouts/giaovien_layout", $this->data);
        }
    }