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
                dtch.*,
                ch.Noidung,
                ch.HinhAnh,
                ch.Dangcauhoi,
                ch.Dokho,
                ch.Loigiai

            FROM dethi_cauhoi dtch

            INNER JOIN cauhoi ch
            ON dtch.Macauhoi = ch.Macauhoi

            WHERE dtch.Madethi = ?

            ORDER BY dtch.Thutucau ASC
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
            Mahocvien,
            Malichsulamde,
            Madethi_cauhoi,
            Madethi_cauhoi_luachon,
            Traloinhandinh,
            Traloidiendapan,
            Cotraloidung
        )
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ";

    return $this->query($sql, [

        $data['Mahocvien'],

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
}
