<?php
    class MonHocModel extends Model{
        private $table = "monhoc";
        private $data;
        public function layDSMonHoc(){
            $sql = "SELECT * FROM {$this->table};";
            $this->data = $this->query($sql, [], true)->fetchAll();
            return $this->data;
        }
    }
