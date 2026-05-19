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
            $this->ma_giao_vien = $_SESSION['ma_giao_vien']??null;
        }
        public function index(){
            $this->data['content'] = "lophoc/index";
            $this->data['title'] = "Lớp học";
            if(is_null($this->ma_giao_vien)){
                $this->data['sub_content']["da_dang_nhap"] = false;
                $this->render("layouts/giaovien_layout", $this->data);
            }
            $this->data['sub_content']["da_dang_nhap"] = true;
            $dsLopHoc = $this->ChiTietGiangDayModel->layChiTietGiangDayTheoMaGiaoVien($this->ma_giao_vien);
            for($i = 0; $i < count($dsLopHoc); $i++){
                 $dsLopHoc[$i]['Sohocvien'] = $this->ChiTietLopHocModel->laySoHocVienTheoMaLop($dsLopHoc[$i]['Malop']);
            }
            $this->data['sub_content']['dsLopHoc'] = $dsLopHoc;
            $this->data['sub_content']['ten_giao_vien'] = $this->NguoiDungModel->layTenGiaoVienTheoMa($this->ma_giao_vien);
            $this->render("layouts/giaovien_layout", $this->data);
        }
        public function chitietlop($ma_lop){
            $this->data['content'] = "lophoc/chitietlop";
            $this->data['title'] = "Lớp học";
            if(is_null($this->ma_giao_vien)){
                $this->data['sub_content']["da_dang_nhap"] = false;
                $this->render("layouts/giaovien_layout", $this->data);
            }
            $this->data['sub_content']["da_dang_nhap"] = true;
            $this->data['custom_css'][0] = 'pagination';
            $this->data['custom_js'][0] = 'pagination';
            $this->data['custom_css'][1] = 'chitietlophoc';
            $search_conditions = [];
            //Nếu có tìm kiếm thì truyền giá trị dưới dạng ["Tên cột","Toán tử","Giá trị"] vào mảng search_condition
            if(isset($_GET['ten-hoc-vien'])){
                array_push($search_conditions,["hv.Hoten", "LIKE", htmlspecialchars(trim($_GET['ten-hoc-vien']))]);
            }
            $so_ban_ghi_moi_trang = 5;
            $so_luong_hoc_vien = $this->ChiTietLopHocModel->laySoBanGhiTheoMaLop($ma_lop, $search_conditions);
            $so_trang = ceil($so_luong_hoc_vien/$so_ban_ghi_moi_trang);
            $this->data['sub_content']['pagination_info']['so_ban_ghi_moi_trang'] = $so_ban_ghi_moi_trang;
            $this->data['sub_content']['pagination_info']['so_trang'] = $so_trang;
            //Thêm tham số số trang hiện tại
            if(isset($_GET['page']) && filter_var($_GET['page'], FILTER_VALIDATE_INT)){
                $this->data['sub_content']['pagination_info']['trang_hien_tai'] = $_GET['page'];
                $this->data['sub_content']['dsHocVien'] = $this->ChiTietLopHocModel->layDSHocVienTheoMaLop($ma_lop, $so_ban_ghi_moi_trang, $_GET['page'], $search_conditions);
            }else{
                $this->data['sub_content']['dsHocVien'] = $this->ChiTietLopHocModel->layDSHocVienTheoMaLop($ma_lop, $so_ban_ghi_moi_trang, 1, $search_conditions);
            }
            $this->data['sub_content']['duoc_giang_day'] = $this->ChiTietGiangDayModel->kiemTraGiaoVienCoPhanCongGD($ma_lop, $this->ma_giao_vien);
            $this->data['sub_content']['ma_lop'] = $ma_lop;
            $this->data['sub_content']['ten_giao_vien'] = $this->NguoiDungModel->layTenGiaoVienTheoMa($this->ma_giao_vien);
            $this->render("layouts/giaovien_layout", $this->data);
        }
        public function thongkelop($ma_lop){
            $this->data['content'] = "lophoc/thongke";
            $this->data['title'] = "Thống kê lớp học";
            $this->data['sub_content']['duoc_giang_day'] = $this->ChiTietGiangDayModel->kiemTraGiaoVienCoPhanCongGD($ma_lop, $this->ma_giao_vien);
            $this->data['sub_content']['ten_giao_vien'] = $this->NguoiDungModel->layTenGiaoVienTheoMa($this->ma_giao_vien);
            $this->render("layouts/giaovien_layout", $this->data);
        }
    }