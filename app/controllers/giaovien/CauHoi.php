<?php
    class CauHoi extends Controller{
        private $CauHoiModel; 
        private $LuaChonModel;
        private $ChuyenDeModel;  
        private $data = [];
        public function __construct()
        {
            $this->CauHoiModel = $this->model("giaovien", "CauHoiModel");
            $this->LuaChonModel = $this->model("giaovien", "LuaChonModel");
            $this->ChuyenDeModel = $this->model("giaovien", "ChuyenDeModel");
        }
        public function index(){
            // print_r($this->CauHoiModel);
            $this->data['content'] = "cauhoi/index";
            $this->data['title'] = "Quản lý câu hỏi";
            $dsCauHoi = $this->CauHoiModel->layDSCauHoi();
            for ($i = 0; $i < count($dsCauHoi); $i++) {
                $dsCauHoi[$i]['Luachon'] = $this->LuaChonModel->layLuaChonTheoMaCauHoi($dsCauHoi[$i]['Macauhoi']);
                $dsCauHoi[$i]['Chuyende'] = $this->ChuyenDeModel->layChuyenDeTheoMa($dsCauHoi[$i]['Machuyende'])['Tenchuyende'];
            }
            $this->data['sub_content']['dsCauHoi'] = $dsCauHoi;
            $this->render("layouts/giaovien_layout", $this->data);
        }
    }