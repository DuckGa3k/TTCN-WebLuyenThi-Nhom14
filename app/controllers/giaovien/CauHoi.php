<?php
    require_once(_DIR_ROOT . '/vendor/autoload.php');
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
            $this->ma_giao_vien = $_SESSION['ma_giao_vien']??null;
        }
        public function index(){
            // print_r($this->CauHoiModel);
            $this->data['content'] = "cauhoi/index";
            $this->data['title'] = "Ngân hàng câu hỏi";
            if(is_null($this->ma_giao_vien)){
                $this->data['sub_content']["da_dang_nhap"] = false;
                $this->render("layouts/giaovien_layout", $this->data);
            }
            $this->data['sub_content']["da_dang_nhap"] = true;
            //thư viện MathJax
            $this->data['special_link'][0] = '<script id="MathJax-scrsipt" async src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script>';
            //thư viện Quill.js tạo vùng nhập văn bản
            $this->data['custom_css'][0] = 'pagination';
            $this->data['custom_js'][0] = 'pagination';
            $this->data['custom_css'][1] = "cauhoi";
            $this->data['custom_js'][1] = "cauhoi";
            $this->data['custom_js'][2] = "xemchitietcauhoi";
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
                $dsCauHoi = $this->CauHoiModel->layDSCauHoi($so_ban_ghi_moi_trang, $_GET['page'], $search_conditions);
            }else{
                $dsCauHoi = $this->CauHoiModel->layDSCauHoi($so_ban_ghi_moi_trang, 1, $search_conditions);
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
            if(is_null($this->ma_giao_vien)){
                $this->data['sub_content']["da_dang_nhap"] = false;
                $this->render("layouts/giaovien_layout", $this->data);
            }
            $this->data['sub_content']["da_dang_nhap"] = true;
            $this->data['special_link'][0] = '<script defer src="https://cdn.jsdelivr.net/npm/mathjax@4/tex-mml-chtml.js"></script>';
            $this->data['css_cdn'][0] = "https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css";
            $this->data['js_cdn'][0] = "https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js";
            $this->data['custom_js'][0] = "taocauhoi";
             // $this->data['sub_content']['']
            $this->data['sub_content']['ten_giao_vien'] = $this->NguoiDungModel->layTenGiaoVienTheoMa($this->ma_giao_vien);
            $this->data['sub_content']['dsChuyenDe'] = $this->ChuyenDeModel->layDSChuyenDeCungMonHoc();
            $this->render("layouts/giaovien_layout", $this->data);
        }
        public function postTaoCauHoi(){
            header('Content-Type: application/json');
            // Nhận dữ liệu thô từ request body

            if(is_null($this->ma_giao_vien)){ //Nếu người dùng chưa đăng nhập
                $response['status'] = false;
                $response['message'] = "Thầy/Cô cần đăng nhập để thực hiện chức năng này";
                echo json_encode($response);
                exit;
            }
            $response = [];
            $response['status'] = false;
            if($_POST){
                $validator = $this->validateCauHoi($_POST, false);
                
                $response['errors'] = $validator['errors'];
                $response['post'] = $_POST; //debug
                $response['validData'] = $validator['validData']; //debug
                if(!empty($response['errors'])){ //dừng và trả về lỗi
                    $response['message'] = 'Dữ liệu đầu vào không hợp, thầy/cô hãy kiểm tra lại';
                    echo json_encode($response); 
                    return;
                }
                $validData = $validator['validData'];
                //chuẩn bị dữ liệu riêng cho thêm câu hỏi
                $dataToInsertCauHoi['noi_dung_cau_hoi'] = $validData['noi_dung_cau_hoi'];
                $dataToInsertCauHoi['do_kho'] = $validData['do_kho'];
                $dataToInsertCauHoi['dang_cau_hoi'] = $validData['dang_cau_hoi'];
                $dataToInsertCauHoi['loi_giai'] = $validData['loi_giai'];
                $dataToInsertCauHoi['trang_thai'] = $validData['trang_thai'];
                $dataToInsertCauHoi['ma_chuyen_de'] = $validData['chuyen_de'];
                $dataToInsertCauHoi['ma_giao_vien'] = $this->ma_giao_vien;
                $result = $this->CauHoiModel->themCauHoi($dataToInsertCauHoi);
                
                // Thêm các lựa chọn và hình ảnh(nếu có) sau khi thêm câu hỏi thành công
                if($result['success'] && isset($result['ma_cau_hoi'])){
                    //Thêm lựa chọn
                    $ma_cau_hoi = $result['ma_cau_hoi'];
                    $dataToInsertLuaChon['ma_cau_hoi'] = $ma_cau_hoi;
                    foreach($validData['lua_chon'] as $lua_chon){
                        //chuẩn bị dữ liệu riêng cho thêm lựa chọn
                        $dataToInsertLuaChon['noi_dung'] = $lua_chon['Noidung'];
                        $dataToInsertLuaChon['la_dap_an_dung'] = $lua_chon['Ladapandung'];
                        $dataToInsertLuaChon['thu_tu'] = $lua_chon['Thutu'];
                        if(!$this->LuaChonModel->themLuaChon($dataToInsertLuaChon)){
                            $response['message'] = 'Có lỗi khi thêm lựa chọn cho câu hỏi có mã {$ma_cau_hoi}';
                            echo json_encode($response); 
                            return;
                        }
                    }
                    //Thêm hình ảnh câu hỏi, trong tạo bản sao câu hỏi, nếu ko nhận được ảnh từ post 
                    //chứng tỏ giáo viên hoặc là xóa ảnh gốc, hoặc là muốn giữ nguyên ảnh từ câu hỏi gốc
                    if(isset($validData['anh_cau_hoi'])){
                        $path_to_anh_cau_hoi = $this->uploadImage($validData['anh_cau_hoi'], $ma_cau_hoi, 'cauhoi');
                        if($path_to_anh_cau_hoi == null){
                            $response['message'] = 'Có lỗi khi lưu hình ảnh câu hỏi';
                            echo json_encode($response); 
                            return;
                        }
                        if(!$this->CauHoiModel->capNhatCauHoi(["Hinhanh"=>$path_to_anh_cau_hoi], $ma_cau_hoi)){
                            $response['message'] = 'Có lỗi thêm hình ảnh câu hỏi cho câu hỏi có mã {$ma_cau_hoi}';
                            echo json_encode($response); 
                            return;
                        }
                    }else{
                        if(isset($_POST['remove-anh-cau-hoi'])){
                            $co_xoa_anh_cau_hoi_goc = $_POST['remove-anh-cau-hoi'] == "1" ? true:false;
                            //nếu xóa ảnh gốc thì ko cần làm gì vì ko có post ảnh câu hỏi nên giá trị trong csdl là null rồi
                            if($co_xoa_anh_cau_hoi_goc == false){ 
                                $path_to_anh_cau_hoi_moi = $this->duplicatePhysicalFile($ma_cau_hoi, $_POST['ma-cau-hoi'], "cauhoi");
                                $response['validData']['anh_cau_hoi_moi'] = $path_to_anh_cau_hoi_moi;
                                if($path_to_anh_cau_hoi_moi['status'] == true){
                                    $this->CauHoiModel->capNhatCauHoi(["Hinhanh"=>$path_to_anh_cau_hoi_moi['new_path']], $ma_cau_hoi);
                                }
                            }
                        }
                    }
                    //Thêm hình ảnh lời giải
                    if(isset($validData['anh_loi_giai'])){
                        $path_to_anh_loi_giai = $this->uploadImage($validData['anh_loi_giai'], $ma_cau_hoi, 'loigiai');
                        if($path_to_anh_loi_giai == null){
                            $response['message'] = 'Có lỗi khi lưu hình ảnh lời giải';
                            echo json_encode($response); 
                            return;
                        }
                        if(!$this->CauHoiModel->capNhatCauHoi(["HinhanhLoigiai"=>$path_to_anh_loi_giai], $ma_cau_hoi)){
                            $response['message'] = 'Có lỗi khi thêm hình ảnh lời giải cho câu hỏi có mã {$ma_cau_hoi}';
                            echo json_encode($response); 
                            return;
                        }
                    }else{
                        if(isset($_POST['remove-anh-loi-giai'])){
                            $co_xoa_anh_loi_giai_goc = $_POST['remove-anh-loi-giai'] == "1" ? true:false;
                            //nếu xóa ảnh gốc thì ko cần làm gì vì ko có post ảnh lời giải nên lệnh insert ko có HinhanhLoigiai
                            if($co_xoa_anh_loi_giai_goc == false){ 
                                $path_to_anh_loi_giai_moi = $this->duplicatePhysicalFile($ma_cau_hoi, $_POST['ma-cau-hoi'], "loigiai");
                                $response['validData']['anh_loi_giai_moi'] = $path_to_anh_loi_giai_moi;
                                if($path_to_anh_loi_giai_moi['status'] == true){
                                    $this->CauHoiModel->capNhatCauHoi(["HinhanhLoigiai"=>$path_to_anh_loi_giai_moi['new_path']], $ma_cau_hoi);
                                }
                            }
                        }
                    }
                    $response['status'] = true;
                    $response['message'] = 'Thêm câu hỏi thành công';
                }else{
                    $response['message'] = 'Có lỗi khi thêm thông tin câu hỏi';
                }
            }else{
                $response['message'] = "Không nhận được dữ liệu";
            }
            echo json_encode($response);
        }
        public function suacauhoi($ma_cau_hoi){
            $this->data['content'] = "cauhoi/suacauhoi";
            $this->data['title'] = "Sửa câu hỏi";
            if(is_null($this->ma_giao_vien)){
                $this->data['sub_content']["da_dang_nhap"] = false;
                $this->render("layouts/giaovien_layout", $this->data);
            }
            $this->data['sub_content']["da_dang_nhap"] = true;
            $this->data['special_link'][0] = '<script id="MathJax-scrsipt" async src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script>';
            $this->data['css_cdn'][0] = "https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css";
            $this->data['js_cdn'][0] = "https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js";
            $this->data['custom_js'][0] = "suacauhoi";

            //Kiểm tra câu hỏi có phải do giáo viên biên soạn
            $duoc_chinh_sua = false;
            if($this->CauHoiModel->kiemTraGiaoVienCoBienSoanCauHoi($ma_cau_hoi, $this->ma_giao_vien)){
                $duoc_chinh_sua = true;
            }
            $this->data['sub_content']['duoc_chinh_sua'] = $duoc_chinh_sua;
            
            //Kiểm tra câu hỏi ở bản nháp thì mới đc sửa
            $la_ban_nhap = false;
            if($this->CauHoiModel->kiemTraCauHoiCoPhaiBanNhap($ma_cau_hoi)){
                $la_ban_nhap = true;
            }
            $this->data['sub_content']['la_ban_nhap'] = $la_ban_nhap;

            //Dữ liệu câu hỏi
            $chi_tiet_cau_hoi = $this->CauHoiModel->layChiTietCauHoi($ma_cau_hoi);
            if($chi_tiet_cau_hoi === false){ //nếu ko tìm thấy câu hỏi, chứng tỏ người dùng cx ko đc sửa câu hỏi đó
                $this->render("layouts/giaovien_layout", $this->data); 
                return;
            }
            $chi_tiet_cau_hoi["Luachon"] = $this->LuaChonModel->layLuaChonTheoMaCauHoi($chi_tiet_cau_hoi['Macauhoi']);
            $this->data['sub_content']['cau_hoi'] = $chi_tiet_cau_hoi;
            $this->data['sub_content']['ten_giao_vien'] = $this->NguoiDungModel->layTenGiaoVienTheoMa($this->ma_giao_vien);
            $this->data['sub_content']['dsChuyenDe'] = $this->ChuyenDeModel->layDSChuyenDeCungMonHoc();
            $this->render("layouts/giaovien_layout", $this->data);
        }
        public function postSuaCauHoi(){
            header('Content-Type: application/json');
            // Nhận dữ liệu thô từ request body

            if(is_null($this->ma_giao_vien)){ //Nếu người dùng chưa đăng nhập
                $response['status'] = false;
                $response['message'] = "Thầy/Cô cần đăng nhập để thực hiện chức năng này";
                echo json_encode($response);
                exit;
            }
            $response = [];
            $response['status'] = false;
            if($_POST){
                $validator = $this->validateCauHoi($_POST, true);
                
                $response['errors'] = $validator['errors'];
                $response['post'] = $_POST; //debug
                $response['validData'] = $validator['validData']; //debug
                if(!empty($response['errors'])){ //dừng và trả về lỗi
                    $response['message'] = 'Dữ liệu đầu vào không hợp, thầy/cô hãy kiểm tra lại';
                    echo json_encode($response); 
                    return;
                }
                $validData = $validator['validData'];
                //Thêm hình ảnh câu hỏi
                if($validData['ma_cau_hoi']){
                    $dataToUpdate = [];
                    $dataToUpdate["Noidung"] = $validData["noi_dung_cau_hoi"];
                    $dataToUpdate["Dokho"] = $validData["do_kho"];
                    $dataToUpdate["Machuyende"] = $validData["chuyen_de"];
                    $dataToUpdate["Loigiai"] = $validData["loi_giai"];
                    $dataToUpdate["Trangthai"] = $validData["trang_thai"];
                    //Kiểm tra xem có xóa ảnh câu hỏi ko, kể cả có xóa ảnh hiện tại thì vẫn thực hiện đè lên bằng ảnh mới tải lên
                    if(isset($_POST['remove-anh-cau-hoi'])){
                        if($_POST['remove-anh-cau-hoi'] == "1"){
                            $dataToUpdate["Hinhanh"] =  null;
                        }
                    }
                    if(isset($validData['anh_cau_hoi'])){
                        $path_to_anh_cau_hoi = $this->uploadImage($validData['anh_cau_hoi'], $validData['ma_cau_hoi'], 'cauhoi');
                        if($path_to_anh_cau_hoi == null){
                            $response['message'] = 'Có lỗi khi lưu hình ảnh câu hỏi';
                            echo json_encode($response); 
                            return;
                        }
                        //nếu câu hỏi có đã ảnh câu hỏi thì xóa ảnh câu hỏi cũ đi
                        $old_path = $this->CauHoiModel->layDuongDanAnhCauHoiTheoMa($validData['ma_cau_hoi']);
                        if($old_path !== null)
                            $this->deletePhysicalFile($old_path);
                        $dataToUpdate["Hinhanh"] =  $path_to_anh_cau_hoi;
                    }
                    //Kiểm tra xem có xóa ảnh lời giải ko
                    if(isset($_POST['remove-anh-loi-giai'])){
                        if($_POST['remove-anh-loi-giai'] == "1"){
                            $dataToUpdate["HinhanhLoigiai"] =  null;
                        }
                    }
                    //Thêm hình ảnh lời giải, anh_loi_giai isset thì chắc chắn là chọn ảnh khác
                    if(isset($validData['anh_loi_giai'])){
                        $path_to_anh_loi_giai = $this->uploadImage($validData['anh_loi_giai'], $validData['ma_cau_hoi'], 'loigiai');
                        if($path_to_anh_loi_giai == null){
                            $response['message'] = 'Có lỗi khi lưu hình ảnh lời giải';
                            echo json_encode($response); 
                            return;
                        }
                        //nếu câu hỏi có đã ảnh lời giải thì xóa ảnh lời giải cũ đi
                        $old_path = $this->CauHoiModel->layDuongDanAnhLoiGiaiTheoMa($validData['ma_cau_hoi']);
                        if($old_path !== null)
                            $this->deletePhysicalFile($old_path);
                        $dataToUpdate["HinhanhLoigiai"] =  $path_to_anh_loi_giai;
                    }
                    if(is_array($validData['lua_chon'])){
                        if($validData['dang_cau_hoi'] == "Điền đáp án"){
                            $this->LuaChonModel->capnhatLuaChonDienDapAn($validData['lua_chon'][0]['Noidung'], $validData['ma_cau_hoi']);
                        }else{
                            foreach($validData['lua_chon'] as $ma_lua_chon=>$lua_chon_moi){
                                $dataLuaChonMoi['Noidung'] = $lua_chon_moi['Noidung'];
                                $dataLuaChonMoi['Ladapandung'] = $lua_chon_moi['Ladapandung'];
                                $this->LuaChonModel->capnhatLuaChon($dataLuaChonMoi, $ma_lua_chon, $validData['ma_cau_hoi']);
                            }
                        }
                    }
                    if($this->CauHoiModel->capNhatCauHoi($dataToUpdate, $validData['ma_cau_hoi'])){
                        $response['status'] = true;
                        $response['message'] = "Cập nhật thành công";
                    }else{
                        $response['message'] = "Có lỗi khi cập nhật câu hỏi";
                    }
                }else{
                    $response['message'] = "Không nhận được dữ liệu mã câu hỏi";
                }
            }else{
                $response['message'] = "Không nhận được dữ liệu";
            }
            echo json_encode($response);

        }
        public function xoacauhoi($ma_cau_hoi){
            //Giáo viên chỉ xóa câu do bản thân biên soạn và ở trạng thái bản nháp
            header('Content-Type: application/json');
            $json = file_get_contents('php://input');
            $data = json_decode($json, true);
            $response['status'] = false;
            if(!isset($data['ma_cau_hoi'])){
                $response['message'] = "Chưa nhận được dữ liệu về mã câu hỏi";
                echo json_encode($response);
                return;
            }
            $ma_cau_hoi = $data['ma_cau_hoi'];
            if(!filter_var($ma_cau_hoi, FILTER_VALIDATE_INT)){
                $response['message'] = "Mã câu hỏi không hợp lệ";
                echo json_encode($response);
                return;
            }
            if($this->CauHoiModel->kiemTraGiaoVienCoBienSoanCauHoi($ma_cau_hoi, $this->ma_giao_vien) === false){
                $response['message'] = "Thầy/Cô chỉ có thể xóa câu hỏi do mình biên soạn";
                echo json_encode($response);
                return;
            }
            if($this->CauHoiModel->kiemTraCauHoiCoPhaiBanNhap($ma_cau_hoi) === false){
                $response['message'] = "Thầy/Cô chỉ có thể xóa câu hỏi ở trạng thái Bản nháp";
                echo json_encode($response);
                return;
            }
            if($this->LuaChonModel->xoaLuaChonTheoMaCauHoi($ma_cau_hoi)){
                if($this->CauHoiModel->xoaCauHoi($ma_cau_hoi)){
                    $response['status'] = true;
                    $response['message'] = "Xóa thành công";
                }else{
                    $response['message'] = "Có lỗi khi xóa câu hỏi";
                }
            }else{
                $response['message'] = "Có lỗi khi xóa các lựa chọn câu hỏi";
            }
            echo json_encode($response);
        }
        public function taobansaocauhoi($ma_cau_hoi){
            $this->data['content'] = "cauhoi/taobansao";
            $this->data['title'] = "Tạo bản sao câu hỏi";
            if(is_null($this->ma_giao_vien)){
                $this->data['sub_content']["da_dang_nhap"] = false;
                $this->render("layouts/giaovien_layout", $this->data);
            }
            $this->data['sub_content']["da_dang_nhap"] = true;
            $this->data['special_link'][0] = '<script id="MathJax-scrsipt" async src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script>';
            $this->data['css_cdn'][0] = "https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css";
            $this->data['js_cdn'][0] = "https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js";
            $this->data['custom_js'][0] = "taobansaocauhoi";

            //Dữ liệu câu hỏi
            $chi_tiet_cau_hoi = $this->CauHoiModel->layChiTietCauHoi($ma_cau_hoi);
            if($chi_tiet_cau_hoi === false){ //nếu ko tìm thấy câu hỏi, chứng tỏ người dùng cx ko đc sửa câu hỏi đó
                $this->render("layouts/giaovien_layout", $this->data); 
                return;
            }
            $chi_tiet_cau_hoi["Luachon"] = $this->LuaChonModel->layLuaChonTheoMaCauHoi($chi_tiet_cau_hoi['Macauhoi']);
            $this->data['sub_content']['cau_hoi'] = $chi_tiet_cau_hoi;
            $this->data['sub_content']['ten_giao_vien'] = $this->NguoiDungModel->layTenGiaoVienTheoMa($this->ma_giao_vien);
            $this->data['sub_content']['dsChuyenDe'] = $this->ChuyenDeModel->layDSChuyenDeCungMonHoc();
            $this->render("layouts/giaovien_layout", $this->data);
        }
        private function uploadImage($fileData, $ma_cau_hoi, $target = "cauhoi") {
            // Cấu hình thư mục lưu trữ
            $targetDir = "public/uploads/giaovien/images/cauhoi/";
            if($target === "loigiai")
                $targetDir = "public/uploads/giaovien/images/loigiai/";
            // Tạo thư mục nếu chưa tồn tại
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0755, true);
            }

            // Lấy thông tin đuôi mở rộng của tệp gốc (jpg, png, webp...)
            $fileExtension = strtolower(pathinfo($fileData['name'], PATHINFO_EXTENSION));

            // Tạo tên file mới theo định dạng: q_{mã câu hỏi}_{mã ngẫu nhiên}
            // Sử dụng uniqid() để đảm bảo không bị trùng tên khi upload nhiều ảnh
            $newFileName = "q_" . $ma_cau_hoi . "_" . uniqid() . "." . $fileExtension;
            if($target === "loigiai")
                $newFileName = "ans_" . $ma_cau_hoi . "_" . uniqid() . "." . $fileExtension;
            
            // Đường dẫn đầy đủ để di chuyển tệp đến
            $targetFilePath = $targetDir . $newFileName;

            // 5. Di chuyển tệp từ thư mục tạm (tmp_name) sang thư mục uploads
            if (move_uploaded_file($fileData['tmp_name'], $targetFilePath)) {
                return $targetFilePath; // Thành công, trả về tên file để lưu vào Database
            }

            return null; // Thất bại
        }
        private function validateCauHoi($postData, $isUpdate = false){
            // Mô tả: Nhận dữ liệu và trả về mảng các lỗi và danh sách dữ liệu hợp lệ để insert/update câu hỏi và lựa chọn
            $errors = [];
            $validData = [];

            if($isUpdate){
                if(!isset($postData['ma-cau-hoi'])){
                    $errors['ma_cau_hoi'] = "Chưa nhận được dữ liệu về mã câu hỏi";
                    return ['errors'=>$errors, 'validData'=>[]];
                }
                if(!filter_var($postData['ma-cau-hoi'], FILTER_VALIDATE_INT)){
                    $errors['ma_cau_hoi'] = "Mã câu hỏi không hợp lệ";
                    return ['errors'=>$errors, 'validData'=>[]];
                }
                if($this->CauHoiModel->kiemTraGiaoVienCoBienSoanCauHoi($postData['ma-cau-hoi'], $this->ma_giao_vien) === false){
                    $errors['ma_cau_hoi'] = "Không tìm thấy câu hỏi, có thể nó đã bị xóa hoặc dữ liệu gửi lên không chính xác";
                    return ['errors'=>$errors, 'validData'=>[]];
                }
                //Kiểm tra dạng câu hỏi xem có bị sửa đổi ko
                $allowed_dang_cau_hoi = ['Trắc nghiệm', 'Nhận định', 'Điền đáp án'];
                if(!isset($postData['dang-cau-hoi'])){
                    $errors['dang_cau_hoi'] = "Chưa nhận được dữ liệu về dạng câu hỏi";
                    return ['errors'=>$errors, 'validData'=>[]];
                }
                if($this->CauHoiModel->layDangCauHoiTheoMa($postData['ma-cau-hoi']) != $postData['dang-cau-hoi']){
                    $errors['dang_cau_hoi'] = "Dạng câu hỏi đã bị thay đổi, không thể sửa";
                    return ['errors'=>$errors, 'validData'=>[]];
                }
                $validData['ma_cau_hoi'] = $postData['ma-cau-hoi'];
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
            if(isset($_FILES['anh-cau-hoi']) && $_FILES['anh-cau-hoi']['error'] === UPLOAD_ERR_OK){
                $allowed = ['image/jpeg', 'image/png'];
                if (!in_array($_FILES['anh-cau-hoi']['type'], $allowed)) {
                    $errors['anh_cau_hoi'] = "Định dạng ảnh không hợp lệ (yêu cầu .png hoặc jpeg)";
                }else{
                    if ($_FILES['anh-cau-hoi']['size'] > 5 * 1024 * 1024) {
                        $errors['anh_cau_hoi'] = "Ảnh tải lên quá lớn (tối đa 5MB)";
                    }else{
                        $validData['anh_cau_hoi'] = $_FILES['anh-cau-hoi'];
                    }
                }
            }
            //Kiểm tra ảnh lời giải
            if(isset($_FILES['anh-loi-giai']) && $_FILES['anh-loi-giai']['error'] === UPLOAD_ERR_OK){
                $allowed = ['image/jpeg', 'image/png'];
                if (!in_array($_FILES['anh-loi-giai']['type'], $allowed)) {
                    $errors['anh_loi_giai'] = "Định dạng ảnh không hợp lệ.";
                }else{
                    if ($_FILES['anh-loi-giai']['size'] > 5 * 1024 * 1024) {
                        $errors['anh_loi_giai'] = "Ảnh tải lên quá lớn (tối đa 5MB)";
                    }else{
                        $validData['anh_loi_giai'] = $_FILES['anh-loi-giai'];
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

            //Kiểm tra trạng thái
            $allowed_trang_thai = ['Bản nháp', 'Đã phát hành'];
            if(!isset($postData['trang-thai'])){
                $errors['trang_thai'] = "Chưa nhận được dữ liệu về trạng thái câu hỏi";
            }elseif(empty(trim($postData['trang-thai']))){
                $errors['trang_thai'] = "Thầy/Cô chưa chọn trạng thái cho câu hỏi";
            }else{
                if(!in_array($postData['trang-thai'], $allowed_trang_thai)){
                    $errors['trang_thai'] = "Trạng thái câu hỏi không hợp lệ, hãy kiểm tra lại";
                }else{
                    $validData['trang_thai'] = $postData['trang-thai'];
                }
            }
            return ['errors'=>$errors, 'validData'=>$validData];
        }
        // Hàm bổ trợ xóa file
        private function deletePhysicalFile($path) {
            $fullPath = _DIR_ROOT . '/' . $path;
            if (file_exists($fullPath)) {
                unlink($fullPath);
            }
        }
        // Sao chép ảnh gốc khi tạo bản sao câu hỏi, kết quả nếu tạo thành công là đường dẫn tới ảnh mới
        private function duplicatePhysicalFile($new_ma_cau_hoi, $old_ma_cau_hoi, $target = "cauhoi"){
            if($old_ma_cau_hoi == null){
                return ["message"=>"Mã câu hỏi không hợp lệ", "status"=>false];
            }
            $old_path = $this->CauHoiModel->layDuongDanAnhCauHoiTheoMa($old_ma_cau_hoi); //chứa đường dẫn tới ảnh gốc
            if($target == "loigiai")
                $old_path = $this->CauHoiModel->layDuongDanAnhLoiGiaiTheoMa($old_ma_cau_hoi); 
            
            if(is_null($old_path) || $old_path === false){
                return ["message"=>"Không tìm thấy câu hỏi gốc hoặc câu hỏi gốc không có ảnh", "status"=>false];
            }

            // Cấu hình thư mục lưu trữ
            $targetDir = "public/uploads/giaovien/images/cauhoi/";
            if($target === "loigiai")
                $targetDir = "public/uploads/giaovien/images/loigiai/";
            // Tạo thư mục nếu chưa tồn tại
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0755, true);
            }

            $old_image_full_path = _DIR_ROOT . "/" . $old_path;
            if(file_exists($old_image_full_path)){
                // return "Tìm thấy ảnh gốc tại " . $old_file;
                $old_image_extension = pathinfo($old_image_full_path, PATHINFO_EXTENSION); //lấy phần mở rộng
                $new_image_name = 'q_' . $new_ma_cau_hoi . "_" . uniqid() . '.' . $old_image_extension; // Tạo tên duy nhất
                if($target === "loigiai")
                    $new_image_name = "ans_" . $new_ma_cau_hoi . "_" . uniqid() . "." . $old_image_extension;
                if (copy($old_image_full_path, $targetDir . $new_image_name)) { //lệnh sao chép 
                    return ["new_path"=>$targetDir . $new_image_name, "status"=>true];
                }
            }
            return ["message"=>"Không tìm thấy ảnh gốc", "status"=>false];
        }
    }