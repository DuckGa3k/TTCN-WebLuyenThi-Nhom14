<?php
    class CauHoi extends Controller{
        private $CauHoiModel; 
        private $LuaChonModel;
        private $MonHocModel;  
        private $ChuyenDeModel;
        private $NguoiDungModel;
        private $data = [];
        private $ma_giao_vien;
        public function __construct()
        {
            $this->CauHoiModel = $this->model("giaovien", "CauHoiModel");
            $this->LuaChonModel = $this->model("giaovien", "LuaChonModel");
            $this->MonHocModel = $this->model("giaovien", "MonHocModel");
            $this->ChuyenDeModel = $this->model("giaovien", "ChuyenDeModel");
            $this->NguoiDungModel = $this->model("giaovien","NguoiDungModel");
            $this->ma_giao_vien = $_SESSION['ma_giao_vien'];
        }
        public function index(){
            // print_r($this->CauHoiModel);
            $this->data['content'] = "cauhoi/index";
            $this->data['title'] = "Ngân hàng câu hỏi";
            //thư viện MathJax
            $this->data['special_link'][0] = '<script id="MathJax-scrsipt" async src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script>';
            //thư viện Quill.js tạo vùng nhập văn bản
            $this->data['css_cdn'][0] = "https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css";
            $this->data['js_cdn'][0] = "https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js";
            $this->data['custom_css'][0] = 'pagination';
            $this->data['custom_js'][0] = 'pagination';
            $this->data['custom_css'][1] = "cauhoi";
            $this->data['custom_js'][1] = "cauhoi";
            $search_conditions = [];
            $so_ban_ghi_moi_trang = 10;
            $so_cau_hoi = $this->CauHoiModel->laySoBanGhi($search_conditions);
            $so_trang = ceil($so_cau_hoi/$so_ban_ghi_moi_trang);
            $this->data['sub_content']['pagination_info']['so_ban_ghi_moi_trang'] = $so_ban_ghi_moi_trang;
            $this->data['sub_content']['pagination_info']['so_trang'] = $so_trang;
            if(isset($_GET['page']) && filter_var($_GET['page'], FILTER_VALIDATE_INT)){
                $this->data['sub_content']['pagination_info']['trang_hien_tai'] = $_GET['page'];
                $dsCauHoi = $this->CauHoiModel->layDSCauHoi($this->ma_giao_vien, $so_ban_ghi_moi_trang, $_GET['page'], $search_conditions);
            }else{
                $dsCauHoi = $this->CauHoiModel->layDSCauHoi($this->ma_giao_vien, $so_ban_ghi_moi_trang, 1, $search_conditions);
            }
            for ($i = 0; $i < count($dsCauHoi); $i++) {
                $dsCauHoi[$i]['Luachon'] = $this->LuaChonModel->layLuaChonTheoMaCauHoi($dsCauHoi[$i]['Macauhoi']);
            }
            $this->data['sub_content']['dsCauHoi'] = $dsCauHoi;
            $this->data['sub_content']['dsMonHoc'] = $this->MonHocModel->layDSMonHoc();
            $this->data['sub_content']['dsChuyenDe'] = $this->ChuyenDeModel->layDSChuyenDe();
            $this->data['sub_content']['dsGiaoVien'] = $this->NguoiDungModel->layDSGiaoVien();
            $this->data['sub_content']['ten_giao_vien'] = $this->NguoiDungModel->layTenGiaoVienTheoMa($this->ma_giao_vien);
            $this->render("layouts/giaovien_layout", $this->data);
        }
    }