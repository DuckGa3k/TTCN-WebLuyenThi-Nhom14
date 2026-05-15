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
         public function getNguoiDungbyEmail($email){
             $sql = "SELECT * FROM $this->table WHERE Email = '$email'";
             return $this->db->selectOne($sql);
         }
         public function getNguoiDungbyRole($role){
             $sql = "SELECT * FROM $this->table WHERE Vaitro = '$role'";
             return $this->db->select($sql);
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
             return $this->db->query($sql, [':email' => $email, ':password' => $password], true)->fetch();
         }
         public function getNguoiDungWithFilters($filters){
             $sql = "SELECT * FROM $this->table WHERE 1=1";
             $params = [];
             if (!empty($filters['Hoten'])) {
                 $sql .= " AND Hoten LIKE :Hoten";
                 $params[':Hoten'] = '%' . $filters['Hoten'] . '%';
             }
             if (!empty($filters['Email'])) {
                 $sql .= " AND Email LIKE :Email";
                 $params[':Email'] = '%' . $filters['Email'] . '%';
             }
             if (!empty($filters['Sdt'])) {
                 $sql .= " AND Sdt LIKE :Sdt";
                 $params[':Sdt'] = '%' . $filters['Sdt'] . '%';
             }
             if (!empty($filters['Malop'])) {
                 $sql .= " AND Malop = :Malop";
                 $params[':Malop'] = $filters['Malop'];
             }
             if (!empty($filters['Trangthai'])) {
                 $sql .= " AND Trangthai = :Trangthai";
                 $params[':Trangthai'] = $filters['Trangthai'];
             }
             if (!empty($filters['Vaitro'])) {
                 $sql .= " AND Vaitro = :Vaitro";
                 $params[':Vaitro'] = $filters['Vaitro'];
             }
             return $this->db->query($sql, $params, true)->fetchAll();
         }
         public function checkExistAccount($username){
             $sql = "SELECT id FROM $this->table WHERE Tendangnhap = :username";
             return $this->db->selectOne($sql, [':username' => $username]) !== null;
         }
         public function updateStatus($id, $status){
             $sql = "UPDATE $this->table SET Trangthai = :status WHERE id = :id";
             $this->db->query($sql, [':status' => $status, ':id' => $id]);
         }
     }