<?php
    class ChiTietGiaoDeModel extends Model{
        private $table = "chitietgiaode";
        private $data;
        public function themChiTietGiaoDe($ma_lop, $ma_de_thi){
            $sql = "INSERT INTO {$this->table}(Malop, Madethi) VALUES(:ma_lop, :ma_de_thi);";
            $this->data = $this->query($sql, [":ma_lop"=>$ma_lop, ":ma_de_thi"=>$ma_de_thi], false);
            return $this->data;
        }
        public function layChiTietGiaoDe($ma_de_thi){
            $sql = "SELECT * FROM {$this->table} WHERE Madethi = :ma_de_thi";
            $this->data = $this->query($sql, [":ma_de_thi"=>$ma_de_thi], true)->fetchAll();
            return $this->data;
        }
        public function xoaGiaoDe($ma_de_thi){
            $sql = "DELETE FROM {$this->table} WHERE Madethi = :ma_de_thi;";
            $this->data = $this->query($sql, [":ma_de_thi"=>$ma_de_thi], false);
            return $this->data;
        }
        public function layTenLopDuocGiaoDe($ma_de_thi){
            $sql = "SELECT lh.Tenlop FROM {$this->table} ctgd LEFT JOIN Lophoc lh ON ctgd.Malop = lh.Malop WHERE ctgd.Madethi = :ma_de_thi";
            $this->data = $this->query($sql, [":ma_de_thi"=>$ma_de_thi], true)->fetchAll();
            return $this->data;
        }
    }
