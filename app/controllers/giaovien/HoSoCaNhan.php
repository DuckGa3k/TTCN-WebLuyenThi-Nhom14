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
            $this->data['custom_js'][0] = "hosocanhan";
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
        public function capnhat(){
            $response['status'] = false;
            if(is_null($this->ma_giao_vien)){
                echo json_encode($response);
                $response['message'] = "Chưa đăng nhập";
                exit;
            }
            $validator = $this->validThongTin($_POST);
            $errors = $validator['errors'];
            $validData = $validator['validData'];
            $response['errors'] = $errors;
            $response['validData'] = $validData;
            if(empty($validator['errors'])){
                $dataToUpdate = [];
                $dataToUpdate['Manguoidung'] = $validData['magiaovien'];
                $dataToUpdate['Hoten'] = $validData['hoten'];
                $dataToUpdate['Gioitinh'] = $validData['gioitinh'];
                $dataToUpdate['Email'] = $validData['email'];
                $dataToUpdate['Ngaysinh'] = $validData['ngaysinh'];
                $dataToUpdate['SDT'] = $validData['sdt'];
                // $response['datatoupdate'] = $dataToUpdate;
                if($this->NguoiDungModel->capNhat($dataToUpdate)){
                    $response['status'] = true;
                    $response['message'] = "Cập nhật thông tin thành công";
                }
            }else{
                $response['message'] = "Dữ liệu không hợp lệ, thầy/cô hãy kiểm tra lại";
            }
            $response['postData'] = $_POST;
            echo json_encode($response);
        }
        private function validThongTin($postData = []){
            $errors = [];
            $validData = [];
            $validData['magiaovien'] = $this->ma_giao_vien;

            // Kiểm tra Họ tên (hoten)
            if (empty($postData['hoten'])) {
                $errors['hoten'] = "Họ và tên không được để trống.";
            } else {
                $hoten = trim($postData['hoten']);
                if (strlen($hoten) < 2 || strlen($hoten) > 50) {
                    $errors['hoten'] = "Họ và tên phải nằm trong khoảng từ 2 đến 50 ký tự.";
                } else {
                    $validData['hoten'] = htmlspecialchars($hoten);
                }
            }

            // Kiểm tra Email (email)
            if (empty($postData['email'])) {
                $errors['email'] = "Email không được để trống.";
            } else {
                $email = trim($postData['email']);
                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $errors['email'] = "Định dạng email không hợp lệ (Ví dụ: nguyenk1911@example.com).";
                } else {
                    $validData['email'] = $email;
                }
            }

            // Kiểm tra Giới tính (gioitinh)
            if (empty($postData['gioitinh'])) {
                $errors['gioitinh'] = "Vui lòng chọn giới tính.";
            } else {
                $gioitinh = trim($postData['gioitinh']);
                $gioiTinhHopLe = ['Nam', 'Nữ', 'Khác'];
                if (!in_array($gioitinh, $gioiTinhHopLe)) {
                    $errors['gioitinh'] = "Giới tính không hợp lệ.";
                } else {
                    $validData['gioitinh'] = $gioitinh;
                }
            }

            // Kiểm tra Ngày sinh (ngaysinh) - Định dạng Y-m-d trong log (1980-01-01)
            if (empty($postData['ngaysinh'])) {
                $errors['ngaysinh'] = "Ngày sinh không được để trống.";
            } else {
                $ngaysinh = trim($postData['ngaysinh']);
                
                // Kiểm tra xem có đúng định dạng Y-m-d hay không
                $d = DateTime::createFromFormat('Y-m-d', $ngaysinh);
                if (!$d || $d->format('Y-m-d') !== $ngaysinh) {
                    $errors['ngaysinh'] = "Ngày sinh phải đúng định dạng YYYY-MM-DD.";
                } else {
                    // Logic kiểm tra tuổi hợp lý (Ví dụ: không được chọn ngày sinh ở tương lai)
                    $today = new DateTime();
                    if ($d > $today) {
                        $errors['ngaysinh'] = "Ngày sinh không thể lớn hơn ngày hiện tại.";
                    } else {
                        $validData['ngaysinh'] = $ngaysinh;
                    }
                }
            }

            //  Kiểm tra Số điện thoại (sdt)
            if (empty($postData['sdt'])) {
                $errors['sdt'] = "Số điện thoại không được để trống.";
            } else {
                $sdt = trim($postData['sdt']);
                // Regex kiểm tra số điện thoại Việt Nam (10 chữ số, bắt đầu bằng 03, 05, 07, 08, 09)
                $regexSdt = '/^(03|05|07|08|09)[0-9]{8}$/';
                if (!preg_match($regexSdt, $sdt)) {
                    $errors['sdt'] = "Số điện thoại không đúng định dạng Việt Nam (phải gồm 10 chữ số).";
                } else {
                    $validData['sdt'] = $sdt;
                }
            }
            return ['errors'=>$errors, 'validData'=>$validData];
        }

        public function doimatkhau(){
            $response['status'] = false;
            if(is_null($this->ma_giao_vien)){
                echo json_encode($response);
                $response['message'] = "Chưa đăng nhập";
                exit;
            }
            $validator = $this->validMatKhau($_POST);
            $errors = $validator['errors'];
            $validData = $validator['validData'];
            $response['errors'] = $errors;
            $response['validData'] = $validData;
            if(empty($errors)){
                if($this->NguoiDungModel->capNhat(["Manguoidung"=>$this->ma_giao_vien, "Matkhau"=>$validData['mat_khau_moi']])){
                    $response['status'] = true;
                    $response['message'] = "Cập nhật thông tin thành công";
                }
            }else{
                $response['message'] = "Dữ liệu không hợp lệ, thầy/cô hãy kiểm tra lại";
            }

            echo json_encode($response);
        }
        private function validMatKhau($postData = []){
            $errors = [];
            $validData = [];
            $matKhauHienTaiTrongDB = $this->NguoiDungModel->layMatKhauGiaoVien($this->ma_giao_vien); //kết quả là chuỗi hash

            // Kiểm tra Mật khẩu cũ (mat-khau-cu)
            if (empty($postData['mat-khau-cu'])) {
                $errors['mat_khau_cu'] = "Mật khẩu cũ không được để trống.";
            } else {
                $matKhauCu = $postData['mat-khau-cu']; // Không dùng trim vì mật khẩu có thể chứa khoảng trắng cố ý
                // Sử dụng password_verify để đối chiếu mật khẩu nhập vào với chuỗi hash trong DB
                if (!password_verify($matKhauCu, $matKhauHienTaiTrongDB)) {
                    $errors['mat_khau_cu'] = "Mật khẩu cũ không chính xác.";
                }
            }

            // Kiểm tra Mật khẩu mới (mat-khau-moi)
            if (empty($postData['mat-khau-moi'])) {
                $errors['mat_khau_moi'] = "Mật khẩu mới không được để trống.";
            } else {
                $matKhauMoi = $postData['mat-khau-moi'];
                // Kiểm tra độ dài mật khẩu mới để đảm bảo tính bảo mật
                if (strlen($matKhauMoi) < 6 || strlen($matKhauMoi) > 32) {
                    $errors['mat_khau_moi'] = "Mật khẩu mới phải từ 6 đến 32 ký tự.";
                } 
                // Kiểm tra xem mật khẩu mới có bị trùng với mật khẩu cũ không
                elseif (!empty($matKhauCu) && $matKhauCu === $matKhauMoi) {
                    $errors['mat_khau_moi'] = "Mật khẩu mới không được trùng với mật khẩu cũ.";
                } else {
                    // Nếu hợp lệ, tiến hành mã hóa mật khẩu mới bằng BCRYPT trước khi lưu vào DB
                    $validData['mat_khau_moi'] = password_hash($matKhauMoi, PASSWORD_BCRYPT);
                }
            }
            return ['errors'=>$errors, 'validData'=>$validData];
        }
    }