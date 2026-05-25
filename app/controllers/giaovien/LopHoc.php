<?php
    class LopHoc extends Controller{
        private $LopHocModel;
        private $ThongKeLopModel;
        private $ThongKeHocVienModel;
        private $NguoiDungModel;
        private $ChiTietGiangDayModel;
        private $ChiTietLopHocModel;
        private $data = [];
        private $ma_giao_vien;
        public function __construct()
        {
            $this->LopHocModel = $this->model("giaovien","LopHocModel");
            $this->ThongKeLopModel = $this->model("giaovien","ThongKeLopModel");
            $this->ThongKeHocVienModel = $this->model("giaovien","ThongKeHocVienModel");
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
            if(is_null($this->ma_giao_vien)){
                $this->data['sub_content']["da_dang_nhap"] = false;
                $this->render("layouts/giaovien_layout", $this->data);
            }
            $this->data['special_link'][0] = '<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>'; //thư viện chart.js
            $this->data['custom_js'][0] = "thongkelop";
            $this->data['sub_content']["da_dang_nhap"] = true;
            $this->data['sub_content']['duoc_giang_day'] = $this->ChiTietGiangDayModel->kiemTraGiaoVienCoPhanCongGD($ma_lop, $this->ma_giao_vien);
            $this->data['sub_content']['ma_lop'] = $ma_lop;
            $this->data['sub_content']['ten_lop'] = $this->ThongKeLopModel->layTenLop($ma_lop);
            $so_hoc_vien = $this->ThongKeLopModel->layTongSoHocVienTheoLop($ma_lop);
            $this->data['sub_content']['tong_so_hoc_vien'] = $so_hoc_vien;
            $this->data['sub_content']['so_hoc_vien_tang_trong_tuan'] = $this->ThongKeLopModel->laySoHocVienMoiTuanNayTheoLop($ma_lop);
            $this->data['sub_content']['diem_trung_binh_lop'] = $this->ThongKeLopModel->layDiemTrungBinhLop($ma_lop);
            $this->data['sub_content']['tong_so_lan_lam_de'] = $this->ThongKeLopModel->layTongSoLanHocVienLamDe($ma_lop);
            $this->data['sub_content']['ty_le_hoan_thanh_kiem_tra'] = 0;
            $ds_tien_do_lam = [];
            
            if($so_hoc_vien > 0){
                $ds_de_giao_cho_lop = $this->ThongKeLopModel->layDeThiDuocGiaoTheoLop($ma_lop);
                if(!empty($ds_de_giao_cho_lop)){
                    $so_de_thi = count($ds_de_giao_cho_lop);
                    $tong_ty_le_hoan_thanh = 0;
                    foreach($ds_de_giao_cho_lop as $index=>$de_thi){
                        $tong_ty_le_hoan_thanh += $this->ThongKeLopModel->tinhTyLeHoanThanhDeThi($ma_lop, $de_thi['Madethi']);
                        
                        $ds_tien_do_lam[$index]['Tendethi'] = $de_thi['Tendethi'];
                        $ds_tien_do_lam[$index]['Diemtrungbinh'] = round($this->ThongKeLopModel->layTrungBinhKetQuaLamDeDauTienCuaHocVien($de_thi['Madethi']), 2);
                        $ds_tien_do_lam[$index]['Sohocvienhoanthanh'] = $this->ThongKeLopModel->laySoHocVienDaLamDe($ma_lop, $de_thi['Madethi']);
                        $ds_tien_do_lam[$index]['Tylehoanthanh'] = round($this->ThongKeLopModel->tinhTyLeHoanThanhDeThi($ma_lop, $de_thi['Madethi']), 2);
                    }
                    $this->data['sub_content']['ty_le_hoan_thanh_kiem_tra'] = $tong_ty_le_hoan_thanh/$so_de_thi;

                }
            }
            $this->data['sub_content']['ds_tien_do_lam'] = $ds_tien_do_lam;
            $this->data['sub_content']['ten_giao_vien'] = $this->NguoiDungModel->layTenGiaoVienTheoMa($this->ma_giao_vien);
            $this->render("layouts/giaovien_layout", $this->data);
        }
        public function layDiemTrungBinhQuaCacLanLamDe($ma_lop){
            if(is_null($this->ma_giao_vien)){
                exit;
            }
            $response['status'] = false;
            $labelsDeThi = []; // Mảng chứa tên các đề
            $dataDiemTB = [];  // Mảng chứa điểm trung bình tương ứng
            $so_hoc_vien = $this->ThongKeLopModel->layTongSoHocVienTheoLop($ma_lop);
            if($so_hoc_vien > 0){
                $ds_de_giao_cho_lop = $this->ThongKeLopModel->layDeThiDuocGiaoTheoLop($ma_lop);
                if(!empty($ds_de_giao_cho_lop)){
                    foreach($ds_de_giao_cho_lop as $de_thi){
                        $ma_de = $de_thi['Madethi'];
                        $ten_de = $de_thi['Tendethi'];
                        $result = $this->ThongKeLopModel->layTrungBinhKetQuaLamDeDauTienCuaHocVien($ma_de); //nếu chưa ai làm đề thì kết quả là null
                        $diem_trung_binh = $result ? round($result, 2) : 0;
                        $labelsDeThi[] = $ten_de; // Ví dụ: "Đề số 1", "Đề số 2"
                        $dataDiemTB[] = $diem_trung_binh;  // Ví dụ: 6.5, 7.2
                    }
                    $response['status'] = true;
                    $response['labels_de_thi'] = $labelsDeThi;
                    $response['labels_diem_tb'] = $dataDiemTB;
                }else{
                    $response['message'] = "Chưa có đề thi được giao cho lớp";
                }   
            }else{
                $response['message'] = "Chưa có học viên trong lớp nên chưa có kết quả làm bài nào";
            }
            echo json_encode($response);
        }
        public function layDiemTrungBinhCacLanLamDeCuaHocVien($ma_lop){
            if(is_null($this->ma_giao_vien)){
                exit;
            }
            $response['status'] = false;
            $labelsHocVien = []; // Mảng chứa tên các học viên
            $dataDiemTB = [];  // Mảng chứa điểm trung bình tương ứng
            $ds_hoc_vien = $this->ThongKeLopModel->layHocVienTrongLop($ma_lop);
            if(count($ds_hoc_vien) > 0){
                foreach($ds_hoc_vien as $hoc_vien){
                    $ten_hoc_vien = $hoc_vien['Hoten'];
                    $result  = $this->ThongKeLopModel->layTrungBinhKetQuaLanLamDauTienCacDeCuaHocVien($ma_lop, $hoc_vien['Mahocvien']);
                    $diem_trung_binh = $result ? round($result, 2) : 0;
                    $labelsHocVien[] = $ten_hoc_vien;
                    $dataDiemTB[] = $diem_trung_binh;
                }
                if (!empty($dataDiemTB)) {
                    array_multisort($dataDiemTB, SORT_DESC, SORT_NUMERIC, $labelsHocVien);
                }
                $response['status'] = true;
                $response['labels_hoc_vien'] = $labelsHocVien;
                $response['labels_diem_tb'] = $dataDiemTB;
            }else{
                $response['message'] = "Chưa có học viên trong lớp nên chưa có kết quả làm bài nào";
            }
            echo json_encode($response);
        }
        public function layTyLeDungChuyenDe($ma_lop){
            if(is_null($this->ma_giao_vien)){
                exit;
            }
            $response['status'] = false;
            $labelsChuyenDe = []; // Mảng chứa tên các chuyên đề
            $dataTyLeDung = [];  // Mảng chứa tỷ lệ đúng tương ứng
            $ds_hoc_vien = $this->ThongKeLopModel->layHocVienTrongLop($ma_lop);
            if(count($ds_hoc_vien) > 0){
                $result = $this->ThongKeLopModel->layTyLeDungChuyenDe($ma_lop);
                foreach($result as $ket_qua){
                    $labelsChuyenDe[] = $ket_qua['Tenchuyende'];
                    $dataTyLeDung[] = round($ket_qua['Tyledung'],2);
                }
                $response['status'] = true;
                $response['labels_chuyen_de'] = $labelsChuyenDe;
                $response['labels_ty_le_dung'] = $dataTyLeDung;
            }else{
                $response['message'] = "Chưa có học viên trong lớp nên chưa có kết quả làm bài nào";
            }
            echo json_encode($response);
        }
        
        public function thongkehocvien($ma_lop, $ma_hoc_vien){
            $this->data['content'] = "lophoc/thongkehocvien";
            $this->data['title'] = "Thống kê học viên";
            if(is_null($this->ma_giao_vien)){
                $this->data['sub_content']["da_dang_nhap"] = false;
                $this->render("layouts/giaovien_layout", $this->data);
            }
            $this->data['special_link'][0] = '<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>'; //thư viện chart.js
            $this->data['custom_js'][0] = "thongkehocvien";
            $this->data['sub_content']["da_dang_nhap"] = true;
            $this->data['sub_content']['duoc_giang_day'] = $this->ChiTietGiangDayModel->kiemTraGiaoVienCoPhanCongGD($ma_lop, $this->ma_giao_vien);
            $this->data['sub_content']['hoc_vien_co_thuoc_lop'] = $this->ChiTietLopHocModel->kiemTraHocVienCoTrongLop($ma_lop, $ma_hoc_vien);
            $this->data['sub_content']['ma_lop'] = $ma_lop;
            $this->data['sub_content']['ma_hoc_vien'] = $ma_hoc_vien;

            $this->data['sub_content']['tong_so_lan_lam_de'] = $this->ThongKeHocVienModel->layTongSoLanLamDeTheoMaHocVien($ma_lop, $ma_hoc_vien);
            $this->data['sub_content']['diem_trung_binh_hoc_vien'] = $this->ThongKeHocVienModel->layDiemTrungBinhTheoHocVien($ma_lop, $ma_hoc_vien);
            $this->data['sub_content']['thoi_gian_luyen_de'] = $this->ThongKeHocVienModel->layThoiGianLuyenDeTrungBinhTheoHocVien($ma_lop, $ma_hoc_vien);
            $this->data['sub_content']['ty_le_hoan_thanh_kiem_tra'] = $this->ThongKeHocVienModel->layTyLeHoanThanhKiemTra($ma_lop, $ma_hoc_vien);
            
            $ds_de_giao_cho_lop = $this->ThongKeLopModel->layDeThiDuocGiaoTheoLop($ma_lop);
            $thong_tin_luyen_de = [];
            if(!empty($ds_de_giao_cho_lop)){
                $de_mac_dinh = $ds_de_giao_cho_lop[0]['Madethi'];
                $this->data['sub_content']['de_mac_dinh'] = $de_mac_dinh; //xác định dữ liệu đề nào hiển thị đầu tiên khi mở trang

                foreach($ds_de_giao_cho_lop as $index=>$de_thi){
                    $thong_tin_luyen_de[] = $this->ThongKeHocVienModel->layThongTinLuyenDeHocVien($ma_hoc_vien, $de_thi['Madethi']);
                    $thong_tin_luyen_de[$index]['Tendethi'] = $de_thi['Tendethi'];
                    if($thong_tin_luyen_de[$index]['Solanlam'] > 0){
                        $thong_tin_luyen_de[$index]['Diemlandau'] = $this->ThongKeHocVienModel->layDiemLamDeLanDauHocVien($ma_hoc_vien, $de_thi['Madethi']);
                    }
                }
            }
            $this->data['sub_content']['thong_tin_luyen_de'] = $thong_tin_luyen_de;
            $this->data['sub_content']['lich_su_luyen_de'] = $this->ThongKeHocVienModel->layLichSuLuyenDe($ma_lop, $ma_hoc_vien);
            $this->data['sub_content']['ds_de_duoc_giao'] = $ds_de_giao_cho_lop;
            $this->data['sub_content']['ten_hoc_vien'] = $this->ThongKeHocVienModel->layTenHocVien($ma_hoc_vien);
            $this->data['sub_content']['ten_giao_vien'] = $this->NguoiDungModel->layTenGiaoVienTheoMa($this->ma_giao_vien);
            $this->render("layouts/giaovien_layout", $this->data);
        }
        public function layXuHuongDiemTheoThoiGian($ma_hoc_vien, $ma_de_thi){
            if(is_null($this->ma_giao_vien)){
                exit;
            }
            $response['status'] = false;
            $labelsThoiGianNop = []; // Mảng chứa thời gian nộp bài
            $dataTongdiem = [];  // Mảng chứa điểm lần nộp
            $result = $this->ThongKeHocVienModel->layXuHuongDiemTheoThoiGian($ma_hoc_vien, $ma_de_thi);
            foreach($result as $ket_qua){
                $labelsThoiGianNop[] = $ket_qua['Thoigiannop'];
                $dataTongdiem[] = round($ket_qua['Tongdiem'],2);
                if(count($result) == 1){ //nếu làm duy nhất 1 lần thì tạo điểm thứ 2 tương tự thứ nhất
                    $labelsThoiGianNop[] = $ket_qua['Thoigiannop'];
                    $dataTongdiem[] = round($ket_qua['Tongdiem'],2);
                }
            }
            
            $response['status'] = true;
            $response['lables_thoi_gian_nop'] = $labelsThoiGianNop;
            $response['labels_tong_diem'] = $dataTongdiem;
            echo json_encode($response);
        }
    }