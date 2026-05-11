<?php
    class NguoiDungModel extends Model{
        private $table = "nguoidung";
        private $data;
        public function getAllNguoiDung(){
            $sql = "SELECT * FROM $this->table";
            return $this->db->select($sql);
        }
        public function getNguoiDungById($id){
            $sql = "SELECT * FROM $this->table WHERE id = '$id'";
            return $this->db->selectOne($sql);
        }
        public function addNguoiDung($data){
            $this->data = $data;
            return $this->db->insert($this->table, $this->data);
        }
        public function updateNguoiDung($id, $data){
            $this->data = $data;
            return $this->db->update($this->table, $this->data, "id = '$id'");
        }
        public function deleteNguoiDung($id){
            return $this->db->delete($this->table, "id = '$id'");
        }
        public function kiemTraDangNhap($email, $password){
            $sql = "SELECT * FROM $this->table WHERE Email = :email AND Matkhau = :password";
            return $this->query($sql, [':email' => $email, ':password' => $password], true)->fetch();
        }
        public function getNguoiDungByEmail($email){
            $sql = "SELECT * FROM {$this->table} WHERE Email = :email";
            return $this->query($sql, [':email' => $email], true)->fetch();
        }
    }
