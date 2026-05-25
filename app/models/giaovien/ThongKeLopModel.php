<?php
    class ThongKeLopModel extends Model{
        private $data = [];
        public function layTenLop($ma_lop){
            $sql = "SELECT Tenlop FROM lophoc WHERE Malop = :ma_lop";
            $this->data = $this->query($sql, [":ma_lop"=>$ma_lop], true)->fetch();
            return $this->data['Tenlop'];
        }
        public function layTongSoHocVienTheoLop($ma_lop){
            $sql = "SELECT COUNT(Mahocvien) as soluong FROM chitietlophoc WHERE Malop = :ma_lop";
            $this->data = $this->query($sql, [":ma_lop"=>$ma_lop], true)->fetch();
            return $this->data['soluong'];
        }
        public function laySoHocVienMoiTuanNayTheoLop($ma_lop){
            $sql = "SELECT COUNT(Mahocvien) as soluong FROM chitietlophoc WHERE Malop = :ma_lop 
            AND Ngaythamgia >= DATE_SUB(CURDATE(), INTERVAL WEEKDAY(CURDATE()) DAY) 
            AND Ngaythamgia < DATE_SUB(CURDATE(), INTERVAL WEEKDAY(CURDATE()) - 7 DAY);";
            $this->data = $this->query($sql, [":ma_lop"=>$ma_lop], true)->fetch();
            return $this->data['soluong'];
        }
        public function layDiemTrungBinhLop($ma_lop){
            //chỉ tính dựa vào các đề thi được giao cho lớp
            $sql = "SELECT AVG(lsld.Tongdiem) as diemtrungbinh FROM chitietlophoc ctlh LEFT JOIN lichsulamde lsld ON ctlh.Mahocvien = lsld.Mahocvien 
            WHERE ctlh.Malop = :ma_lop AND lsld.Madethi IN (SELECT Madethi FROM chitietgiaode WHERE Malop = :ma_lop_1);";
            $this->data = $this->query($sql, [":ma_lop"=>$ma_lop, ":ma_lop_1"=>$ma_lop], true)->fetch();
            return $this->data['diemtrungbinh'];
        }
        public function layTongSoLanHocVienLamDe($ma_lop){
            //chỉ tính dựa vào các đề thi được giao cho lớp
            $sql = "SELECT COUNT(lsld.Malichsulamde) as solanlam FROM chitietlophoc ctlh LEFT JOIN lichsulamde lsld ON ctlh.Mahocvien = lsld.Mahocvien 
            WHERE ctlh.Malop = :ma_lop AND lsld.Madethi IN (SELECT Madethi FROM chitietgiaode WHERE Malop = :ma_lop_1);";
            $this->data = $this->query($sql, [":ma_lop"=>$ma_lop, ":ma_lop_1"=>$ma_lop], true)->fetch();
            return $this->data['solanlam'];
        }
        public function layDeThiDuocGiaoTheoLop($ma_lop){
            //lấy các đề thi được giao theo lớp
            $sql = "SELECT ctgd.Madethi, dt.* FROM Chitietgiaode ctgd LEFT JOIN Dethi dt ON ctgd.Madethi = dt.Madethi
            WHERE Malop = :ma_lop AND dt.Trangthai = :trang_thai";
            $this->data = $this->query($sql, [":ma_lop"=>$ma_lop,":trang_thai"=>"Đã phát hành"], true)->fetchAll();
            return $this->data;
        }
        public function laySoHocVienDaLamDe($ma_lop, $ma_de_thi){
            $sql = "SELECT COUNT(DISTINCT Mahocvien) as sohocvienhoanhthanh 
            FROM lichsulamde WHERE Madethi = :ma_de_thi AND Mahocvien IN (SELECT Mahocvien FROM chitietlophoc WHERE Malop = :ma_lop)";
            $this->data = $this->query($sql, [":ma_de_thi"=>$ma_de_thi, ":ma_lop"=>$ma_lop], true)->fetch();
            return $this->data['sohocvienhoanhthanh'];
        }
        public function tinhTyLeHoanThanhDeThi($ma_lop, $ma_de_thi){
            // kết hợp với kết quả hàm layDeThiDuocGiaoTheoLop để tính tỷ lệ hoàn thành
            $sql = "SELECT COUNT(DISTINCT Mahocvien)/(SELECT COUNT(Mahocvien)FROM chitietlophoc WHERE Malop = :ma_lop)*100 as tylelamde 
            FROM lichsulamde WHERE Madethi = :ma_de_thi AND Mahocvien IN (SELECT Mahocvien FROM chitietlophoc WHERE Malop = :ma_lop_2)";
            $this->data = $this->query($sql, [":ma_lop"=>$ma_lop, ":ma_de_thi"=>$ma_de_thi, ":ma_lop_2"=>$ma_lop], true)->fetch();
            return $this->data['tylelamde'];
        }
        public function layTrungBinhKetQuaLamDeDauTienCuaHocVien($ma_de_thi){
            // lấy ra điểm lần nộp đầu tiên của các học viên làm đề đó 
            $sql = "SELECT AVG(Tongdiem) as diemtrungbinh FROM lichsulamde ls1 WHERE Madethi = :ma_de_thi_1 
            AND Thoigiannop = (SELECT MIN(Thoigiannop) FROM lichsulamde ls2 WHERE Mahocvien = ls1.Mahocvien AND Madethi = :ma_de_thi_2);";
            $this->data = $this->query($sql, [":ma_de_thi_1"=>$ma_de_thi, ":ma_de_thi_2"=>$ma_de_thi], true)->fetch();
            return $this->data['diemtrungbinh'];
        }
        public function layHocVienTrongLop($ma_lop){
            $sql = "SELECT ctlh.Mahocvien, nd.Hoten FROM chitietlophoc ctlh LEFT JOIN Nguoidung nd ON ctlh.Mahocvien = nd.Manguoidung WHERE Malop = :ma_lop";
            $this->data = $this->query($sql, [":ma_lop"=>$ma_lop], true)->fetchAll();
            return $this->data;
        }
        public function layTrungBinhKetQuaLanLamDauTienCacDeCuaHocVien($ma_lop, $ma_hoc_vien){
            // tính điểm trung bình của lần làm bài đầu tiên cho tất cả các đề thi thuộc lớp $ma_lop mà học viên có mã $ma_hoc_vien là đã từng làm. 
            $sql = "SELECT AVG(Tongdiem) as diemtrungbinh FROM Lichsulamde ls1 WHERE Madethi IN (SELECT Madethi FROM Chitietgiaode WHERE Malop = :ma_lop) 
            AND Thoigiannop = (SELECT MIN(Thoigiannop) FROM lichsulamde WHERE Mahocvien = :ma_hoc_vien_1 AND Madethi = ls1.Madethi) AND Mahocvien = :ma_hoc_vien_2;";
            $this->data = $this->query($sql, [":ma_lop"=>$ma_lop, ":ma_hoc_vien_1"=>$ma_hoc_vien, "ma_hoc_vien_2"=>$ma_hoc_vien], true)->fetch();
            return $this->data['diemtrungbinh'];
        }
        public function layTyLeDungChuyenDe($ma_lop){
            // Lấy ra toàn bộ câu hỏi thuộc về cái đề mà học viên đã làm ở lượt đó
            // Khớp với câu trả lời thực tế của học viên TRONG CHÍNH LƯỢT LÀM ĐÓ
            $sql = "SELECT cd.Tenchuyende, 
            ROUND(SUM(CASE WHEN ctl.Cotraloidung = 1 THEN 1 ELSE 0 END) * 100.0 / COUNT(*), 2) AS Tyledung,
            ROUND(SUM(CASE WHEN ctl.Cotraloidung = 0 OR ctl.Cotraloidung IS NULL THEN 1 ELSE 0 END) * 100.0 / COUNT(*), 2) AS Tylesaihoacbotrong
            FROM lichsulamde ls
            INNER JOIN dethi_cauhoi dtch ON ls.Madethi = dtch.Madethi
            LEFT JOIN cautraloihocvien ctl ON dtch.Madethicauhoi = ctl.Madethi_cauhoi AND ls.Malichsulamde = ctl.Malichsulamde 
            LEFT JOIN Chuyende cd ON dtch.Machuyende = cd.Machuyende 
            WHERE ls.Madethi IN (SELECT ctgd.Madethi FROM chitietgiaode ctgd WHERE ctgd.Malop = :ma_lop) 
            GROUP BY cd.Tenchuyende;";
            $this->data = $this->query($sql, [":ma_lop"=>$ma_lop], true)->fetchAll();
            return $this->data;
        }
    }