<?php

class TrangChuModel extends Model
{
    private $table = "monhoc";

    /*
    =========================
    LẤY TẤT CẢ MÔN HỌC
    =========================
    */
    public function layTatCaMonHoc()
    {
        $sql = "
            SELECT *
            FROM {$this->table}
            ORDER BY Mamonhoc ASC
        ";

        return $this->query($sql, [], true)->fetchAll();
    }
    public function layDeThiMoi()
{
    $sql = "
        SELECT 
            d.*,
            mh.Tenmonhoc
        FROM dethi d

        INNER JOIN monhoc mh
        ON d.Mamonhoc = mh.Mamonhoc

        ORDER BY d.Madethi DESC
        LIMIT 6
    ";

    return $this->query($sql, [], true)->fetchAll();
}
}