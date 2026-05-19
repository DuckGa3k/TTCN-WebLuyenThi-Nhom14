<?php
    class HoSoCaNhan extends Controller{
        private $NguoiDungModel;
        private $data = [];
        private $ma_giao_vien;
        public function __construct()
        {
            $this->NguoiDungModel = $this->model("giaovien","NguoiDungModel");
            $this->ma_giao_vien = $_SESSION['ma_giao_vien']??null;
        }
        public function index(){
            $this->data['content'] = "hosocanhan/index";
            $this->data['title'] = "Hồ sơ cá nhân";
            if(is_null($this->ma_giao_vien)){
                $this->data['sub_content']["da_dang_nhap"] = false;
                $this->render("layouts/giaovien_layout", $this->data);
            }
            $this->data['sub_content']["da_dang_nhap"] = true;
            $this->data['sub_content']['thong_tin_giao_vien'] = $this->NguoiDungModel->layGiaoVienTheoMa($this->ma_giao_vien);
            $this->data['sub_content']['ten_giao_vien'] = $this->NguoiDungModel->layTenGiaoVienTheoMa($this->ma_giao_vien);
            $this->render("layouts/giaovien_layout", $this->data);
        }
        public function logout() {
            // Hủy tất cả session liên quan đến đăng nhập
            session_unset();
            session_destroy();
            header('Location: ' . _WEB_ROOT . '/admin/login');
            exit;
        }
    }