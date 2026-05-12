<?php
    class LuaChonModel extends Model{
        private $table = "luachon";
        private $data;
        public function layLuaChonTheoMaCauHoi($ma_cau_hoi){
            $sql = "SELECT Maluachon, Noidung, Ladapandung FROM {$this->table} WHERE macauhoi = :ma_cau_hoi ORDER BY Thutu ASC";
            $this->data = $this->query($sql, [":ma_cau_hoi"=>$ma_cau_hoi], true)->fetchAll();
            return $this->data;
        }
        public function themLuaChon($data){
            $sql = "INSERT INTO {$this->table}(Noidung, Ladapandung, Thutu, Macauhoi) 
            VALUES(:noi_dung, :la_dap_an_dung, :thu_tu, :ma_cau_hoi);"; 
            $this->data = $this->query($sql, 
            [":noi_dung"=>$data['noi_dung'],
            ":la_dap_an_dung"=>$data['la_dap_an_dung'],
            ":thu_tu"=>$data['thu_tu'],
            ":ma_cau_hoi"=>$data['ma_cau_hoi']],
            false);
            return $this->data;
        }
        public function capnhatLuaChon($data, $ma_lua_chon, $ma_cau_hoi){
            //$data có dạng ['column'=>value]
            $allowed_column = ["Noidung", "Ladapandung"]; 
            $fields = [];
            //Dùng cả mã câu hỏi và mã lựa chọn để đảm bảo cập nhật chính xác
            $params[':ma_lua_chon'] = $ma_lua_chon;
            $params[':ma_cau_hoi'] = $ma_cau_hoi;
            foreach($data as $column=>$value){
                if(in_array($column, $allowed_column)){
                    $placeholder = ":" . $column;
                    $fields[] =  $column . "=" . $placeholder; //Tạo mảng có dạng ["Noidung=:Noidung", "Hinhanh=:Hinhanh"]
                    $params[$placeholder] = $value;
                }
            }
            $fieldString = implode(",", $fields); //lấy các chuỗi trong mảng ghép lại, ngăn cách bởi dấu ,
            $sql = "UPDATE {$this->table} SET " . $fieldString . " WHERE Maluachon = :ma_lua_chon AND Macauhoi = :ma_cau_hoi";
            $this->data = $this->query($sql, $params, false);
            return $this->data;
        }
        public function capnhatLuaChonDienDapAn($noi_dung, $ma_cau_hoi){
            $sql = "UPDATE {$this->table} SET Noidung = :noi_dung WHERE Macauhoi = :ma_cau_hoi";
            $this->data = $this->query($sql, [":noi_dung"=>$noi_dung, ":ma_cau_hoi"=>$ma_cau_hoi], false);
            return $this->data;
        }
        public function xoaLuaChonTheoMaCauHoi($ma_cau_hoi){
            $sql = "DELETE FROM {$this->table} WHERE Macauhoi = :ma_cau_hoi";
            $this->data = $this->query($sql, [":ma_cau_hoi"=>$ma_cau_hoi], false);
            return $this->data;
        }
    }
