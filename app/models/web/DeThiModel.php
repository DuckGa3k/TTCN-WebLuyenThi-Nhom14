<?php

class DeThiModel extends Model
{
    private $table = "dethi";

    public function layTatCaDeThi()
    {
        $sql = "
            SELECT 
                dt.*,
                mh.Tenmonhoc,
                nd.Hoten,

                (
                    SELECT COUNT(*)
                    FROM lichsulamde ls
                    WHERE ls.Madethi = dt.Madethi
                ) AS LuotLam,

                (
                    SELECT ROUND(AVG(ls.Diem), 2)
                    FROM lichsulamde ls
                    WHERE ls.Madethi = dt.Madethi
                ) AS DiemTrungBinh

            FROM {$this->table} dt

            LEFT JOIN monhoc mh
            ON dt.Mamonhoc = mh.Mamonhoc

            LEFT JOIN nguoidung nd
            ON dt.Magiaovien = nd.Manguoidung

            ORDER BY dt.Madethi DESC
        ";

        return $this->query($sql, [], true)->fetchAll();
    }

    public function layTatCaMonHoc()
    {
        $sql = "SELECT * FROM monhoc";

        return $this->query($sql, [], true)->fetchAll();
    }

    public function layDeThiTheoBoLoc(
        $keyword = '',
        $monhoc = '',
        $sapxep = 'moinhat'
    )
    {
        $sql = "
            SELECT 
                dt.*,
                mh.Tenmonhoc,
                nd.Hoten,

                (
                    SELECT COUNT(*)
                    FROM lichsulamde ls
                    WHERE ls.Madethi = dt.Madethi
                ) AS LuotLam,

                (
                    SELECT ROUND(AVG(ls.Tongdiem), 2)
                    FROM lichsulamde ls
                    WHERE ls.Madethi = dt.Madethi
                ) AS DiemTrungBinh

            FROM dethi dt

            LEFT JOIN monhoc mh
            ON dt.Mamonhoc = mh.Mamonhoc

            LEFT JOIN nguoidung nd
            ON dt.Magiaovien = nd.Manguoidung

            WHERE 1 = 1
        ";

        /*
        =========================
        SEARCH
        =========================
        */

        if (!empty($keyword)) {

            $keyword = trim($keyword);

            $sql .= "
                AND dt.Tendethi LIKE '%$keyword%'
            ";
        }

        /*
        =========================
        FILTER MÔN HỌC
        =========================
        */

        if (!empty($monhoc)) {

            $sql .= "
                AND dt.Mamonhoc = $monhoc
            ";
        }

        /*
        =========================
        SẮP XẾP
        =========================
        */

        if ($sapxep == 'luotlam') {

            $sql .= "
                ORDER BY LuotLam DESC
            ";
        }

        else if ($sapxep == 'dokhocao') {

            $sql .= "
                ORDER BY 
                CASE dt.Dokho

                    WHEN 'Dễ' THEN 1
                    WHEN 'Trung bình' THEN 2
                    WHEN 'Khó' THEN 3

                END DESC
            ";
        }

        else {

            $sql .= "
                ORDER BY dt.Madethi DESC
            ";
        }

        return $this->query(
            $sql,
            [],
            true
        )->fetchAll();
    }
}