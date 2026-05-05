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
            $this->data['custom_css'][0] = 'pagination';
            $this->data['custom_js'][0] = 'pagination';
            $this->data['custom_css'][1] = "cauhoi";
            $this->data['custom_js'][1] = "cauhoi";
            // Tạo điều kiện lọc
            $search_conditions = [];
            if(isset($_GET['noidungcauhoi'])){
                if(!empty($_GET['noidungcauhoi']))
                    array_push($search_conditions, ['ch.Noidung',"LIKE",htmlspecialchars(trim($_GET['noidungcauhoi']))]);
            }
            if(isset($_GET['monhoc']) && filter_var($_GET['monhoc'], FILTER_VALIDATE_INT)){
                if(!empty($_GET['monhoc']))
                    array_push($search_conditions, ['mh.Mamonhoc',"=",$_GET['monhoc']]);
            }
            if(isset($_GET['chuyende']) && filter_var($_GET['chuyende'], FILTER_VALIDATE_INT)){
                if(!empty($_GET['chuyende']))
                    array_push($search_conditions, ['ch.Machuyende',"=",$_GET['chuyende']]);
            }
            if(isset($_GET['trangthai'])){
                if(!empty($_GET['trangthai']))
                    array_push($search_conditions, ['ch.Trangthai',"=",htmlspecialchars(trim($_GET['trangthai']))]);
            }
            if(isset($_GET['giaovienbiensoan']) && filter_var($_GET['giaovienbiensoan'], FILTER_VALIDATE_INT)){
                if(!empty($_GET['giaovienbiensoan']))
                    array_push($search_conditions, ['ch.Magiaovien',"=",$_GET['giaovienbiensoan']]);
            }
            if(isset($_GET['dokho'])){
                if(!empty($_GET['dokho'])){
                    $cac_do_kho = $_GET['dokho'];
                    array_push($search_conditions, ['ch.Dokho',"IN",$cac_do_kho]);
                }
            }
            if(isset($_GET['dangcauhoi'])){
                if(!empty($_GET['dangcauhoi'])){
                    $cac_dang_cau_hoi = $_GET['dangcauhoi'];
                    array_push($search_conditions, ['ch.Dangcauhoi',"IN",$cac_dang_cau_hoi]);
                }
            }
            // echo "<pre>"; print_r($search_conditions); echo "</pre>";
            // Tạo phân trang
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
            //Truyền các dữ liệu cần thiết còn lại
            if(!empty($search_conditions)){ //kiểm tra người dùng có thực hiện bộ lọc ko để thông báo
                $this->data['sub_content']['is_filterd'] = true;
            }
            $this->data['sub_content']['so_cau_hoi'] = $so_cau_hoi; //kết quả số bản ghi tìm thấy được theo điều kiện lọc
            $this->data['sub_content']['dsCauHoi'] = $dsCauHoi;
            $this->data['sub_content']['dsMonHoc'] = $this->MonHocModel->layDSMonHoc();
            $this->data['sub_content']['dsChuyenDe'] = $this->ChuyenDeModel->layDSChuyenDe();
            $this->data['sub_content']['dsGiaoVien'] = $this->NguoiDungModel->layDSGiaoVien();
            $this->data['sub_content']['ten_giao_vien'] = $this->NguoiDungModel->layTenGiaoVienTheoMa($this->ma_giao_vien);
            $this->render("layouts/giaovien_layout", $this->data);
        }
        public function chitietcauhoi($ma_cau_hoi){
            $chi_tiet_cau_hoi = $this->CauHoiModel->layChiTietCauHoi($ma_cau_hoi);
            // print_r($chi_tiet_cau_hoi);
            $response = ["status"=>true];
            if($chi_tiet_cau_hoi === false){ //nếu ko tìm thấy câu hỏi
                $response = ["status"=>false, "error"=>"Không tìm thấy câu hỏi có mã {$ma_cau_hoi}"];
            }else{
                $response["Macauhoi"] = $chi_tiet_cau_hoi['Macauhoi'];
                $response["Noidung"] = $chi_tiet_cau_hoi['Noidung'];
                $response["Hinhanh"] = $chi_tiet_cau_hoi['Hinhanh'];
                $response["Luachon"] = $this->LuaChonModel->layLuaChonTheoMaCauHoi($chi_tiet_cau_hoi['Macauhoi']);
                $response["Monhoc"] = $chi_tiet_cau_hoi['Monhoc'];
                $response["Chuyende"] = $chi_tiet_cau_hoi['Chuyende'];
                $response["Dokho"] = $chi_tiet_cau_hoi['Dokho'];
                $response["Dangcauhoi"] = $chi_tiet_cau_hoi['Dangcauhoi'];
                $response["Trangthai"] = $chi_tiet_cau_hoi['Trangthai'];
                $response["Giaovienbiensoan"] = $chi_tiet_cau_hoi['Giaovienbiensoan'];
                $response["Loigiai"] = $chi_tiet_cau_hoi['Loigiai'];
                $response["HinhanhLoigiai"] = $chi_tiet_cau_hoi['HinhanhLoigiai'];
            }
            header('Content-Type: application/json');
            echo json_encode($response);
            exit;
        }
        public function taocauhoi(){
            $this->data['content'] = "cauhoi/taocauhoi";
            $this->data['title'] = "Tạo câu hỏi";
            $this->data['special_link'][0] = '<script id="MathJax-scrsipt" async src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script>';
            $this->data['css_cdn'][0] = "https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css";
            $this->data['js_cdn'][0] = "https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js";
            $this->data['custom_js'][0] = "taocauhoi";
             // $this->data['sub_content']['']
            $this->data['sub_content']['ten_giao_vien'] = $this->NguoiDungModel->layTenGiaoVienTheoMa($this->ma_giao_vien);
            $this->data['sub_content']['dsChuyenDe'] = $this->ChuyenDeModel->layDSChuyenDeCungMonHoc();
            $this->render("layouts/giaovien_layout", $this->data);
        }
        public function postTaoCauHoi(){
            echo "<pre>"; print_r($_POST); echo "</pre>";
            echo "<pre>"; print_r($_FILES); echo "</pre>";
            if(isset($_POST['opt-trac-nghiem']) && isset($_POST['correct-index']))
            echo "Đáp án đúng là: " . $_POST['opt-trac-nghiem'][$_POST['correct-index']];
        }
    }