<?php
    class CauHoiModel extends Model{
        private $table = "cauhoi";
        private $data;
        public function layDSCauHoi(){
            $sql = "SELECT * FROM `cauhoi`;";
            $this->data = $this->query($sql, [], true)->fetchAll();
            return $this->data;
        }
    }
