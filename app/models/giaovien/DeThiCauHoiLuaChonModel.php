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
    }
