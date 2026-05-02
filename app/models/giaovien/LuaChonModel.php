<?php
    class LuaChonModel extends Model{
        private $table = "luachon";
        private $data;
        public function layLuaChonTheoMaCauHoi($ma_cau_hoi){
            $sql = "SELECT Noidung, Hinhanh, Ladapandung FROM {$this->table} WHERE macauhoi = :ma_cau_hoi ORDER BY Thutu ASC";
            $this->data = $this->query($sql, [":ma_cau_hoi"=>$ma_cau_hoi], true)->fetchAll();
            return $this->data;
        }
    }
