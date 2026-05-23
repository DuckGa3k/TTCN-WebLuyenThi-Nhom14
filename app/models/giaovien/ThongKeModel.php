<?php
    class ThongKeModel extends Model{
        private $data = [];
        public function layTongSoHocVienDangGiangDay($ma_giao_vien){
            //lấy các lớp giáo viên giảng dạy, đếm tổng số học viên trong các lớp đó 
            $sql = "SELECT COUNT(ctlh.Mahocvien) soluong FROM chitietgiangday ctgd 
            LEFT JOIN chitietlophoc ctlh ON ctgd.Malop = ctlh.Malop WHERE ctgd.Magiaovien = :ma_giao_vien";
            $this->data = $this->query($sql, [":ma_giao_vien"=>$ma_giao_vien], true)->fetch();
            return $this->data['soluong'];
        }
        public function layTongSoHocVienMoiTuanNay($ma_giao_vien){
            //giống hàm trên nhưng áp thêm điều kiện ngày tham gia là trong tuần này
            $sql = "SELECT COUNT(ctlh.Mahocvien) soluong FROM chitietgiangday ctgd 
            LEFT JOIN chitietlophoc ctlh ON ctgd.Malop = ctlh.Malop WHERE ctgd.Magiaovien = :ma_giao_vien AND 
            ctlh.Ngaythamgia >= DATE_SUB(CURDATE(), INTERVAL WEEKDAY(CURDATE()) DAY)
            AND ctlh.Ngaythamgia < DATE_SUB(CURDATE(), INTERVAL WEEKDAY(CURDATE()) - 7 DAY);";
            $this->data = $this->query($sql, [":ma_giao_vien"=>$ma_giao_vien], true)->fetch();
            return $this->data['soluong'];
        }
        public function laySoLopGiaoVienGiangDay($ma_giao_vien){
            $sql = "SELECT COUNT(Malop) as soluong FROM chitietgiangday WHERE Magiaovien = :ma_giao_vien";
            $this->data = $this->query($sql, [":ma_giao_vien"=>$ma_giao_vien], true)->fetch();
            return $this->data['soluong'];
        }
        public function laySoCauHoiBanNhapTheoGiaoVien($ma_giao_vien){
            $sql = "SELECT COUNT(Macauhoi) as soluong FROM Cauhoi WHERE Magiaovien = :ma_giao_vien AND Trangthai = :trang_thai";
            $this->data = $this->query($sql, [":ma_giao_vien"=>$ma_giao_vien, ":trang_thai"=>"Bản nháp"], true)->fetch();
            return $this->data['soluong'];
        }
        public function laySoDeThiTheoGiaoVien($ma_giao_vien){
            $sql = "SELECT COUNT(Madethi) as soluong FROM Dethi WHERE Magiaovien = :ma_giao_vien";
            $this->data = $this->query($sql, [":ma_giao_vien"=>$ma_giao_vien], true)->fetch();
            return $this->data['soluong'];
        }
        public function layDeThiGanDayTheoGiaoVien($ma_giao_vien){
            $sql = "SELECT dt.Tendethi, mh.Tenmonhoc, dt.Ngaytao, dt.Trangthai FROM Dethi dt LEFT JOIN Monhoc mh ON mh.Mamonhoc = dt.Mamonhoc
            WHERE dt.Magiaovien = :ma_giao_vien ORDER BY Ngaytao DESC LIMIT 10 OFFSET 0";
            $this->data = $this->query($sql, [":ma_giao_vien"=>$ma_giao_vien], true)->fetchAll();
            return $this->data;
        }
        public function layTienDoLamDeThi(){

        }
        public function layKetQuaLamDeGanDay($ma_giao_vien){
            $sql = "SELECT lsld.Thoigiannop, lsld.Tongdiem, dt.Tendethi, nd.Hoten as Tenhocvien FROM `lichsulamde` lsld 
            LEFT JOIN Dethi dt ON dt.Madethi = lsld.Madethi 
            LEFT JOIN nguoidung nd ON nd.Manguoidung = lsld.Mahocvien 
            WHERE dt.Magiaovien = :ma_giao_vien 
            ORDER BY lsld.Thoigiannop DESC LIMIT 5 OFFSET 0;";
            $this->data = $this->query($sql, [":ma_giao_vien"=>$ma_giao_vien], true)->fetchAll();
            return $this->data;
        }
    }