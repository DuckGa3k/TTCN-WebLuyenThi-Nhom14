<?php
    class CauHoiModel extends Model{
        private $table = "cauhoi";
        private $data;
        public function layDSCauHoi($so_ban_ghi_moi_trang = 10, $trang = 1, $search_conditions = []){
            // echo "<pre>"; print_r($search_conditions); echo "</pre>";
            $sql = "SELECT ch.Macauhoi, ch.Noidung, ch.Hinhanh, ch.Dokho, ch.Dangcauhoi, ch.Trangthai,
            cd.Tenchuyende as Chuyende, mh.Mamonhoc, mh.Tenmonhoc as Monhoc, 
            nd.Hoten as Giaovienbiensoan FROM {$this->table} ch 
            LEFT JOIN Nguoidung nd ON ch.Magiaovien = nd.Manguoidung 
            LEFT JOIN Chuyende cd ON cd.Machuyende = ch.Machuyende 
            LEFT JOIN Monhoc mh ON cd.Mamonhoc = mh.Mamonhoc WHERE 1=1";   
            $filter = $this->filterBuilder($search_conditions);
            // echo "<pre>"; print_r($filter); echo "</pre>";
            $sql = $sql . $filter['where_clauses'];
            $params = $filter['params'];
            $sql = $sql . " ORDER BY ch.Macauhoi DESC LIMIT {$so_ban_ghi_moi_trang} OFFSET " . $so_ban_ghi_moi_trang*($trang-1) . ";";
            // echo "<pre>" . $sql . "</pre>";
            $this->data = $this->query($sql, $params, true)->fetchAll();
            return $this->data;
        }
        public function kiemTraGiaoVienCoBienSoanCauHoi($ma_cau_hoi, $ma_giao_vien){
            $sql = "SELECT Macauhoi FROM {$this->table} WHERE Macauhoi = :ma_cau_hoi AND Magiaovien = :ma_giao_vien;";
            $this->data = $this->query($sql, [":ma_cau_hoi"=>$ma_cau_hoi, ":ma_giao_vien"=>$ma_giao_vien], true)->fetch();
            return $this->data;
        }
        public function kiemTraCauHoiCoPhaiBanNhap($ma_cau_hoi){
            $sql = "SELECT Macauhoi FROM {$this->table} WHERE Macauhoi = :ma_cau_hoi AND Trangthai = :trang_thai";
            $this->data = $this->query($sql, [":ma_cau_hoi"=>$ma_cau_hoi, ":trang_thai"=>"Bản nháp"], true)->fetch();
            return $this->data;
        }
        public function laySoBanGhi($search_conditions = []){
            // echo "<pre>"; print_r($search_conditions); echo "</pre>";
            $sql = "SELECT COUNT(ch.Macauhoi) as soluong FROM {$this->table} ch 
            LEFT JOIN Nguoidung nd ON ch.Magiaovien = nd.Manguoidung 
            LEFT JOIN Chuyende cd ON cd.Machuyende = ch.Machuyende 
            LEFT JOIN Monhoc mh ON cd.Mamonhoc = mh.Mamonhoc WHERE 1=1";
            $filter = $this->filterBuilder($search_conditions);
            // echo "<pre>"; print_r($filter); echo "</pre>";
            $sql = $sql . $filter['where_clauses'];
            // echo "<pre>" . $sql . "</pre>";
            $params = $filter['params'];
            $sql = $sql . " ORDER BY ch.Macauhoi DESC;";
            $this->data = $this->query($sql, $params, true)->fetch();
            return $this->data['soluong'];
        }
        //Trả về mảng chứa where_clauses để gán vào chuỗi sql và params chứa các placeholder
        private function filterBuilder($search_conditions = []){
            $params = [];
            $where_clauses = "";
            //danh sách các cột được phép cho vào điều kiện truy vấn
            $allowed_column = ["ch.Noidung", "mh.Mamonhoc", "ch.Machuyende", "ch.Trangthai", "ch.Magiaovien", "ch.Dokho", "ch.Dangcauhoi"]; 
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
        public function layChiTietCauHoi($ma_cau_hoi){
            $sql = "SELECT ch.Macauhoi, ch.Noidung, ch.Hinhanh, ch.Dokho, ch.Dangcauhoi, ch.Loigiai, ch.HinhanhLoigiai, ch.Trangthai, ch.Machuyende, 
            cd.Tenchuyende as Chuyende, mh.Mamonhoc, mh.Tenmonhoc as Monhoc, 
            nd.Hoten as Giaovienbiensoan FROM {$this->table} ch 
            LEFT JOIN Nguoidung nd ON ch.Magiaovien = nd.Manguoidung 
            LEFT JOIN Chuyende cd ON cd.Machuyende = ch.Machuyende 
            LEFT JOIN Monhoc mh ON cd.Mamonhoc = mh.Mamonhoc WHERE ch.Macauhoi = :ma_cau_hoi";
            $this->data = $this->query($sql, [":ma_cau_hoi"=>$ma_cau_hoi], true)->fetch();
            return $this->data;
        }
        public function themCauHoi($data){
            $sql = "INSERT INTO {$this->table}(Noidung, Dokho, Dangcauhoi, Loigiai, Trangthai, Magiaovien, Machuyende) VALUES(:noi_dung_cau_hoi, :do_kho, :dang_cau_hoi, :loi_giai, :trang_thai, :ma_giao_vien, :ma_chuyen_de);";
            $this->data = $this->query($sql, 
            [":noi_dung_cau_hoi"=>$data['noi_dung_cau_hoi'],
            ":do_kho"=>$data['do_kho'],
            ":dang_cau_hoi"=>$data['dang_cau_hoi'],
            ":loi_giai"=>$data['loi_giai'],
            ":trang_thai"=>$data['trang_thai'],
            ":ma_giao_vien"=>$data['ma_giao_vien'],
            ":ma_chuyen_de"=>$data['ma_chuyen_de']], 
            false);
            return ["success"=> $this->data, "ma_cau_hoi"=>$this->lastInsertId()];
        }
        public function capNhatCauHoi($data, $ma_cau_hoi){
            //$data có dạng ['column'=>value]
            $allowed_column = ["Noidung", "Hinhanh", "Dokho", "Loigiai", "HinhanhLoigiai", "Trangthai", "Magiaovien", "Machuyende"]; 
            $fields = [];
            $params[':ma_cau_hoi'] = $ma_cau_hoi;
            foreach($data as $column=>$value){
                if(in_array($column, $allowed_column)){
                    $placeholder = ":" . $column;
                    $fields[] =  $column . "=" . $placeholder; //Tạo mảng có dạng ["Noidung=:Noidung", "Hinhanh=:Hinhanh"]
                    $params[$placeholder] = $value;
                }
            }
            $fieldString = implode(",", $fields); //lấy các chuỗi trong mảng ghép lại, ngăn cách bởi dấu ,
            $sql = "UPDATE {$this->table} SET " . $fieldString . " WHERE Macauhoi = :ma_cau_hoi";
            $this->data = $this->query($sql, $params, false);
            return $this->data;
        }
        public function layDangCauHoiTheoMa($ma_cau_hoi){
            $sql = "SELECT Dangcauhoi FROM {$this->table} WHERE Macauhoi = :ma_cau_hoi;";
            $this->data = $this->query($sql, [":ma_cau_hoi"=>$ma_cau_hoi], true)->fetch();
            return $this->data['Dangcauhoi'];
        }
        public function xoaCauHoi($ma_cau_hoi){
            $sql = "DELETE FROM {$this->table} WHERE Macauhoi = :ma_cau_hoi";
            $this->data = $this->query($sql, [":ma_cau_hoi"=>$ma_cau_hoi], false);
            return $this->data;
        }
        public function layDuongDanAnhCauHoiTheoMa($ma_cau_hoi){
            $sql = "SELECT Hinhanh FROM {$this->table} WHERE Macauhoi = :ma_cau_hoi";
            $this->data = $this->query($sql, [":ma_cau_hoi"=>$ma_cau_hoi], true)->fetch();
            return $this->data['Hinhanh'];
        }
        public function layDuongDanAnhLoiGiaiTheoMa($ma_cau_hoi){
            $sql = "SELECT HinhanhLoigiai FROM {$this->table} WHERE Macauhoi = :ma_cau_hoi";
            $this->data = $this->query($sql, [":ma_cau_hoi"=>$ma_cau_hoi], true)->fetch();
            return $this->data['HinhanhLoigiai'];
        }
    }
