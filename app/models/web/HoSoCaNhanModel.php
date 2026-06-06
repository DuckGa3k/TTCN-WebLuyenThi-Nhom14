<?php

class HoSoCaNhanModel extends Model
{
    private $table = "nguoidung";

    private $data;

    public function layTenHocVienTheoMa($ma_hoc_vien)
    {
        $vai_tro = "Học viên";

        $sql = "SELECT Hoten 
                FROM {$this->table} 
                WHERE Manguoidung = :ma_nguoi_dung 
                AND Vaitro = :vai_tro;";

        $this->data =
            $this->query(
                $sql,
                [
                    ":ma_nguoi_dung" => $ma_hoc_vien,
                    ":vai_tro" => $vai_tro
                ],
                true
            )->fetch();

        return $this->data['Hoten'];
    }

    public function layHocVienTheoMa($ma_hoc_vien)
    {
        $vai_tro = "Học viên";

        $sql = "SELECT 
                    Manguoidung,
                    Hoten,
                    GioiTinh ,
                    Email,
                    SDT,
                    Ngaysinh,
                    Trangthai,
                    Ngaytao
                FROM {$this->table}
                WHERE Manguoidung = :ma_nguoi_dung
                AND Vaitro = :vai_tro;";

        $this->data =
            $this->query(
                $sql,
                [
                    ":ma_nguoi_dung" => $ma_hoc_vien,
                    ":vai_tro" => $vai_tro
                ],
                true
            )->fetch();

        return $this->data;
    }

    public function layDSHocVien()
    {
        $vai_tro = "Học viên";

        $sql = "SELECT 
                    Manguoidung as Mahocvien,
                    Hoten as Tenhocvien
                FROM {$this->table}
                WHERE Vaitro = :vai_tro;";

        $this->data =
            $this->query(
                $sql,
                [
                    ":vai_tro" => $vai_tro
                ],
                true
            )->fetchAll();

        return $this->data;
    }
    
}