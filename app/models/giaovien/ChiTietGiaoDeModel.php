<?php
    class ChiTietGiaoDeModel extends Model{
        private $table = "chitietgiaode";
        private $data;
        public function themChiTietGiaoDe($ma_lop, $ma_de_thi){
            $sql = "INSERT INTO {$this->table}(Malop, Madethi) VALUES(:ma_lop, :ma_de_thi);";
            $this->data = $this->query($sql, [":ma_lop"=>$ma_lop, ":ma_de_thi"=>$ma_de_thi], false);
            return $this->data;
        }
    }
