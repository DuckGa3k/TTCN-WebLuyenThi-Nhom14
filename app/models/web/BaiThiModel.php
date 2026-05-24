<?php

class BaiThiModel extends Model
{
     public function layDanhSachDeDaLam($mahocvien)
    {
        $sql = "
            SELECT
                ls.Malichsulamde,
                ls.Tongdiem,
                ls.Thoigiannop,
                dt.Tendethi,
                mh.Tenmonhoc
            FROM lichsulamde ls

            INNER JOIN dethi dt
            ON ls.Madethi = dt.Madethi

            INNER JOIN monhoc mh
            ON dt.Mamonhoc = mh.Mamonhoc

            WHERE ls.Mahocvien = ?

            ORDER BY ls.Thoigiannop DESC
        ";

        
        return $this->query($sql, [$mahocvien], true)->fetchAll();
    }
}