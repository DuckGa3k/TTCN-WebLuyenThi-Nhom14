<?php

class LamDeThiModel extends Model
{
    private $table = "dethi";

    /*
    =========================
    LẤY THÔNG TIN ĐỀ THI
    =========================
    */

    public function layThongTinDeThi($madethi)
    {
        $sql = "
            SELECT 
                dt.*,
                mh.Tenmonhoc,
                nd.Hoten

            FROM dethi dt

            INNER JOIN monhoc mh
            ON dt.Mamonhoc = mh.Mamonhoc

            INNER JOIN nguoidung nd
            ON dt.Magiaovien = nd.Manguoidung

            WHERE dt.Madethi = ?
        ";

        return $this->query($sql, [$madethi], true)->fetch();
    }

    /*
    =========================
    LẤY DANH SÁCH CÂU HỎI
    =========================
    */

    public function layDanhSachCauHoi($madethi)
    {
        $sql = "
            SELECT 
                *
            FROM dethi_cauhoi

            WHERE Madethi = ?

            ORDER BY Thutucau ASC
        ";

        return $this->query($sql, [$madethi], true)->fetchAll();
    }

    /*
    =========================
    LẤY LỰA CHỌN
    =========================
    */

    public function layLuaChonTheoCauHoi($madethi_cauhoi)
    {
        $sql = "
            SELECT *
            FROM dethi_cauhoi_luachon

            WHERE Madethi_cauhoi = ?

            ORDER BY Thutu ASC
        ";

        return $this->query($sql, [$madethi_cauhoi], true)->fetchAll();
    }
   public function themLichSuLamDe($data)
{
    $sql = "
        INSERT INTO lichsulamde(
            Thoigianbatdau,
            Thoigiannop,
            Tongdiem,
            Mahocvien,
            Madethi
        )
        VALUES (?, ?, ?, ?, ?)
    ";

    $this->query($sql, [
        $data['Thoigianbatdau'],
        $data['Thoigiannop'],
        $data['Tongdiem'],
        $data['Mahocvien'],
        $data['Madethi']
    ]);

    return $this->conn->lastInsertId();
}
public function themCauTraLoiHocVien($data)
{
    $sql = "
        INSERT INTO cautraloihocvien(
            Malichsulamde,
            Madethi_cauhoi,
            Madethi_cauhoi_luachon,
            Traloinhandinh,
            Traloidiendapan,
            Cotraloidung
        )
        VALUES (?, ?, ?, ?, ?, ?)
    ";

    return $this->query($sql, [

    

        $data['Malichsulamde'],

        $data['Madethi_cauhoi'],

        $data['Madethi_cauhoi_luachon'],

        $data['Traloinhandinh'],

        $data['Traloidiendapan'],

        $data['Cotraloidung']
    ]);
}
public function capNhatDiem($malichsulamde, $tongdiem)
{
    $sql = "
        UPDATE lichsulamde
        SET Tongdiem = ?
        WHERE Malichsulamde = ?
    ";

    return $this->query($sql, [
        $tongdiem,
        $malichsulamde
    ]);
}
public function layLuaChonTheoId($id)
{
    $sql = "
        SELECT *
        FROM dethi_cauhoi_luachon
        WHERE Madethi_cauhoi_luachon = ?
    ";

    return $this->query($sql, [$id], true)->fetch();
}
public function layDapAnDien($madethicauhoi)
{
    $sql = "
        SELECT *
        FROM dethi_cauhoi_luachon
        WHERE Madethi_cauhoi = ?
        AND Ladapandung = 1
        LIMIT 1
    ";

       return $this->query($sql, [$madethicauhoi], true)->fetch();
}
public function layTrungBinhKetQuaLamDeCaoNhatCuaHocVien($ma_de_thi){
        // lấy ra trung bình điểm cao nhất của các học viên làm đề đó 
        $sql = "SELECT ROUND(AVG(Tongdiem),2) as diemtrungbinh FROM lichsulamde ls1 WHERE Madethi = :ma_de_thi_1 
        AND Tongdiem = (SELECT MAX(Tongdiem) FROM lichsulamde ls2 WHERE Mahocvien = ls1.Mahocvien AND Madethi = :ma_de_thi_2);";
        return $this->query($sql, [":ma_de_thi_1"=>$ma_de_thi, ":ma_de_thi_2"=>$ma_de_thi], true)->fetch()['diemtrungbinh'];
    }
}
