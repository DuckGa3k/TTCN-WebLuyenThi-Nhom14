<?php
    class DeThi extends Controller{
        private $DeThiModel;
        private $CauHoiModel; 
        private $LopHocModel;
        private $LuaChonModel;
        private $MonHocModel;  
        private $ChuyenDeModel;
        private $NguoiDungModel;
        private $data = [];
        private $ma_giao_vien;
        public function __construct()
        {
            $this->DeThiModel = $this->model("giaovien", "DeThiModel");
            $this->CauHoiModel = $this->model("giaovien", "CauHoiModel");
            $this->LopHocModel = $this->model("giaovien", "LopHocModel");
            $this->LuaChonModel = $this->model("giaovien", "LuaChonModel");
            $this->MonHocModel = $this->model("giaovien", "MonHocModel");
            $this->ChuyenDeModel = $this->model("giaovien", "ChuyenDeModel");
            $this->NguoiDungModel = $this->model("giaovien","NguoiDungModel");
            $this->ma_giao_vien = $_SESSION['ma_giao_vien'];
        }
        public function taodethi(){
            $this->data['content'] = "dethi/taodethi";
            $this->data['title'] = "Tạo đề thi";
            $this->data['special_link'][0] = '<script defer src="https://cdn.jsdelivr.net/npm/mathjax@4/tex-mml-chtml.js"></script>';
            $this->data['css_cdn'][0] = "https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css";
            $this->data['js_cdn'][0] = "https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js";
            $this->data['custom_css'][1] = 'pagination';
            $this->data['custom_css'][0] = 'taodethi';
            $this->data['custom_js'][1] = 'taodethi';
            $this->data['custom_js'][2] = 'xemchitietcauhoi';
            $this->data['sub_content']['dsGiaoVien'] = $this->NguoiDungModel->layDSGiaoVien();
            $this->data['sub_content']['ten_giao_vien'] = $this->NguoiDungModel->layTenGiaoVienTheoMa($this->ma_giao_vien);
            $this->data['sub_content']['dsMonHoc'] = $this->MonHocModel->layDSMonHoc();
            $this->data['sub_content']['dsChuyenDe'] = $this->ChuyenDeModel->layDSChuyenDeCungMonHoc();
            $this->render("layouts/giaovien_layout", $this->data);
        }
        public function layDSLopTheoMonHoc(){
            header('Content-Type: application/json');
            $json = file_get_contents('php://input');
            $data = json_decode($json, true);
            $validator = $this->validMaMonHoc($data);
            $response['status'] = false;
            // echo json_encode($validator);
            if(empty($validator['errorMonHoc'])){
                $ma_mon_hoc = $validator['validMonHoc'];
                $result = $this->LopHocModel->layDSLopTheoMonHoc($ma_mon_hoc);
                if(!empty($result)){
                    $response['status'] = true;
                    $response['message'] = "Đã tìm thấy ". count($result) . " lớp phù hợp";
                    foreach($result as $lop){
                        $response['thong_tin_lop'][$lop['Malop']] = $lop['Tenlop'];
                    }
                }else{
                    $response['message'] = "Không tìm thấy lớp nào";
                }
            }
            echo json_encode($response);
        }
        public function layDSChuyenDeTheoMonHoc(){
            header('Content-Type: application/json');
            $json = file_get_contents('php://input');
            $data = json_decode($json, true);
            $validator = $this->validMaMonHoc($data);
            $response['status'] = false;
            // echo json_encode($validator);
            if(empty($validator['errorMonHoc'])){
                $ma_mon_hoc = $validator['validMonHoc'];
                $result = $this->ChuyenDeModel->layDSChuyenDeTheoMonHoc($ma_mon_hoc);
                if(!empty($result)){
                    $response['status'] = true;
                    $response['message'] = "Đã tìm thấy ". count($result) . " chuyên đề phù hợp";
                    foreach($result as $chuyen_de){
                        $response['thong_tin_chuyen_de'][$chuyen_de['Machuyende']] = $chuyen_de['Tenchuyende'];
                    }
                }else{
                    $response['message'] = "Không tìm thấy chuyên đề nào";
                }
            }
            echo json_encode($response);
        }
        public function validMaMonHoc($data){
            $validMaMonHoc = "";
            $errorMaMonHoc = "";
            if(!isset($data['ma_mon_hoc'])){
                $errorMaMonHoc = "Chưa nhận được dữ liệu về mã môn học";
            }elseif(!filter_var($data['ma_mon_hoc'], FILTER_VALIDATE_INT)){
                $errorMaMonHoc = "Mã môn học không hợp lệ";
            }elseif(!$this->MonHocModel->layMonHocTheoMa($data['ma_mon_hoc'])){
                $errorMaMonHoc = "Không tìm thấy môn học có mã {$data['ma_mon_hoc']}";
            }else{
                $validMaMonHoc = $data['ma_mon_hoc'];
            }
            return ["validMonHoc"=>$validMaMonHoc, "errorMonHoc"=>$errorMaMonHoc];
        }
        public function layDSCauHoi(){
            // Lấy danh sâch câu hỏi theo điều kiện lọc và phân trang, tái sử dụng của action index bên Câu hỏi
            //Tạo điều kiện lọc
            $search_conditions = [];
            array_push($search_conditions, ['ch.Trangthai',"=","Đã phát hành"]);//chỉ đc thêm vào đề các câu đã phát hành
            array_push($search_conditions, ['mh.Mamonhoc',"=",$_POST['monhoc']]);//bắt buộc phải có môn học để tránh thêm đề có các câu môn khác
            if(isset($_POST['noidungcauhoi'])){
                if(!empty($_POST['noidungcauhoi']))
                    array_push($search_conditions, ['ch.Noidung',"LIKE",htmlspecialchars(trim($_POST['noidungcauhoi']))]);
            }
            if(isset($_POST['chuyende']) && filter_var($_POST['chuyende'], FILTER_VALIDATE_INT)){
                if(!empty($_POST['chuyende']))
                    array_push($search_conditions, ['ch.Machuyende',"=",$_POST['chuyende']]);
            }
            if(isset($_POST['giaovienbiensoan']) && filter_var($_POST['giaovienbiensoan'], FILTER_VALIDATE_INT)){
                if(!empty($_POST['giaovienbiensoan']))
                    array_push($search_conditions, ['ch.Magiaovien',"=",$_POST['giaovienbiensoan']]);
            }
            if(isset($_POST['dokho'])){
                if(!empty($_POST['dokho'])){
                    $cac_do_kho = $_POST['dokho'];
                    array_push($search_conditions, ['ch.Dokho',"IN",$cac_do_kho]);
                }
            }
            if(isset($_POST['dangcauhoi'])){
                if(!empty($_POST['dangcauhoi'])){
                    $cac_dang_cau_hoi = $_POST['dangcauhoi'];
                    array_push($search_conditions, ['ch.Dangcauhoi',"IN",$cac_dang_cau_hoi]);
                }
            }
            // Tạo phân trang
            $so_ban_ghi_moi_trang = 5;
            $so_cau_hoi = $this->CauHoiModel->laySoBanGhi($search_conditions);
            $so_trang = ceil($so_cau_hoi/$so_ban_ghi_moi_trang);
            $pagination_info['so_ban_ghi_moi_trang'] = $so_ban_ghi_moi_trang;
            $pagination_info['so_trang'] = $so_trang;
            if(isset($_POST['page']) && filter_var($_POST['page'], FILTER_VALIDATE_INT)){
                $pagination_info['trang_hien_tai'] = $_POST['page'];
                $dsCauHoi = $this->CauHoiModel->layDSCauHoi($so_ban_ghi_moi_trang, $_POST['page'], $search_conditions);
            }else{
                $dsCauHoi = $this->CauHoiModel->layDSCauHoi($so_ban_ghi_moi_trang, 1, $search_conditions);
            }
            //Truyền các dữ liệu cần thiết còn lại
            if(!empty($search_conditions)){ //kiểm tra người dùng có thực hiện bộ lọc ko để thông báo
                $response['is_filterd'] = true;
            }
            $response['so_cau_hoi'] = $so_cau_hoi; //kết quả số bản ghi tìm thấy được theo điều kiện lọc
            $response['cau_hoi_data'] = $dsCauHoi;
            $response['search_conditions'] = $search_conditions;
            $response['pagination_info'] = $pagination_info;
            $response['post_data'] = $_POST;
            echo json_encode($response);
        }

        public function postTaoDeThi(){
            $response['post_data'] = $_POST;
            $response['file'] = $_FILES;
            echo json_encode($response);
        }
    }