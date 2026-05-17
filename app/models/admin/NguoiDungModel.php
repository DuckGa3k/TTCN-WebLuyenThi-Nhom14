<?php
     class NguoiDungModel extends Model{
         private $table = "nguoidung";
         private $data;
         public function getAllNguoiDung(){
             $sql = "SELECT * FROM $this->table";
             return $this->db->query($sql, [], true)->fetchAll();
         }
         public function getNguoiDungById($id){
             $sql = "SELECT * FROM $this->table WHERE Manguoidung = :id";
             $result = $this->db->query($sql, [':id' => $id], true)->fetch();
             return $result ?: null;
         }
         public function getNguoiDungbyEmail($email){
             $sql = "SELECT * FROM $this->table WHERE Email = :email";
             $result = $this->db->query($sql, [':email' => $email], true)->fetch();
             return $result ?: null;
         }
         public function getNguoiDungbyRole($role){
             $sql = "SELECT * FROM $this->table WHERE Vaitro = :role";
             return $this->db->query($sql, [':role' => $role], true)->fetchAll();
         }
         public function addNguoiDung($data){
             $this->data = $data;
             return $this->db->insert($this->table, $this->data);
         }
         public function updateNguoiDung($id, $data){
             $this->data = $data;
             return $this->db->update($this->table, $this->data, "Manguoidung = '$id'");
         }
         public function deleteNguoiDung($id){
             return $this->db->delete($this->table, "Manguoidung = '$id'");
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
         public function checkExistAccount($email){
             $sql = "SELECT Manguoidung FROM $this->table WHERE Email = :email";
             return $this->db->query($sql, [':email' => $email], true)->fetch() !== false;
         }
         public function updateStatus($id, $status){
             $sql = "UPDATE $this->table SET Trangthai = :status WHERE Manguoidung = :id";
             $this->db->query($sql, [':status' => $status, ':id' => $id]);
         }
         public function countQuestionsByTeacher($id){
             $sql = "SELECT COUNT(*) as total FROM cauhoi WHERE Magiaovien = :id";
             $result = $this->db->query($sql, [':id' => $id], true)->fetch();
             return $result['total'] ?? 0;
         }
     }