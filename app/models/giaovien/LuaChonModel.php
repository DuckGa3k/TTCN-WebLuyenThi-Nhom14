<?php
    class LuaChonModel extends Model{
        private $table = "luachon";
        private $data;
        public function layLuaChonTheoMaCauHoi($ma_cau_hoi){
            $sql = "SELECT Noidung, Ladapandung FROM {$this->table} WHERE macauhoi = :ma_cau_hoi ORDER BY Thutu ASC";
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
    }
