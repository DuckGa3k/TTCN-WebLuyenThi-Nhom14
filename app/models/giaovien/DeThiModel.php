<?php
    class DeThiModel extends Model{
        private $table = "dethi";
        private $data;
        public function layDSDeThi($so_ban_ghi_moi_trang = 10, $trang = 1, $search_conditions = []){
            // echo "<pre>"; print_r($search_conditions); echo "</pre>";
            $sql = "SELECT dt.Madethi, dt.Tendethi, dt.Dokho, dt.Thoigianlam, 
            dt.Thoigianbatdau, dt.Thoigianketthuc, dt.Ngaytao, dt.Trangthai,  
            mh.Mamonhoc, mh.Tenmonhoc as Monhoc, 
            nd.Hoten as Giaovienbiensoan FROM {$this->table} dt 
            LEFT JOIN Nguoidung nd ON dt.Magiaovien = nd.Manguoidung 
            LEFT JOIN Monhoc mh ON dt.Mamonhoc = mh.Mamonhoc WHERE 1=1";   
            $filter = $this->filterBuilder($search_conditions);
            // echo "<pre>"; print_r($filter); echo "</pre>";
            $sql = $sql . $filter['where_clauses'];
            $params = $filter['params'];
            $sql = $sql . " ORDER BY dt.Ngaytao DESC LIMIT {$so_ban_ghi_moi_trang} OFFSET " . $so_ban_ghi_moi_trang*($trang-1) . ";";
            // echo "<pre>" . $sql . "</pre>";
            $this->data = $this->query($sql, $params, true)->fetchAll();
            return $this->data;
        }
        public function layDeThiTheoMa($ma_de_thi){
            $sql = "SELECT dt.Madethi, dt.Tendethi, dt.Dokho, dt.Thoigianlam, 
            dt.Thoigianbatdau, dt.Thoigianketthuc, dt.Ngaytao, dt.Trangthai, dt.Magiaovien, 
            mh.Mamonhoc, mh.Tenmonhoc as Monhoc, 
            nd.Hoten as Giaovienbiensoan FROM {$this->table} dt 
            LEFT JOIN Nguoidung nd ON dt.Magiaovien = nd.Manguoidung 
            LEFT JOIN Monhoc mh ON dt.Mamonhoc = mh.Mamonhoc WHERE dt.Madethi = :ma_de_thi";
            $this->data = $this->query($sql, [":ma_de_thi"=>$ma_de_thi], true)->fetch();
            return $this->data;
        }
        public function laySoBanGhi($search_conditions = []){
            // echo "<pre>"; print_r($search_conditions); echo "</pre>";
            $sql = "SELECT COUNT(dt.Madethi) as soluong FROM {$this->table} dt 
            LEFT JOIN Nguoidung nd ON dt.Magiaovien = nd.Manguoidung 
            LEFT JOIN Monhoc mh ON dt.Mamonhoc = mh.Mamonhoc WHERE 1=1";
            $filter = $this->filterBuilder($search_conditions);
            // echo "<pre>"; print_r($filter); echo "</pre>";
            $sql = $sql . $filter['where_clauses'];
            // echo "<pre>" . $sql . "</pre>";
            $params = $filter['params'];
            $this->data = $this->query($sql, $params, true)->fetch();
            return $this->data['soluong'];
        }
        //Trả về mảng chứa where_clauses để gán vào chuỗi sql và params chứa các placeholder
        private function filterBuilder($search_conditions = []){
            $params = [];
            $where_clauses = "";
            //danh sách các cột được phép cho vào điều kiện truy vấn
            $allowed_column = ["dt.Tendethi", "dt.Dokho", "mh.Mamonhoc", "dt.Magiaovien", "dt.Trangthai"]; 
            if(!empty($search_conditions)){
                foreach($search_conditions as $index=>$condition){
                    if(count($condition) !== 3){
                        break;
                    }
                    //nếu cột truyền vào ko thuộc mảng các cột cho phép thì dừng
                    if(!in_array($condition[0], $allowed_column)){
                        break;
                    }
                    $ten_cot = $condition[0];
                    $toan_tu = $condition[1];
                    $gia_tri = $condition[2];
                    if($toan_tu === 'IN' && is_array($gia_tri)){
                        $inPlaceholderArray = []; //mảng chứa các placeholder cho các giá trị con
                        foreach($gia_tri as $index1=>$gia_tri_con){
                            $placeholder = ":" . $ten_cot . "_" . $index . "_" . $index1; //thêm index cho trường hợp 1 cột áp nhiều điều kiện, ví dụ giá từ -> đến
                            $placeholder = str_replace(".","_",$placeholder); //nếu cột có dấu chấm thì thay dấu . thành _
                            $inPlaceholderArray[] = $placeholder; 
                            $params[$placeholder] = $gia_tri_con; //thêm luôn placeholder=>value vào params
                        }
                        $inPlaceholderString = implode(", ",$inPlaceholderArray); //tạo chuỗi các placeholder ngăn cách bởi dấu ',', ví dụ: :ch_Dokho_0, ch_Dokho_1,...
                        $where_clauses = $where_clauses . " AND {$ten_cot} IN ({$inPlaceholderString})";
                        continue; //tiếp tục vòng lặp vì đoạn mã if này đã thực hiện đầy đủ việc thêm vào params và where_clauses 
                    }
                    if($toan_tu === 'LIKE') {
                        $gia_tri = "%$gia_tri%";
                    }
                    $placeholder = ":" . $ten_cot . "_" . $index;
                    $placeholder = str_replace(".","_",$placeholder);
                    $where_clauses = $where_clauses . " AND {$ten_cot} {$toan_tu} {$placeholder}";
                    $params[$placeholder] = $gia_tri;
                }
            }
            return ["where_clauses"=>$where_clauses, "params"=>$params];
        }
        public function tenDeThiDaTonTai($ten_de_thi){
            $sql = "SELECT Madethi FROM {$this->table} WHERE Tendethi = :ten_de_thi";
            $this->data = $this->query($sql, [":ten_de_thi"=>$ten_de_thi], true)->fetch();
            return $this->data;
        }
        public function tenDeThiDaTonTaiVaKhacMaDeThi($ma_de_thi, $ten_de_thi){
            $sql = "SELECT Madethi FROM {$this->table} WHERE Madethi != :ma_de_thi AND Tendethi = :ten_de_thi";
            $this->data = $this->query($sql, [":ma_de_thi"=>$ma_de_thi, ":ten_de_thi"=>$ten_de_thi], true)->fetch();
            return $this->data;
        }
        public function themDeThi($data){
            date_default_timezone_set('Asia/Ho_Chi_Minh');
            $sql = "INSERT INTO {$this->table}(Tendethi, Dokho, Thoigianlam, Thoigianbatdau, Thoigianketthuc, Ngaytao, Trangthai, Magiaovien, Mamonhoc) 
            VALUES(:ten_de_thi, :do_kho_de_thi, :thoi_gian_lam, :thoi_han_bat_dau, :thoi_han_ket_thuc, :ngay_tao, :trang_thai, :ma_giao_vien, :ma_mon_hoc);";
            $this->data = $this->query($sql, 
            [":ten_de_thi"=>$data['ten_de_thi'], 
            ":do_kho_de_thi"=>$data['do_kho_de_thi'],
            ":thoi_gian_lam"=>$data['thoi_gian_lam'],
            ":thoi_han_bat_dau"=>$data['thoi_han_bat_dau'],
            ":thoi_han_ket_thuc"=>$data['thoi_han_ket_thuc'],
            ":ngay_tao"=>date('Y-m-d H:i:s'),
            ":trang_thai"=>"Bản nháp",
            ":ma_giao_vien"=>$data['ma_giao_vien'],
            ":ma_mon_hoc"=>$data['ma_mon_hoc']
            ], false);
            return ["status"=>$this->data, "ma_de_thi"=>$this->lastInsertId()];
        }

        public function capNhatDeThi($data){
            //$data có dạng ['column'=>value]
            $allowed_column = ["Tendethi", "Dokho", "Thoigianlam", "Thoigianbatdau", "Thoigianketthuc", "Trangthai"]; 
            $fields = [];
            $params[':ma_de_thi'] = $data['Madethi'];
            foreach($data as $column=>$value){
                if(in_array($column, $allowed_column)){
                    $placeholder = ":" . $column;
                    $fields[] =  $column . "=" . $placeholder; //Tạo mảng có dạng ["Noidung=:Noidung", "Hinhanh=:Hinhanh"]
                    $params[$placeholder] = $value;
                }
            }
            $fieldString = implode(",", $fields); //lấy các chuỗi trong mảng ghép lại, ngăn cách bởi dấu ,
            $sql = "UPDATE {$this->table} SET " . $fieldString . " WHERE Madethi = :ma_de_thi";
            $this->data = $this->query($sql, $params, false);
            return $this->data;
        }   
        public function kiemTraGiaoVienCoBienSoanDeThi($ma_de_thi, $ma_giao_vien){
            $sql = "SELECT Madethi FROM {$this->table} WHERE Magiaovien = :ma_giao_vien AND Madethi = :ma_de_thi";
            $this->data = $this->query($sql, [":ma_giao_vien"=>$ma_giao_vien, ":ma_de_thi"=>$ma_de_thi], true)->fetch();
            return $this->data;
        }
        public function kiemTraDeThiCoPhaiBanNhap($ma_de_thi){
            $sql = "SELECT Madethi FROM {$this->table} WHERE Trangthai = :trang_thai AND Madethi = :ma_de_thi";
            $this->data = $this->query($sql, [":trang_thai"=>"Bản nháp", ":ma_de_thi"=>$ma_de_thi], true)->fetch();
            return $this->data;
        }
        public function xoaDeThi($ma_de_thi){
            $sql = "DELETE FROM {$this->table} WHERE Madethi = :ma_de_thi";
            $this->data = $this->query($sql, [":ma_de_thi"=>$ma_de_thi], false);
            return $this->data;
        }
    }
