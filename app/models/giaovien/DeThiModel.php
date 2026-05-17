<?php
    class DeThiModel extends Model{
        private $table = "dethi";
        private $data;
        public function layDSDeThi(){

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
            $sql = "INSERT INTO Tendethi, Dokho, ";
        }
    }
