<?php
    class LopHocModel extends Model{
        private $table = "lophoc";
        private $data;
        //Lấy danh sách thông tin lớp học kèm theo tên môn học lớp đó dạy
        public function layDSLopHoc(){
            $sql = "SELECT *, mh.Tenmonhoc FROM {$this->table} lh LEFT JOIN monhoc mh ON lh.Mamonhoc = mh.Mamonhoc;";
            $this->data = $this->query($sql, [], true)->fetchAll();
            return $this->data;
        }
        public function layLopHocTheoMa($ma_lop){
            $sql = "SELECT * FROM {$this->table} WHERE Malop = :ma_lop;";
            $this->data = $this->query($sql, [":ma_lop"=>$ma_lop], true)->fetch();
            return $this->data;
        }
        public function layDSLopTheoMonHoc($ma_mon_hoc){
            $sql = "SELECT * FROM {$this->table} WHERE Mamonhoc = :ma_mon_hoc;";
            $this->data = $this->query($sql, [":ma_mon_hoc"=>$ma_mon_hoc], true)->fetchAll();
            return $this->data;
        }
    }
