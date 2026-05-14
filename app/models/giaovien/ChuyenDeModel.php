<?php
    class ChuyenDeModel extends Model{
        private $table = "chuyende";
        private $data;
        public function layChuyenDeTheoMa($ma_chuyen_de){
            $sql = "SELECT Tenchuyende FROM {$this->table} WHERE Machuyende = :ma_chuyen_de";
            $this->data = $this->query($sql, [":ma_chuyen_de"=>$ma_chuyen_de], true)->fetch();
            return $this->data; 
        }
        public function layDSChuyenDe(){
            $sql = "SELECT * FROM {$this->table};";
            $this->data = $this->query($sql, [], true)->fetchAll();
            return $this->data;
        }
        public function layDSChuyenDeCungMonHoc(){
            $sql = "SELECT cd.*, mh.Tenmonhoc FROM {$this->table} cd LEFT JOIN Monhoc mh ON cd.Mamonhoc = mh.Mamonhoc;";
            $this->data = $this->query($sql, [], true)->fetchAll();
            return $this->data;
        }
        public function layDSChuyenDeTheoMonHoc($ma_mon_hoc){
            $sql = "SELECT * FROM {$this->table} WHERE Mamonhoc = :ma_mon_hoc;";
            $this->data = $this->query($sql, [":ma_mon_hoc"=>$ma_mon_hoc], true)->fetchAll();
            return $this->data;
        }
    }