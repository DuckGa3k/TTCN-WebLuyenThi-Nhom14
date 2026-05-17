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
            ) AS LuotLam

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
}