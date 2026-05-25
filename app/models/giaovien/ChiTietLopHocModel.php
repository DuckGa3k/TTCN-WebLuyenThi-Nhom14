<?php
    class ChiTietLopHocModel extends Model{
        private $table = "chitietlophoc";
        private $data;
        public function laySoHocVienTheoMaLop($ma_lop){
            $sql = "SELECT COUNT(*) as soluong FROM {$this->table} WHERE Malop = :ma_lop;";
            $this->data = $this->query($sql, [":ma_lop"=>$ma_lop], true)->fetch();
            return $this->data['soluong'];
        }
        public function layDSHocVienTheoMaLop($ma_lop, $so_ban_ghi_moi_trang = 5, $trang = 1, $search_conditions = []){
            //search_conditions là 1 mảng có dạng [[0]=>[[0]=>"Tên cột",[1]=>"Phép toán",[2]=>"Giá trị"], [1]=>[[0]=>"Tên cột", [1]=>"Phép toán", [2]=>"Giá trị"]]
            //ví dụ [[0]=>["Hoten","LIKE","Nguyen An"], [1]=>["Gioitinh","=","Nam"]]
            // echo "<pre>"; print_r($search_conditions); echo "</pre>";
            $sql = "SELECT ctlh.Mahocvien, hv.Hoten, hv.Gioitinh, hv.Email, hv.SDT, hv.Ngaysinh, ctlh.Ngaythamgia, hv.Trangthai FROM chitietlophoc ctlh 
            LEFT JOIN nguoidung hv ON ctlh.Mahocvien = hv.Manguoidung WHERE ctlh.Malop = :ma_lop";
            $params = [":ma_lop"=>$ma_lop];
            $where_clauses = ""; 
            if(!empty($search_conditions)){
                foreach($search_conditions as $index=>$condition){
                    if(count($condition) == 3){ //chỉ thực hiện khi có đủ 3 tham số
                        $ten_cot = $condition[0];
                        $toan_tu = $condition[1];
                        $gia_tri = $condition[2];
                        if($toan_tu === 'LIKE') {
                            $gia_tri = "%$gia_tri%";
                        }
                        $placeholder = ":" . $ten_cot . "_" . $index; //thêm index cho trường hợp 1 cột áp nhiều điều kiện, ví dụ giá từ -> đến
                        $placeholder = str_replace(".","_",$placeholder); //nếu cột có dấu chấm thì thay dấu . thành _
                        $where_clauses = $where_clauses . " AND {$ten_cot} {$toan_tu} {$placeholder}";
                        $params[$placeholder] = $gia_tri;
                    }
                }
            }
            // echo "<pre>"; print_r($params); echo "</pre>";
            $sql = $sql . $where_clauses; //thêm điều kiện tìm kiếm
            $sql = $sql . " LIMIT {$so_ban_ghi_moi_trang} OFFSET " .  $so_ban_ghi_moi_trang * ($trang-1) . ";"; //thêm limit để phân trang
            // echo "<pre>" . $sql . "</pre>";
            $this->data = $this->query($sql, $params, true)->fetchAll();
            return $this->data;
            // return [];
        }
        //Lấy số trang dựa trên số bản ghi trả về theo điều kiện của phương thức layDSHocVienTheoMaLop
        public function laySoBanGhiTheoMaLop($ma_lop, $search_conditions = []){
            $params = [":ma_lop"=>$ma_lop];
            $where_clauses = ""; 
            if(!empty($search_conditions)){
                foreach($search_conditions as $index=>$condition){
                    if(count($condition) == 3){ //chỉ thực hiện khi có đủ 3 tham số
                        $ten_cot = $condition[0];
                        $toan_tu = $condition[1];
                        $gia_tri = $condition[2];
                        if($toan_tu === 'LIKE') {
                            $gia_tri = "%$gia_tri%";
                        }
                        $placeholder = ":" . $ten_cot . "_" . $index; //thêm index cho trường hợp 1 cột áp nhiều điều kiện, ví dụ giá từ -> đến
                        $placeholder = str_replace(".","_",$placeholder); //nếu cột có dấu chấm thì thay dấu . thành _
                        $where_clauses = $where_clauses . " AND {$ten_cot} {$toan_tu} {$placeholder}";
                        $params[$placeholder] = $gia_tri;
                    }
                }
            }
        
            $sql = "SELECT COUNT(ctlh.Malop) as soluong FROM chitietlophoc ctlh 
            LEFT JOIN nguoidung hv ON ctlh.Mahocvien = hv.Manguoidung WHERE Malop = :ma_lop ";
            $sql = $sql . $where_clauses . ";";
            // echo $sql;
            $this->data = $this->query($sql, $params, true)->fetch();
            return $this->data['soluong'];
        }
        public function kiemTraHocVienCoTrongLop($ma_lop, $ma_hoc_vien){
            $sql = "SELECT * FROM {$this->table} WHERE Malop = :ma_lop AND Mahocvien = :ma_hoc_vien";
            $this->data = $this->query($sql, [":ma_lop"=>$ma_lop, ":ma_hoc_vien"=>$ma_hoc_vien], true)->fetch();
            return $this->data;
        }
    }
