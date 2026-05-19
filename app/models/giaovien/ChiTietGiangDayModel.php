<?php
    class ChiTietGiangDayModel extends Model{
        private $table = "chitietgiangday";
        private $data;
        //Lấy danh sách thông tin lớp học, môn học lớp đó dạy theo mã giáo viên phụ trách
        public function layChiTietGiangDayTheoMaGiaoVien($ma_giao_vien){
            $sql = "SELECT lh.Malop, lh.Tenlop, lh.Mota, lh.Trangthai, mh.Tenmonhoc FROM {$this->table} ctgd 
            LEFT JOIN lophoc lh ON ctgd.Malop = lh.Malop 
            LEFT JOIN monhoc mh ON lh.Mamonhoc = mh.Mamonhoc 
            WHERE Magiaovien = :ma_giao_vien;";
            $this->data = $this->query($sql, [":ma_giao_vien"=>$ma_giao_vien], true)->fetchAll();
            return $this->data;
        }
        public function kiemTraGiaoVienCoPhanCongGD($ma_lop, $ma_giao_vien){
            $sql = "SELECT * FROM {$this->table} WHERE Malop = :ma_lop AND Magiaovien = :ma_giao_vien";
            $this->data = $this->query($sql, [":ma_lop"=>$ma_lop, ":ma_giao_vien"=>$ma_giao_vien], true)->fetch();
            return $this->data;
        }
        public function layLopHocGiaoVienGiangDayTheoMonHoc($ma_giao_vien, $ma_mon_hoc){
            $sql = "SELECT lh. Malop, lh.Tenlop FROM chitietgiangday ctgd LEFT JOIN lophoc lh ON ctgd.Malop = lh.Malop 
            WHERE ctgd.Magiaovien = :ma_giao_vien AND lh.Mamonhoc = :ma_mon_hoc AND lh.Trangthai = :trang_thai;";
            $this->data = $this->query($sql, [":ma_giao_vien"=>$ma_giao_vien, ":ma_mon_hoc"=>$ma_mon_hoc, ":trang_thai"=>"Đang hoạt động"], true)->fetchAll();
            return $this->data;
        }
    }
