
<?php

class KetQuaModel extends Model
{
    /*
    =========================
    LẤY LỊCH SỬ LÀM ĐỀ
    =========================
    */

    public function layLichSuLamDe($malichsulamde)
    {
        $sql = "
            SELECT *
            FROM lichsulamde
            WHERE Malichsulamde = ?
        ";

        return $this->query($sql, [$malichsulamde], true)->fetch();
    }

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
    DANH SÁCH CÂU HỎI
    =========================
    */

    public function layDanhSachCauHoi($madethi)
    {
        $sql = "
            SELECT *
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

    public function layLuaChonTheoCauHoi($madethicauhoi)
    {
        $sql = "
            SELECT *
            FROM dethi_cauhoi_luachon
            WHERE Madethi_cauhoi = ?
            ORDER BY Thutu ASC
        ";

        return $this->query($sql, [$madethicauhoi], true)->fetchAll();
    }

    /*
    =========================
    LẤY CÂU TRẢ LỜI
    =========================
    */

    public function layCauTraLoiHocVien(
        $malichsulamde,
        $madethicauhoi
    ) {
        $sql = "
            SELECT *
            FROM cautraloihocvien
            WHERE Malichsulamde = ?
            AND Madethi_cauhoi = ?
        ";

        return $this->query(
            $sql,
            [$malichsulamde, $madethicauhoi],
            true
        )->fetchAll();
    }
    
}
