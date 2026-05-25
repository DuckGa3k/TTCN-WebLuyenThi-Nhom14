<?php
    class NguoiDungModel extends Model{
        private $table = "nguoidung";
        private $data;
        public function layTenGiaoVienTheoMa($ma_giao_vien){
            $vai_tro="Giáo viên";
            $sql = "SELECT Hoten FROM {$this->table} WHERE Manguoidung = :ma_nguoi_dung AND Vaitro = :vai_tro;";
            $this->data = $this->query($sql, [":ma_nguoi_dung"=>$ma_giao_vien, ":vai_tro"=>$vai_tro], true)->fetch();
            return $this->data['Hoten'];
        }
        public function layGiaoVienTheoMa($ma_giao_vien){
            $vai_tro="Giáo viên";
            $sql = "SELECT Manguoidung, Hoten, GioiTinh, Email, SDT, Ngaysinh, Trangthai, Ngaytao FROM {$this->table} 
            WHERE Manguoidung = :ma_nguoi_dung AND Vaitro = :vai_tro;";
            $this->data = $this->query($sql, [":ma_nguoi_dung"=>$ma_giao_vien, ":vai_tro"=>$vai_tro], true)->fetch();
            return $this->data;
        }
        public function layDSGiaoVien(){
            $vai_tro="Giáo viên";
            $sql = "SELECT Manguoidung as Magiaovien, Hoten as Tengiaovien FROM {$this->table} WHERE Vaitro = :vai_tro;";
            $this->data = $this->query($sql, [":vai_tro"=>$vai_tro], true)->fetchAll();
            return $this->data;
        }
        public function capNhat($data){
            //$data có dạng ['column'=>value]
            $allowed_column = ["Hoten", "Gioitinh", "Email", "SDT", "Ngaysinh", "Matkhau"]; 
            $fields = [];
            $params[':ma_giao_vien'] = $data['Manguoidung'];
            foreach($data as $column=>$value){
                if(in_array($column, $allowed_column)){
                    $placeholder = ":" . $column;
                    $fields[] =  $column . "=" . $placeholder; 
                    $params[$placeholder] = $value;
                }
            }
            $fieldString = implode(",", $fields); //lấy các chuỗi trong mảng ghép lại, ngăn cách bởi dấu ,
            $sql = "UPDATE {$this->table} SET " . $fieldString . " WHERE Manguoidung = :ma_giao_vien";
            $this->data = $this->query($sql, $params, false);
            return $this->data;
        }
        public function layMatKhauGiaoVien($ma_giao_vien){
            $sql = "SELECT Matkhau FROM {$this->table} WHERE Manguoidung = :ma_giao_vien AND Vaitro = :vai_tro";
            $this->data = $this->query($sql, [":ma_giao_vien"=>$ma_giao_vien, ":vai_tro"=>"Giáo viên"], true)->fetch();
            return $this->data['Matkhau'];
        }
    }
