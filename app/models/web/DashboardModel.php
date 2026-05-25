<?php

class DashboardModel extends Model
{
    /*
    =========================
    TỔNG SỐ ĐỀ ĐÃ LÀM
    =========================
    */

    public function layTongDeDaLam($mahocvien)
    {
        $sql = "
            SELECT COUNT(*) AS TongDe
            FROM lichsulamde
            WHERE Mahocvien = ?
        ";

        return $this
            ->query($sql, [$mahocvien], true)
            ->fetch();
    }

    /*
    =========================
    ĐIỂM TRUNG BÌNH
    =========================
    */

    public function layDiemTrungBinh($mahocvien)
    {
        $sql = "
            SELECT AVG(Tongdiem) AS DiemTB
            FROM lichsulamde
            WHERE Mahocvien = ?
        ";

        return $this
            ->query($sql, [$mahocvien], true)
            ->fetch();
    }

    /*
    =========================
    ĐIỂM CAO NHẤT
    =========================
    */

    public function layDiemCaoNhat($mahocvien)
    {
        $sql = "
            SELECT MAX(Tongdiem) AS DiemCaoNhat
            FROM lichsulamde
            WHERE Mahocvien = ?
        ";

        return $this
            ->query($sql, [$mahocvien], true)
            ->fetch();
    }

    /*
    =========================
    THỐNG KÊ ĐIỂM THEO MÔN
    =========================
    */

    public function layThongKeTheoMonHoc($mahocvien)
    {
        $sql = "
            SELECT 
                mh.Tenmonhoc,
                ROUND(AVG(ls.Tongdiem), 2) AS DiemTB

            FROM lichsulamde ls

            INNER JOIN dethi dt
            ON ls.Madethi = dt.Madethi

            INNER JOIN monhoc mh
            ON dt.Mamonhoc = mh.Mamonhoc

            WHERE ls.Mahocvien = ?

            GROUP BY mh.Mamonhoc

            ORDER BY DiemTB DESC
        ";

        return $this
            ->query($sql, [$mahocvien], true)
            ->fetchAll();
    }

    /*
    =========================
    THỐNG KÊ 7 BÀI GẦN NHẤT
    =========================
    */

    public function lay7LanThiGanNhat($mahocvien)
    {
        $sql = "
            SELECT 
                DATE_FORMAT(
                    Thoigiannop,
                    '%d/%m'
                ) AS NgayThi,

                Tongdiem

            FROM lichsulamde

            WHERE Mahocvien = ?

            ORDER BY Thoigiannop ASC

            LIMIT 7
        ";

        return $this
            ->query($sql, [$mahocvien], true)
            ->fetchAll();
    }
    public function demTongCauDung($mahocvien)
{
    $sql = "
        SELECT COUNT(*) AS TongDung
        FROM cautraloihocvien ctl

        INNER JOIN lichsulamde ls
        ON ctl.Malichsulamde = ls.Malichsulamde

        WHERE ls.Mahocvien = ?
        AND ctl.Cotraloidung = 1
    ";

    return $this->query(
        $sql,
        [$mahocvien],
        true
    )->fetch();
}

public function demTongCauSai($mahocvien)
{
    $sql = "
        SELECT COUNT(*) AS TongSai
        FROM cautraloihocvien ctl

        INNER JOIN lichsulamde ls
        ON ctl.Malichsulamde = ls.Malichsulamde

        WHERE ls.Mahocvien = ?
        AND ctl.Cotraloidung = 0
    ";

    return $this->query(
        $sql,
        [$mahocvien],
        true
    )->fetch();
}

}
