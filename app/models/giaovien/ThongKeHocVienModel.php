<?php
    class ThongKeHocVienModel extends Model{
        private $data = [];
        public function layTenHocVien($ma_hoc_vien){
            $sql = "SELECT Hoten FROM Nguoidung WHERE Manguoidung = :ma_hoc_vien";
            $this->data = $this->query($sql, [":ma_hoc_vien"=>$ma_hoc_vien], true)->fetch();
            return $this->data['Hoten'];
        }
        public function layTongSoLanLamDeTheoMaHocVien($ma_lop, $ma_hoc_vien){
            $sql = "SELECT COUNT(Malichsulamde) as solanlam FROM lichsulamde WHERE Madethi IN (SELECT Madethi FROM chitietgiaode WHERE Malop = :ma_lop) AND Mahocvien = :ma_hoc_vien;";
            $this->data = $this->query($sql, [":ma_lop"=>$ma_lop, ":ma_hoc_vien"=>$ma_hoc_vien], true)->fetch();
            return $this->data['solanlam'];
        }
        public function layDiemTrungBinhTheoHocVien($ma_lop, $ma_hoc_vien){
            $sql = "SELECT AVG(Tongdiem) as diemtrungbinh FROM lichsulamde WHERE Madethi IN (SELECT Madethi FROM chitietgiaode WHERE Malop = :ma_lop) AND Mahocvien = :ma_hoc_vien;";
            $this->data = $this->query($sql, [":ma_lop"=>$ma_lop, ":ma_hoc_vien"=>$ma_hoc_vien], true)->fetch();
            return $this->data['diemtrungbinh'];
        }
        public function layTyLeHoanThanhKiemTra($ma_lop, $ma_hoc_vien){
            $sql = "SELECT COUNT(DISTINCT Madethi)/(SELECT COUNT(ctgd.Madethi) FROM chitietgiaode ctgd LEFT JOIN dethi dt ON ctgd.Madethi = dt.Madethi WHERE Malop = :ma_lop_1 AND dt.Trangthai = 'Đã phát hành')*100 as tylehoanthanh 
            FROM lichsulamde WHERE Mahocvien = :ma_hoc_vien AND Madethi IN (SELECT Madethi FROM chitietgiaode WHERE Malop = :ma_lop_2);";
            $this->data = $this->query($sql, [":ma_lop_1"=>$ma_lop, ":ma_hoc_vien"=>$ma_hoc_vien, ":ma_lop_2"=>$ma_lop,], true)->fetch();
            return $this->data['tylehoanthanh'];
        }
        public function layThoiGianLuyenDeTrungBinhTheoHocVien($ma_lop, $ma_hoc_vien){
            $sql = "SELECT round(avg(TIMESTAMPDIFF(MINUTE, Thoigianbatdau, Thoigiannop)),2) as thoigianluyen FROM lichsulamde 
            WHERE Madethi IN (SELECT Madethi FROM chitietgiaode WHERE Malop = :ma_lop) AND Mahocvien = :ma_hoc_vien;";
            $this->data = $this->query($sql, [":ma_lop"=>$ma_lop, ":ma_hoc_vien"=>$ma_hoc_vien], true)->fetch();
            return $this->data['thoigianluyen'];
        }
        public function layDiemLamDeLanDauHocVien($ma_hoc_vien, $ma_de_thi){
            $sql = "SELECT Tongdiem as Diemlandau 
            FROM lichsulamde ls WHERE Madethi = :ma_de_thi AND Mahocvien = :ma_hoc_vien 
            AND Thoigiannop = (SELECT MIN(Thoigiannop) FROM lichsulamde WHERE Madethi = ls.Madethi AND Mahocvien = ls.Mahocvien);"; //truy vấn lấy điểm lần đầu
            $this->data = $this->query($sql, [":ma_hoc_vien"=>$ma_hoc_vien, ":ma_de_thi"=>$ma_de_thi], true)->fetch();
            return $this->data['Diemlandau'];
        }
        public function layThongTinLuyenDeHocVien($ma_hoc_vien, $ma_de_thi){
            $sql = "SELECT MIN(Tongdiem) as Diemthapnhat, MAX(Tongdiem) as Diemcaonhat, COUNT(Malichsulamde) as Solanlam 
            FROM lichsulamde ls WHERE Madethi = :ma_de_thi AND Mahocvien = :ma_hoc_vien;"; //truy vấn lấy điểm cao nhất, thấp nhất, số lượt làm
            $this->data = $this->query($sql, [":ma_hoc_vien"=>$ma_hoc_vien, ":ma_de_thi"=>$ma_de_thi], true)->fetch();
            return $this->data;
        }
        public function layXuHuongDiemTheoThoiGian($ma_hoc_vien, $ma_de_thi){
            $sql = "SELECT Tongdiem, Thoigiannop FROM lichsulamde WHERE Mahocvien = :ma_hoc_vien AND Madethi = :ma_de_thi ORDER BY Thoigiannop ASC;";
            $this->data = $this->query($sql, [":ma_hoc_vien"=>$ma_hoc_vien, ":ma_de_thi"=>$ma_de_thi], true)->fetchAll();
            return $this->data;
        }
        public function layLichSuLuyenDe($ma_lop, $ma_hoc_vien){
            $sql = "SELECT *, dt.Tendethi FROM lichsulamde lsld LEFT JOIN Dethi dt ON lsld.Madethi = dt.Madethi WHERE Mahocvien = :ma_hoc_vien 
            AND lsld.Madethi IN (SELECT ctgd.Madethi FROM chitietgiaode ctgd LEFT JOIN dethi dt ON ctgd.Madethi = dt.Madethi WHERE Malop = :ma_lop AND dt.Trangthai = 'Đã phát hành') 
            ORDER BY Thoigiannop DESC";
            $this->data = $this->query($sql, [":ma_hoc_vien"=>$ma_hoc_vien, ":ma_lop"=>$ma_lop], true)->fetchAll();
            return $this->data;
        }
    }