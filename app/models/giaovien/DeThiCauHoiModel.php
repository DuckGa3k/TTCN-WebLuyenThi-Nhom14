<?php
    class DeThiCauHoiModel extends Model{
        private $table = "dethi_cauhoi";
        private $data;
        public function layChiTietDeThiCauHoiTheoMaDeThi($ma_de_thi){
            $sql = "SELECT dtch.Madethicauhoi, dtch.Noidung, dtch.HinhAnh, dtch.Dokho, dtch.Dangcauhoi,  dtch.Sodiem, dtch.Loigiai, dtch.HinhanhLoigiai,
            dtch.Macauhoi, dtch.Machuyende, cd.Tenchuyende as Chuyende FROM {$this->table} dtch  
            LEFT JOIN Chuyende cd ON cd.Machuyende = dtch.Machuyende WHERE dtch.Madethi = :ma_de_thi ORDER BY dtch.Thutucau ASC";
            $this->data = $this->query($sql, [":ma_de_thi"=>$ma_de_thi], true)->fetchAll();
            return $this->data;
        }
        public function themDeThiCauHoi($data){
            $sql = "INSERT INTO {$this->table}(Noidung, Dokho, Dangcauhoi, Thutucau, Sodiem, Loigiai, Macauhoi, Madethi, Machuyende) 
            VALUES(:noi_dung_cau_hoi, :do_kho, :dang_cau_hoi, :thu_tu_cau, :so_diem, :loi_giai, :ma_cau_hoi, :ma_de_thi, :ma_chuyen_de);";
            $this->data = $this->query($sql, 
            [":noi_dung_cau_hoi"=>$data['noi_dung_cau_hoi'],
            ":do_kho"=>$data['do_kho'],
            ":dang_cau_hoi"=>$data['dang_cau_hoi'],
            ":thu_tu_cau"=>$data['thu_tu_cau'],
            ":so_diem"=>$data['so_diem'],
            ":loi_giai"=>$data['loi_giai'],
            ":ma_cau_hoi"=>$data['ma_cau_hoi'],
            ":ma_de_thi"=>$data['ma_de_thi'],
            ":ma_chuyen_de"=>$data['ma_chuyen_de']], 
            false);
            return ["success"=> $this->data, "madethi_cauhoi"=>$this->lastInsertId()];
        }
        public function capNhatDeThiCauHoi($data, $madethi_cau_hoi){
            //$data có dạng ['column'=>value]
            $allowed_column = ["Noidung", "HinhAnh", "Dokho", "Thutucau", "Sodiem", "Loigiai", "HinhanhLoigiai", "Machuyende"]; 
            $fields = [];
            $params[':madethi_cauhoi'] = $madethi_cau_hoi;
            foreach($data as $column=>$value){
                if(in_array($column, $allowed_column)){
                    $placeholder = ":" . $column;
                    $fields[] =  $column . "=" . $placeholder; //Tạo mảng có dạng ["Noidung=:Noidung", "Hinhanh=:Hinhanh"]
                    $params[$placeholder] = $value;
                }
            }
            $fieldString = implode(",", $fields); //lấy các chuỗi trong mảng ghép lại, ngăn cách bởi dấu ,
            $sql = "UPDATE {$this->table} SET " . $fieldString . " WHERE Madethicauhoi = :madethi_cauhoi";
            $this->data = $this->query($sql, $params, false);
            return $this->data;
        }
        public function thongKeChuyenDe($ma_de_thi){
            //Thống kế các chuyên đề của câu hỏi trong đề thi và số lượng câu 
            $sql = "SELECT cd.Tenchuyende, COUNT(dtch.Machuyende) as Soluong FROM {$this->table} dtch 
            LEFT JOIN chuyende cd ON dtch.Machuyende = cd.Machuyende  WHERE Madethi = :ma_de_thi  
            GROUP BY cd.Machuyende, cd.Tenchuyende;";
            $this->data = $this->query($sql, [":ma_de_thi"=>$ma_de_thi], true)->fetchAll();
            return $this->data;
        }   
        public function thongKeDoKho($ma_de_thi){
            //Thống kế các chuyên đề của câu hỏi trong đề thi và số lượng câu 
            $sql = "SELECT Dokho, COUNT(Dokho) as Soluong FROM {$this->table} WHERE Madethi = :ma_de_thi GROUP BY Dokho";
            $this->data = $this->query($sql, [":ma_de_thi"=>$ma_de_thi], true)->fetchAll();
            return $this->data;
        }   
        public function layMaDeThiCauHoiLonNhatTrongDe($ma_de_thi){
            $sql = "SELECT MAX(Madethicauhoi) as malonnhat FROM {$this->table} WHERE Madethi = :ma_de_thi;";
            $this->data = $this->query($sql, [":ma_de_thi"=>$ma_de_thi], true)->fetch();
            return $this->data['malonnhat'];
        }

        public function xoaDeThiCauHoi($madethi_cau_hoi){
            $sql = "DELETE FROM {$this->table} WHERE Madethicauhoi = :madethi_cau_hoi";
            $this->data = $this->query($sql, [":madethi_cau_hoi"=>$madethi_cau_hoi], false);
            return $this->data;
        }
        public function layCacMaDeThiCauHoiTrongDe($ma_de_thi){
            $sql = "SELECT Madethicauhoi, HinhAnh, HinhanhLoigiai FROM {$this->table} WHERE Madethi = :ma_de_thi";
            $this->data = $this->query($sql, [":ma_de_thi"=>$ma_de_thi], true)->fetchAll();
            return $this->data;
        }
        public function layDeThiCauHoi($madethi_cau_hoi){
            $sql = "SELECT * FROM {$this->table} WHERE Madethicauhoi = :madethi_cau_hoi";
            $this->data = $this->query($sql, [":madethi_cau_hoi"=>$madethi_cau_hoi], true)->fetch();
            return $this->data;
        }
    }
