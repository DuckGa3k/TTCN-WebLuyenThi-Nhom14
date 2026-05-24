<?php
    class Dashboard extends Controller{
        private $DashboardModel;
        private $LopHocModel;
        private $NguoiDungModel;
        private $ChiTietGiangDayModel;
        private $ChiTietLopHocModel;
        private $data = [];
        private $ma_giao_vien;
        public function __construct()
        {
            $this->DashboardModel = $this->model("giaovien","DashboardModel");
            $this->LopHocModel = $this->model("giaovien","LopHocModel");
            $this->NguoiDungModel = $this->model("giaovien","NguoiDungModel");
            $this->ChiTietGiangDayModel = $this->model("giaovien","ChiTietGiangDayModel");
            $this->ChiTietLopHocModel = $this->model("giaovien","ChiTietLopHocModel");
            $this->ma_giao_vien = $_SESSION['ma_giao_vien']??null;
        }
        public function index(){
            $this->data['content'] = "trangchu/index";
            $this->data['title'] = "Trang chủ";
            if(is_null($this->ma_giao_vien)){
                $this->data['sub_content']["da_dang_nhap"] = false;
                $this->render("layouts/giaovien_layout", $this->data);
            }

            $this->data['custom_css'][0] = "dashboard";
            $this->data['custom_js'][0] = "dashboard";
            $this->data['sub_content']["da_dang_nhap"] = true;
            $this->data['sub_content']['ma_giao_vien'] = $this->ma_giao_vien;
            $this->data['sub_content']['tong_so_hoc_vien_giang_day'] = $this->DashboardModel->layTongSoHocVienDangGiangDay($this->ma_giao_vien);
            $this->data['sub_content']['so_hoc_vien_tang_trong_tuan'] = $this->DashboardModel->layTongSoHocVienMoiTuanNay($this->ma_giao_vien);
            $this->data['sub_content']['so_lop_giang_day'] = $this->DashboardModel->laySoLopGiaoVienGiangDay($this->ma_giao_vien);
            $this->data['sub_content']['so_cau_hoi_dang_bien_soan'] = $this->DashboardModel->laySoCauHoiBanNhapTheoGiaoVien($this->ma_giao_vien);
            $this->data['sub_content']['so_de_thi_da_tao'] = $this->DashboardModel->laySoDeThiTheoGiaoVien($this->ma_giao_vien);

            $this->data['sub_content']['dsDeGanDay'] = $this->DashboardModel->layDeThiGanDayTheoGiaoVien($this->ma_giao_vien);
            $this->data['sub_content']['ket_qua_lam_de_gan_day'] = $this->DashboardModel->layKetQuaLamDeGanDay($this->ma_giao_vien);
            $this->data['sub_content']['ten_giao_vien'] = $this->NguoiDungModel->layTenGiaoVienTheoMa($this->ma_giao_vien);
            $this->render("layouts/giaovien_layout", $this->data);
        }
    }