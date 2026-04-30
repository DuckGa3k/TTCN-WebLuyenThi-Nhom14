<?php
    class ChiTietLopHocModel extends Model{
        private $table = "chitietlophoc";
        private $data;
        public function laySoHocVienTheoMaLop($ma_lop){
            $sql = "SELECT COUNT(*) as soluong FROM {$this->table} WHERE Malop = :ma_lop;";
            $this->data = $this->query($sql, [":ma_lop"=>$ma_lop], true)->fetch();
            return $this->data['soluong'];
        }
        public function layDSHocVienTheoMaLop($ma_lop, $so_ban_ghi_moi_trang = 5, $trang = 1){
            $sql = "SELECT hv.Hoten, hv.Gioitinh, hv.Email, hv.SDT, hv.Ngaysinh, ctlh.Ngaythamgia, hv.Trangthai FROM chitietlophoc ctlh 
            LEFT JOIN nguoidung hv ON ctlh.Mahocvien = hv.Manguoidung WHERE ctlh.Malop = :ma_lop 
            LIMIT {$so_ban_ghi_moi_trang} OFFSET " .  $so_ban_ghi_moi_trang * ($trang-1) . ";";
            // echo $sql;
            $this->data = $this->query($sql, [":ma_lop"=>$ma_lop], true)->fetchAll();
            return $this->data;
        }
        //Lấy số trang dựa trên số bản ghi trả về theo điều kiện của phương thức layDSHocVienTheoMaLop
        public function laySoBanGhiTheoMaLop($ma_lop){
            $sql = "SELECT COUNT(*) as soluong FROM chitietlophoc WHERE Malop = :ma_lop;";
            // echo $sql;
            $this->data = $this->query($sql, [":ma_lop"=>$ma_lop], true)->fetch();
            return $this->data['soluong'];
        }
    }
