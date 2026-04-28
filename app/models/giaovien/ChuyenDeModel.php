<?php
    class ChuyenDeModel extends Model{
        private $table = "chuyende";
        private $data;
        public function layChuyenDeTheoMa($ma_chuyen_de){
            $sql = "SELECT Tenchuyende FROM {$this->table} WHERE Machuyende = :ma_chuyen_de";
            $this->data = $this->query($sql, [":ma_chuyen_de"=>$ma_chuyen_de], true)->fetch();
            return $this->data; 
        }
    }