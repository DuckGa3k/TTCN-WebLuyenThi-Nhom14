<?php
    class NguoiDungModel extends Model{
        private $table = "nguoidung";
        private $data;
        public function layTenGiaoVienTheoMa($ma_giao_vien){
            $vai_tro="Giáo viên";
            $sql = "SELECT Hoten FROM {$this->table} WHERE Manguoidung = :ma_nguoi_dung AND Vaitro = :vai_tro;";
            $this->data = $this->query($sql, [":ma_nguoi_dung"=>$ma_giao_vien, ":vai_tro"=>$vai_tro], true)->fetch();
            return $this->data;
        }
        public function layGiaoVienTheoMa($ma_giao_vien){
            $vai_tro="Giáo viên";
            $sql = "SELECT Hoten, GioiTinh, Email, SDT, Ngaysinh, Trangthai, Ngaytao FROM {$this->table} 
            WHERE Manguoidung = :ma_nguoi_dung AND Vaitro = :vai_tro;";
            $this->data = $this->query($sql, [":ma_nguoi_dung"=>$ma_giao_vien, ":vai_tro"=>$vai_tro], true)->fetch();
            return $this->data;
        }
    }
