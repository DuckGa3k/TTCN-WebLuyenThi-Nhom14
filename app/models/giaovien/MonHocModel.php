<?php
    class MonHocModel extends Model{
        private $table = "monhoc";
        private $data;
        public function layDSMonHoc(){
            $sql = "SELECT * FROM {$this->table};";
            $this->data = $this->query($sql, [], true)->fetchAll();
            return $this->data;
        }
        public function layMonHocTheoMa($ma_mon_hoc){
            $sql = "SELECT Tenmonhoc FROM {$this->table} WHERE Mamonhoc = :ma_mon_hoc";
            $this->data = $this->query($sql, [":ma_mon_hoc"=>$ma_mon_hoc], true)->fetch();
            return $this->data; 
        }
    }
