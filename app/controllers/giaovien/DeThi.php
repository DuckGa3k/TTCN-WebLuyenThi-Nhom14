<?php
    require_once(_DIR_ROOT . '/vendor/autoload.php');
    class DeThi extends Controller{
        private $DeThiModel;
        private $CauHoiModel; 
        private $LopHocModel;
        private $LuaChonModel;
        private $ChiTietGiangDayModel;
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
            $this->ChiTietGiangDayModel = $this->model("giaovien","ChiTietGiangDayModel");
            $this->MonHocModel = $this->model("giaovien", "MonHocModel");
            $this->ChuyenDeModel = $this->model("giaovien", "ChuyenDeModel");
            $this->NguoiDungModel = $this->model("giaovien","NguoiDungModel");
            $this->ma_giao_vien = $_SESSION['ma_giao_vien']??null;
        }
        public function index(){
            // print_r($this->CauHoiModel);
            $this->data['content'] = "dethi/index";
            $this->data['title'] = "Danh sách đề thi";
            if(is_null($this->ma_giao_vien)){
                $this->data['sub_content']["da_dang_nhap"] = false;
                $this->render("layouts/giaovien_layout", $this->data);
            }
            $this->data['sub_content']["da_dang_nhap"] = true;
            $this->data['custom_css'][0] = 'pagination';
            $this->data['custom_js'][0] = 'pagination';
            $this->data['custom_css'][1] = 'dethi';

            // Tạo điều kiện lọc
            $search_conditions = [];
            if(isset($_GET['tendethi'])){
                if(!empty($_GET['tendethi']))
                    array_push($search_conditions, ['dt.Tendethi',"LIKE",htmlspecialchars(trim($_GET['tendethi']))]);
            }
            if(isset($_GET['dokho'])){
                if(!empty($_GET['dokho'])){
                    $cac_do_kho = $_GET['dokho'];
                    array_push($search_conditions, ['dt.Dokho',"IN",$cac_do_kho]);
                }
            }
            if(isset($_GET['monhoc']) && filter_var($_GET['monhoc'], FILTER_VALIDATE_INT)){
                if(!empty($_GET['monhoc']))
                    array_push($search_conditions, ['mh.Mamonhoc',"=",$_GET['monhoc']]);
            }
            if(isset($_GET['trangthai'])){
                if(!empty($_GET['trangthai']))
                    array_push($search_conditions, ['dt.Trangthai',"=",htmlspecialchars(trim($_GET['trangthai']))]);
            }
            if(isset($_GET['giaovienbiensoan']) && filter_var($_GET['giaovienbiensoan'], FILTER_VALIDATE_INT)){
                if(!empty($_GET['giaovienbiensoan']))
                    array_push($search_conditions, ['dt.Magiaovien',"=",$_GET['giaovienbiensoan']]);
            }
            // echo "<pre>"; print_r($search_conditions); echo "</pre>";
            // Tạo phân trang
            $so_ban_ghi_moi_trang = 10;
            $so_de_thi = $this->DeThiModel->laySoBanGhi($search_conditions);
            $so_trang = ceil($so_de_thi/$so_ban_ghi_moi_trang);
            $this->data['sub_content']['pagination_info']['so_ban_ghi_moi_trang'] = $so_ban_ghi_moi_trang;
            $this->data['sub_content']['pagination_info']['so_trang'] = $so_trang;
            if(isset($_GET['page']) && filter_var($_GET['page'], FILTER_VALIDATE_INT)){
                $this->data['sub_content']['pagination_info']['trang_hien_tai'] = $_GET['page'];
                $dsDeThi = $this->DeThiModel->layDSDeThi($so_ban_ghi_moi_trang, $_GET['page'], $search_conditions);
            }else{
                $dsDeThi = $this->DeThiModel->layDSDeThi($so_ban_ghi_moi_trang, 1, $search_conditions);
            }
            //Truyền các dữ liệu cần thiết còn lại
            if(!empty($search_conditions)){ //kiểm tra người dùng có thực hiện bộ lọc ko để thông báo
                $this->data['sub_content']['is_filterd'] = true;
            }
            $this->data['sub_content']['so_de_thi'] = $so_de_thi; //kết quả số bản ghi tìm thấy được theo điều kiện lọc
            $this->data['sub_content']['dsDeThi'] = $dsDeThi;
            $this->data['sub_content']['dsMonHoc'] = $this->MonHocModel->layDSMonHoc();
            $this->data['sub_content']['dsGiaoVien'] = $this->NguoiDungModel->layDSGiaoVien();
            $this->data['sub_content']['ten_giao_vien'] = $this->NguoiDungModel->layTenGiaoVienTheoMa($this->ma_giao_vien);
            $this->render("layouts/giaovien_layout", $this->data);
        }
        public function taodethi(){
            $this->data['content'] = "dethi/taodethi";
            $this->data['title'] = "Tạo đề thi";
            if(is_null($this->ma_giao_vien)){
                $this->data['sub_content']["da_dang_nhap"] = false;
                $this->render("layouts/giaovien_layout", $this->data);
            }
            $this->data['sub_content']["da_dang_nhap"] = true;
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
                $result = $this->ChiTietGiangDayModel->layLopHocGiaoVienGiangDayTheoMonHoc($this->ma_giao_vien, $ma_mon_hoc);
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
            $validatorDeThi = $this->validTTDeThi($_POST, false);
            $response['status'] = false;
            $validDeThi = $validatorDeThi['validData'];
            $errorsDeThi = $validatorDeThi['errors'];
            $response['validDeThi'] = $validDeThi;
            $response['errorsDeThi'] = $errorsDeThi;
            if(empty($response['errorsDeThi'])){ 
                //nếu các thông tin đề thi hợp lệ thì kiểm tra tiếp câu
                $cau_hoi_de_thi = isset($_POST['cau-hoi-de-thi']) ? $_POST['cau-hoi-de-thi'] : [];
                if(empty($cau_hoi_de_thi)){
                    $response['message'] = "Đề thi cần có ít nhất một câu hỏi";
                    echo json_encode($response);
                    exit;
                }
                $validCauHoi = [];
                $errorsCauHoi = [];
                foreach($cau_hoi_de_thi as $temp_question_id=>$cau_hoi){
                    if(isset($cau_hoi['ma-cau-hoi'])){
                        $validCauHoi[$temp_question_id]['ma_cau_hoi'] = $cau_hoi['ma-cau-hoi'];
                        if(!isset($cau_hoi['diem'])){
                            $errorsCauHoi[$temp_question_id]['diem'] = "Chưa nhận được dữ liệu về điểm câu hỏi";
                        }elseif(!filter_var($cau_hoi['diem'], FILTER_VALIDATE_FLOAT)){
                            $errorsCauHoi[$temp_question_id]['diem'] = "Số điểm không hợp lệ";
                        }elseif($cau_hoi['diem'] <= 0 ){
                            $errorsCauHoi[$temp_question_id]['diem'] = "Số điểm phải lớn hơn 0";
                        }else{
                            $validCauHoi[$temp_question_id]['so_diem'] = $cau_hoi['diem'];
                        }
                    }else{
                        $validatorCauHoi = $this->validCauHoi($cau_hoi, $temp_question_id);
                        $errorsCauHoi[$temp_question_id] = $validatorCauHoi['errors'];
                        $validCauHoi[$temp_question_id] = $validatorCauHoi['validData'];
                        if(isset($validCauHoi[$temp_question_id]['anh_cau_hoi'])){
                            $validCauHoi[$temp_question_id]['anh_cau_hoi'] = $this->uploadImage($validCauHoi[$temp_question_id]['anh_cau_hoi'], 1, 'cauhoi');
                        }
                        if(isset($validCauHoi[$temp_question_id]['anh_loi_giai'])){
                            $validCauHoi[$temp_question_id]['anh_loi_giai'] = $this->uploadImage($validCauHoi[$temp_question_id]['anh_loi_giai'], 1, 'loigiai');
                        }
                    }
                }
                $response['validCauHoi'] = $validCauHoi;
                $response['errorsCauHoi'] = $errorsCauHoi;
                if(empty(array_filter($errorsCauHoi))){
                    //thêm đề thi
                    $validDeThi["ma_giao_vien"] = $this->ma_giao_vien;
                    if($this->DeThiModel->themDeThi($validDeThi)){

                    }

                    //thêm đề thi câu hỏi

                    //thêm đề thi câu hỏi lựa chọn

                    //thêm ảnh câu hỏi, lời giải

                    $response['status'] = true;
                    $response['message'] = "Dữ liệu hợp lệ";
                }else{
                    $response['message'] = "Dữ liệu câu hỏi không hợp lệ, thầy/cô hãy kiểm tra lại";
                }
            }else{
                $response['message'] = "Dữ liệu đề thi không hợp lệ, thầy/cô hãy kiểm tra lại";
            }
            echo json_encode($response);
        }
        // Valid các thông tin chung của đề thi
        public function validTTDeThi($postData, $isUpdate){
            $errors = [];
            $validData = [];
            // Tên đề thi 
            $ten_de_thi = isset($postData['ten-de-thi']) ? trim($postData['ten-de-thi']) : '';
            if(empty($ten_de_thi)){
                $errors['ten_de_thi'] = "Tên đề thi không được để trống";
            }elseif(strlen($ten_de_thi) > 255){
                $errors['ten_de_thi'] = "Tên đề thi không được vượt quá 255 ký tự";
            }else{
                if($this->DeThiModel->tenDeThiDaTonTai($ten_de_thi)){
                    $errors['ten_de_thi'] = "Tên đề thi đã tồn tại";
                }else{
                    $validData['ten_de_thi'] = htmlspecialchars($ten_de_thi);
                }
            }
            // Môn học (Bắt buộc, phải là số nguyên ID)
            $mon_hoc = isset($postData['mon-hoc']) ? trim($postData['mon-hoc']) : '';
            if(empty($mon_hoc)){
                $errors['mon_hoc'] = "Chưa nhận được dữ liệu về môn học";
            }elseif(!filter_var($mon_hoc, FILTER_VALIDATE_INT)) {
                $errors['mon_hoc'] = "Mã môn học không hợp lệ";
            }else{
                if(!$this->MonHocModel->layMonHocTheoMa($mon_hoc)){
                    $errors['mon_hoc'] = "Không tìm thấy môn học có mã {$mon_hoc}";
                }else{
                    $validData['ma_mon_hoc'] = (int)$mon_hoc;
                }   
            }
            //Kiểm tra độ khó đề thi
            $allowed_do_kho_de_thi = ['Dễ', 'Trung bình', 'Khó'];
            if(!isset($postData['do-kho-de-thi'])){
                $errors['do_kho_de_thi'] = "Chưa nhận được dữ liệu về độ khó câu hỏi";
            }else{
                if(!in_array($postData['do-kho-de-thi'], $allowed_do_kho_de_thi)){
                    $errors['do_kho_de_thi'] = "Độ khó đề thi không hợp lệ, thầy/cô hãy kiểm tra lại";
                }else{
                    $validData['do_kho_de_thi'] = $postData['do-kho-de-thi'];
                }
            }
            // Thời gian làm bài (Bắt buộc, là số nguyên dương phút, ví dụ: 15, 45, 90, 120)
            $thoi_gian_lam = isset($postData['thoi-gian-lam']) ? trim($postData['thoi-gian-lam']) : '';
            if(empty($thoi_gian_lam)){
                $errors['thoi_gian_lam'] = "Thời gian làm bài không được để trống";
            }elseif(!filter_var($thoi_gian_lam, FILTER_VALIDATE_INT) || (int)$thoi_gian_lam <= 0){
                $errors['thoi_gian_lam'] = "Thời gian làm bài phải là một số nguyên dương (phút)";
            }else{
                $validData['thoi_gian_lam'] = (int)$thoi_gian_lam;
            }
            // Lớp được làm đề
            $lop_lam_de = isset($postData['lop'])?$postData['lop'] : [];
            if(empty($lop_lam_de)){
                $errors['lop_lam_de'] = "Thầy/Cô cần giao đề cho ít nhất 1 lớp";
            }else{
                foreach($lop_lam_de as $index=>$ma_lop){
                    if(!$this->LopHocModel->layLopHocTheoMa($ma_lop)){
                        $errors['lop_lam_de'] = "Lớp học không tồn tại, có thể nó đã bị xóa hoặc dữ liệu gửi lên không hợp lệ";                
                    }
                }
            }
            // Thời hạn bắt đầu và Thời hạn kết thúc (Định dạng Datetime)
            $thoi_han_bat_dau = isset($postData['thoi-han-bat-dau']) ? trim($postData['thoi-han-bat-dau']) : '';
            $thoi_han_ket_thuc = isset($postData['thoi-han-ket-thuc']) ? trim($postData['thoi-han-ket-thuc']) : '';
            $tg_bat_dau_hop_le = false;
            // Kiểm tra thời hạn bắt đầu
            if(!empty($thoi_han_bat_dau)) {
                // strtotim trả về true nếu chuyển đổi được, ngược lại về false
                $tg_bat_dau_hop_le = strtotime($thoi_han_bat_dau);
                if($tg_bat_dau_hop_le === false){
                    $errors['thoi_han_bat_dau'] = "Thời gian bắt đầu không đúng định dạng";
                }else{
                    $validData['thoi_han_bat_dau'] = date('Y-m-d H:i:s', $tg_bat_dau_hop_le);
                }
            }
            $tg_ket_thuc_hop_le = false;
            // Kiểm tra thời hạn kết thúc
            if (!empty($thoi_han_ket_thuc)) {
                // date_default_timezone_set('Asia/Ho_Chi_Minh'); //múi giờ hiện tại của server 
                $tg_ket_thuc_hop_le = strtotime($thoi_han_ket_thuc); //trả về true nếu chuyển đổi được, ngược lại về false
                if($tg_ket_thuc_hop_le === false) {
                    $errors['thoi_han_ket_thuc'] = "Thời gian kết thúc không đúng định dạng";
                }else{
                    $validData['thoi_han_ket_thuc'] = date('Y-m-d H:i:s', $tg_ket_thuc_hop_le);
                }
            }
            // So sánh hai mốc thời gian
            if (!empty($thoi_han_bat_dau) && !empty($thoi_han_ket_thuc) && $tg_bat_dau_hop_le && $tg_ket_thuc_hop_le) {
                // Chỉ kiểm tra khi cả hai mốc thời gian đều đã qua các bước kiểm tra định dạng ở trên
                if (!isset($errors['thoi-han-bat-dau']) && !isset($errors['thoi-han-ket-thuc'])) {
                    if ($tg_ket_thuc_hop_le <= $tg_bat_dau_hop_le) {
                        $errors['thoi_han_ket_thuc'] = "Thời hạn kết thúc phải xảy ra sau thời hạn bắt đầu";
                    } 
                    // Khoảng cách hiệu lực phải lớn hơn hoặc bằng thời gian làm bài (quy ra giây: số phút * 60)
                    elseif(isset($validData['thoi_gian_lam']) && ($tg_ket_thuc_hop_le - $tg_bat_dau_hop_le) < ($validData['thoi_gian_lam'] * 60)) {
                        $errors['thoi_han_ket_thuc'] = "Khoảng thời gian hiệu lực mở đề phải lớn hơn thời gian làm bài (" . $validData['thoi_gian_lam'] . " phút)";
                    }
                }
            }
            //  Mô tả đề thi (Không bắt buộc)
            $moTa = isset($postData['mo-ta']) ? trim($postData['mo-ta']) : '';
            $validData['mo_ta'] = htmlspecialchars($moTa);

            return ['errors' => $errors,'validData' => $validData];
        }
        // Valid các câu hỏi nhập thủ công, tái sử dụng bên CauHoi
        public function validCauHoi($postData, $questionID){
            $errors = [];
            $validData = [];

            //Kiểm tra số điểm
            if(!isset($postData['diem'])){
                $errors['diem'] = "Chưa nhận được dữ liệu về điểm câu hỏi";
            }elseif(!filter_var($postData['diem'], FILTER_VALIDATE_FLOAT)){
                $errors['diem'] = "Số điểm không hợp lệ";
            }elseif($postData['diem'] <= 0 ){
                $errors['diem'] = "Số điểm phải lớn hơn 0";
            }else{
                $validData['so_diem'] = $postData['diem'];
            }

            // Kiểm tra nội dung câu hỏi
            // Cấu hình Purifier để chỉ cho phép các thẻ an toàn
            $config = HTMLPurifier_Config::createDefault();
            $purifier = new HTMLPurifier($config);
            if(!isset($postData['noi_dung_cau_hoi'])){
                $errors['noi_dung_cau_hoi'] = "Chưa nhận được dữ liệu về nội dung câu hỏi";
            }else{
                $noi_dung_cau_hoi_an_toan_html = $purifier->purify($postData['noi_dung_cau_hoi']);
                $noi_dung_cau_hoi_plain_text = strip_tags($noi_dung_cau_hoi_an_toan_html);//xóa toàn bộ thẻ html xem người dùng có nhập nội dung gì thật ko
                if(empty(trim($noi_dung_cau_hoi_plain_text))){
                    $errors['noi_dung_cau_hoi'] = "Thầy/Cô chưa chọn nhập nội dung cho câu hỏi";
                }else{
                    //giới hạn 10000 ký tự
                    if(strlen($noi_dung_cau_hoi_an_toan_html) > 10000){
                        $errors['noi_dung_cau_hoi'] = "Nội dung câu hỏi quá dài, thầy/cô vui lòng kiểm tra lại";
                    }else{
                        $validData['noi_dung_cau_hoi'] = $noi_dung_cau_hoi_an_toan_html;
                    }
                }
            }
            
            //Kiểm tra ảnh câu hỏi
            $fileAnhCauHoiError = $_FILES['cau-hoi-de-thi']['error'][$questionID]['anh-cau-hoi'] ?? null;
            if ($fileAnhCauHoiError === UPLOAD_ERR_OK) { 
                // Lấy các thuộc tính cụ thể của file ảnh thuộc câu hỏi này
                $fileType = $_FILES['cau-hoi-de-thi']['type'][$questionID]['anh-cau-hoi'];
                $fileSize = $_FILES['cau-hoi-de-thi']['size'][$questionID]['anh-cau-hoi'];
                $fileTmp  = $_FILES['cau-hoi-de-thi']['tmp_name'][$questionID]['anh-cau-hoi'];
                $fileName = $_FILES['cau-hoi-de-thi']['name'][$questionID]['anh-cau-hoi'];
                $allowed = ['image/jpeg', 'image/png'];
                if (!in_array($fileType, $allowed)) {
                    $errors['anh_cau_hoi'] = "Định dạng ảnh không hợp lệ (yêu cầu .png hoặc .jpeg)";
                } else {
                    if ($fileSize > 5 * 1024 * 1024) {
                        $errors['anh_cau_hoi'] = "Ảnh tải lên quá lớn (tối đa 5MB)";
                    } else {
                        $validData['anh_cau_hoi'] = [
                            'name'     => $fileName,
                            'type'     => $fileType,
                            'tmp_name' => $fileTmp,
                            'error'    => $fileAnhCauHoiError,
                            'size'     => $fileSize
                        ];
                    }
                }
            }
            //Kiểm tra ảnh lời giải
            $fileAnhLoiGiaiError = $_FILES['cau-hoi-de-thi']['error'][$questionID]['anh-loi-giai'] ?? null;
            if ($fileAnhLoiGiaiError === UPLOAD_ERR_OK) { 
                // Lấy các thuộc tính cụ thể của file ảnh thuộc câu hỏi này
                $fileType = $_FILES['cau-hoi-de-thi']['type'][$questionID]['anh-loi-giai'];
                $fileSize = $_FILES['cau-hoi-de-thi']['size'][$questionID]['anh-loi-giai'];
                $fileTmp  = $_FILES['cau-hoi-de-thi']['tmp_name'][$questionID]['anh-loi-giai'];
                $fileName = $_FILES['cau-hoi-de-thi']['name'][$questionID]['anh-loi-giai'];
                $allowed = ['image/jpeg', 'image/png'];
                if (!in_array($fileType, $allowed)) {
                    $errors['anh_loi_giai'] = "Định dạng ảnh không hợp lệ (yêu cầu .png hoặc .jpeg)";
                } else {
                    if ($fileSize > 5 * 1024 * 1024) {
                        $errors['anh_loi_giai'] = "Ảnh tải lên quá lớn (tối đa 5MB)";
                    } else {
                        $validData['anh_loi_giai'] = [
                            'name'     => $fileName,
                            'type'     => $fileType,
                            'tmp_name' => $fileTmp,
                            'error'    => $fileAnhLoiGiaiError,
                            'size'     => $fileSize
                        ];
                    }
                }
            }

            //Kiểm tra chuyên đề
            if(!isset($postData['chuyen-de'])){
                $errors['chuyen_de'] = "Chưa nhận được dữ liệu về chuyên đề câu hỏi";
            }elseif(empty(trim($postData['chuyen-de']))){
                $errors['chuyen_de'] = "Thầy/Cô chưa chọn chuyên đề cho câu hỏi";
            }elseif(!filter_var($postData['chuyen-de'], FILTER_VALIDATE_INT)){
                $errors['chuyen_de'] = "Mã chuyên đề không hợp lệ";
            }else{
                $chuyen_de_ton_tai = $this->ChuyenDeModel->layChuyenDeTheoMa($postData['chuyen-de']);
                if($chuyen_de_ton_tai === false){
                    $errors['chuyen_de'] = "Chuyên đề không tồn tại, có thể chuyên đề đã bị xóa hoặc dữ liệu gửi lên không chính xác";
                }else{
                    $validData['chuyen_de'] = $postData['chuyen-de'];
                }
            }

            //Kiểm tra độ khó
            $allowed_do_kho = ['Nhận biết', 'Thông hiểu', 'VD', 'VDC'];
            if(!isset($postData['do-kho'])){
                $errors['do_kho'] = "Chưa nhận được dữ liệu về độ khó câu hỏi";
            }elseif(empty(trim($postData['do-kho']))){
                $errors['do_kho'] = "Thầy/Cô chưa chọn độ khó cho câu hỏi";
            }else{
                if(!in_array($postData['do-kho'], $allowed_do_kho)){
                    $errors['do_kho'] = "Độ khó câu hỏi không hợp lệ, hãy kiểm tra lại";
                }else{
                    $validData['do_kho'] = $postData['do-kho'];
                }
            }

            //Kiểm tra dạng câu hỏi
            $allowed_dang_cau_hoi = ['Trắc nghiệm', 'Nhận định', 'Điền đáp án'];
            if(!isset($postData['dang-cau-hoi'])){
                $errors['dang_cau_hoi'] = "Chưa nhận được dữ liệu về dạng câu hỏi";
            }else{
                if(!in_array($postData['dang-cau-hoi'], $allowed_dang_cau_hoi)){
                    $errors['dang_cau_hoi'] = "Dạng câu hỏi không hợp lệ, hãy kiểm tra lại";
                }else{
                    $validData['dang_cau_hoi'] = $postData['dang-cau-hoi'];
                }
            }

            //Kiểm tra các lựa chọn của câu hỏi
            if(isset($validData['dang_cau_hoi'])){
                switch($validData['dang_cau_hoi']){
                    case "Trắc nghiệm":{
                        //Kiểm tra người dùng đã nhập đầy đủ nội dung các lựa chọn chưa
                        if(!isset($postData['opt-trac-nghiem'])){
                            $errors['lua_chon'] = "Chưa nhận được dữ liệu về các lựa chọn của câu hỏi";
                        }else{
                            //nếu opt_trac_nghiem ko phải dạng mảng và ko có đúng 4 lựa chọn
                            if(is_array($postData['opt-trac-nghiem']) && count($postData['opt-trac-nghiem']) == 4){
                                foreach($postData['opt-trac-nghiem'] as $lua_chon){
                                    if(empty(trim($purifier->purify($lua_chon)))){
                                        $errors['lua_chon'] = "Thầy/Cô chưa điền đầy đủ nội dung cho các lựa chọn";
                                        break;
                                    }
                                }
                            }else{
                                $errors['lua_chon'] = "Dữ liệu về các lựa chọn không hợp lệ";
                            }
                        }
                        //Kiểm tra người dùng đã tick đáp án đúng chưa
                        if(!isset($postData['correct-index'])){
                            $errors['dap_an'] = " Thầy/Cô chưa chọn đáp án đúng cho câu hỏi";
                        }
                        if(!isset($errors['lua_chon']) && !isset($errors['dap_an'])){ //nếu dữ liệu về lựa chọn và đáp án đúng đã hợp lệ 
                            $validData['lua_chon'] = [];
                            $i = 0;
                            foreach($postData['opt-trac-nghiem'] as $index=>$lua_chon){
                                $validData['lua_chon'][$index]['Noidung'] = $purifier->purify($lua_chon);
                                $validData['lua_chon'][$index]['Thutu'] = $i++;
                                //vì correct_index lưu thứ tự lựa chọn đúng nên ta kiểm tra như này
                                if($index === (int) $postData['correct-index']){
                                    $validData['lua_chon'][$index]['Ladapandung'] = 1;
                                }else{
                                    $validData['lua_chon'][$index]['Ladapandung'] = 0;
                                }
                            }
                        }
                        break;
                    }
                    case "Nhận định":{
                        //Kiểm tra người dùng đã nhập đầy đủ nội dung các lựa chọn chưa
                        if(!isset($postData['opt-nhan-dinh'])){
                            $errors['lua_chon'] = "Chưa nhận được dữ liệu về các nhận định của câu hỏi";
                        }else{
                            if(is_array($postData['opt-nhan-dinh']) && count($postData['opt-nhan-dinh']) >=1){
                                foreach($postData['opt-nhan-dinh'] as $nhan_dinh){
                                    if(empty(trim($purifier->purify($nhan_dinh)))){
                                        $errors['lua_chon'] = "Thầy/Cô chưa điền đầy đủ nội dung cho các nhận định";
                                        break;
                                    }
                                }
                            }else{
                                $errors['lua_chon'] = "Dữ liệu về các nhận định không hợp lệ";
                            }
                        }
                        //Kiểm tra người dùng tick đúng sai cho nhận định như nào
                        if(!isset($postData['correct_indexes'])){
                            $errors['dap_an'] = "Dữ liệu xác định nhận định đúng không hợp lệ";
                        }else{
                            if(!isset($errors['lua_chon'])){
                                if(count($postData['correct_indexes']) != count($postData['opt-nhan-dinh'])){
                                    $errors['dap_an'] = "Dữ liệu xác định nhận định đúng không hợp lệ";
                                }
                            }
                        }
                        if(!isset($errors['lua_chon']) && !isset($errors['dap_an'])){
                            $validData['lua_chon'] = [];
                            $i = 0;
                            foreach($postData['opt-nhan-dinh'] as $index=>$nhan_dinh){
                                $validData['lua_chon'][$index]['Noidung'] = $purifier->purify($nhan_dinh);
                                $validData['lua_chon'][$index]['Thutu'] = $i++;
                                //correct_indexes có dạng [0=>0, 1=>0, 2=>1], suy ra nhận định thứ 1 và 2 sai, thứ 3 đúng
                                //nếu vị trí thứ index của correct_indexes là 1 chứng tỏ nhận định đc tick đúng
                                if((int)$postData['correct_indexes'][$index] === 1){
                                    $validData['lua_chon'][$index]['Ladapandung'] = 1;
                                }else{
                                    $validData['lua_chon'][$index]['Ladapandung'] = 0;
                                }
                            }
                        }
                        break;
                    }
                    case "Điền đáp án":{
                        if(!isset($postData['dap-an-dien'])){
                            $errors['dap_an_dien'] = "Chưa nhận được dữ liệu về các đáp án của câu hỏi";
                        }else{
                            if(empty($purifier->purify($postData['dap-an-dien']))){
                                $errors['lua_chon'] = "Thầy/Cô chưa điền đáp án cho câu hỏi";
                                break;
                            }else{
                                $validData['lua_chon'][0]['Noidung'] = $purifier->purify($postData['dap-an-dien']);
                                $validData['lua_chon'][0]['Thutu'] = 0;
                                $validData['lua_chon'][0]['Ladapandung'] = 1;
                            }
                        }
                        break;
                    }
                }
            }

            //Kiểm tra lời giải câu hỏi
            if(isset($postData['loi_giai'])){
                $loi_giai_an_toan_html = $purifier->purify($postData['loi_giai']);
                $loi_giai_plain_text = strip_tags($loi_giai_an_toan_html);//xóa toàn bộ thẻ html xem người dùng có nhập nội dung gì thật ko
                //giới hạn 10000 ký tự
                if(strlen($loi_giai_an_toan_html) > 10000){
                    $errors['loi_giai'] = "Lời giải câu hỏi quá dài, thầy/cô vui lòng kiểm tra lại";
                }else{
                    $validData['loi_giai'] = $loi_giai_an_toan_html;
                }
            }
            return ['errors'=>$errors, 'validData'=>$validData];
        }
        function uploadImage($fileData, $ma_cau_hoi, $target = "cauhoi") {
            // Cấu hình thư mục lưu trữ
            $targetDir = "public/uploads/giaovien/images/dethi_cauhoi/";
            if($target === "loigiai")
                $targetDir = "public/uploads/giaovien/images/dethi_loigiai/";
            // Tạo thư mục nếu chưa tồn tại
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0755, true);
            }

            // Lấy thông tin đuôi mở rộng của tệp gốc (jpg, png, webp...)
            $fileExtension = strtolower(pathinfo($fileData['name'], PATHINFO_EXTENSION));

            // Tạo tên file mới theo định dạng: q_{mã câu hỏi}_{mã ngẫu nhiên}
            // Sử dụng uniqid() để đảm bảo không bị trùng tên khi upload nhiều ảnh
            $newFileName = "q_e_" . $ma_cau_hoi . "_" . uniqid() . "." . $fileExtension;
            if($target === "loigiai")
                $newFileName = "ans_e_" . $ma_cau_hoi . "_" . uniqid() . "." . $fileExtension;
            // Đường dẫn đầy đủ để di chuyển tệp đến
            return $targetFilePath = $targetDir . $newFileName;

            // // 5. Di chuyển tệp từ thư mục tạm (tmp_name) sang thư mục uploads
            // if (move_uploaded_file($fileData['tmp_name'], $targetFilePath)) {
            //     return $targetFilePath; // Thành công, trả về tên file để lưu vào Database
            // }

            // return null; // Thất bại
        }
    }