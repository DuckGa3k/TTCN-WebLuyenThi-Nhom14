<?php
    class DeThiCauHoiLuaChonModel extends Model{
        private $table = "dethi_cauhoi_luachon";
        private $data;
        public function themDeThiCauHoiLuaChon($data){
            $sql = "INSERT INTO {$this->table}(Noidung, Ladapandung, Thutu, Madethi_cauhoi) 
            VALUES(:noi_dung, :la_dap_an_dung, :thu_tu, :madethi_cau_hoi);"; 
            $this->data = $this->query($sql, 
            [":noi_dung"=>$data['noi_dung'],
            ":la_dap_an_dung"=>$data['la_dap_an_dung'],
            ":thu_tu"=>$data['thu_tu'],
            ":madethi_cau_hoi"=>$data['madethi_cau_hoi']],
            false);
            return $this->data;
        }
        public function layLuaChonTheoMaDeThiCauHoi($madethi_cauhoi){
            $sql = "SELECT Madethi_cauhoi_luachon, Noidung, Ladapandung FROM {$this->table} WHERE Madethi_cauhoi = :madethi_cauhoi ORDER BY Thutu ASC";
            $this->data = $this->query($sql, [":madethi_cauhoi"=>$madethi_cauhoi], true)->fetchAll();
            return $this->data;
        }
        public function xoaDeThiCauHoiLuaChon($madethi_cau_hoi){ //xóa toàn bộ lựa chọn đi cùng đề thi câu hỏi
            $sql = "DELETE FROM {$this->table} WHERE Madethi_cauhoi = :madethi_cau_hoi";
            $this->data = $this->query($sql, [":madethi_cau_hoi"=>$madethi_cau_hoi], false);
            return $this->data;
        }
    }
