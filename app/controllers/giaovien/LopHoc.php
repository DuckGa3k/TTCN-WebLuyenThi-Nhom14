<?php
    class LopHoc extends Controller{
        private $LopHocModel;
        private $NguoiDungModel;
        private $ChiTietGiangDayModel;
        private $ChiTietLopHocModel;
        private $data = [];
        private $ma_giao_vien;
        public function __construct()
        {
            $this->LopHocModel = $this->model("giaovien","LopHocModel");
            $this->NguoiDungModel = $this->model("giaovien","NguoiDungModel");
            $this->ChiTietGiangDayModel = $this->model("giaovien","ChiTietGiangDayModel");
            $this->ChiTietLopHocModel = $this->model("giaovien","ChiTietLopHocModel");
            $this->ma_giao_vien = $_SESSION['ma_giao_vien'];
        }
        public function index(){
            $this->data['content'] = "lophoc/index";
            $this->data['title'] = "Lớp học";
            $dsLopHoc = $this->ChiTietGiangDayModel->layChiTietGiangDayTheoMaGiaoVien($this->ma_giao_vien);
            for($i = 0; $i < count($dsLopHoc); $i++){
                 $dsLopHoc[$i]['Sohocvien'] = $this->ChiTietLopHocModel->laySoHocVienTheoMaLop($dsLopHoc[$i]['Malop']);
            }
            $this->data['sub_content']['dsLopHoc'] = $dsLopHoc;
            $this->data['sub_content']['ten_giao_vien'] = $this->NguoiDungModel->layTenGiaoVienTheoMa($this->ma_giao_vien)['Hoten'];
            $this->render("layouts/giaovien_layout", $this->data);
        }
        public function chitietlop($ma_lop){
            $this->data['content'] = "lophoc/chitietlop";
            $this->data['title'] = "Lớp học";
            $this->data['custom_css'][0] = 'pagination';
            $this->data['custom_js'][0] = 'pagination';
            $this->data['custom_css'][1] = 'chitietlophoc';
            $this->data['sub_content']['ma_lop'] = $ma_lop;
            $so_ban_ghi_moi_trang = 4;
            $so_luong_hoc_vien = $this->ChiTietLopHocModel->laySoBanGhiTheoMaLop($ma_lop);
            $so_trang = ceil($so_luong_hoc_vien/$so_ban_ghi_moi_trang);
            $this->data['sub_content']['pagination_info']['so_ban_ghi_moi_trang'] = $so_ban_ghi_moi_trang;
            $this->data['sub_content']['pagination_info']['so_trang'] = $so_trang;
            if(isset($_GET['page']) && filter_var($_GET['page'], FILTER_VALIDATE_INT)){
                $this->data['sub_content']['pagination_info']['trang_hien_tai'] = $_GET['page'];
                $this->data['sub_content']['dsHocVien'] = $this->ChiTietLopHocModel->layDSHocVienTheoMaLop($ma_lop, $so_ban_ghi_moi_trang, $_GET['page']);
            }else{
                $this->data['sub_content']['dsHocVien'] = $this->ChiTietLopHocModel->layDSHocVienTheoMaLop($ma_lop, $so_ban_ghi_moi_trang);
            }
            $this->data['sub_content']['duoc_giang_day'] = $this->ChiTietGiangDayModel->kiemTraGiaoVienCoPhanCongGD($ma_lop, $this->ma_giao_vien);
            $this->data['sub_content']['ten_giao_vien'] = $this->NguoiDungModel->layTenGiaoVienTheoMa($this->ma_giao_vien)['Hoten'];
            $this->render("layouts/giaovien_layout", $this->data);
        }
        public function thongkelop($ma_lop){
            $this->data['content'] = "lophoc/thongke";
            $this->data['title'] = "Thống kê lớp học";
            $this->data['sub_content']['duoc_giang_day'] = $this->ChiTietGiangDayModel->kiemTraGiaoVienCoPhanCongGD($ma_lop, $this->ma_giao_vien);
            $this->data['sub_content']['ten_giao_vien'] = $this->NguoiDungModel->layTenGiaoVienTheoMa($this->ma_giao_vien)['Hoten'];
            $this->render("layouts/giaovien_layout", $this->data);
        }
    }