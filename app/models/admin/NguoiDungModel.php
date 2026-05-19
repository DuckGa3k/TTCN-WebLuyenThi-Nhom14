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
             if($this->db->insert($this->table, $this->data)) {
                 return $this->db->lastInsertId(); // Trả về ID vừa tạo để gán lớp
             }
             return false;
         }
         public function assignClasses($hocvienId, $listLop) {
             foreach($listLop as $malop) {
                 $this->db->insert('chitietlophoc', [
                    'Malop' => $malop, 
                    'Mahocvien' => $hocvienId, 
                    'Ngaythamgia' => date('Y-m-d')
                 ]);
             }
         }
         public function syncClasses($hocvienId, $listLop) {
             // Xóa các liên kết cũ
             $this->db->delete('chitietlophoc', "Mahocvien = '$hocvienId'");
             // Thêm các liên kết mới
             $this->assignClasses($hocvienId, $listLop);
         }
         public function updateNguoiDung($id, $data){
             // Sử dụng trực tiếp tham số $data truyền vào
             return $this->db->update($this->table, $data, "Manguoidung = '$id'");
         }
         public function deleteNguoiDung($id){
             // 1. Xóa các liên kết lớp học của học viên này trong bảng chitietlophoc trước
             $this->db->delete('chitietlophoc', "Mahocvien = '$id'");

             // 2. Nếu người dùng là giáo viên, xóa liên kết trong bảng chitietgiangday
             $this->db->delete('chitietgiangday', "Magiaovien = '$id'");

             return $this->db->delete($this->table, "Manguoidung = '$id'");
         }
         public function kiemTraDangNhap($email, $password){
             $sql = "SELECT * FROM $this->table WHERE Email = :email AND Matkhau = :password";
             return $this->db->query($sql, [':email' => $email, ':password' => $password], true)->fetch();
         }
         public function getNguoiDungWithFilters($filters){
             $sql = "SELECT t.*, GROUP_CONCAT(lh.Tenlop SEPARATOR ', ') as Tenlop, GROUP_CONCAT(lh.Malop) as ClassIds 
                     FROM $this->table t 
                     LEFT JOIN chitietlophoc ctl ON t.Manguoidung = ctl.Mahocvien
                     LEFT JOIN lophoc lh ON ctl.Malop = lh.Malop
                     WHERE 1=1";
             $params = [];
             if (!empty($filters['Hoten'])) {
                 $sql .= " AND t.Hoten LIKE :Hoten";
                 $params[':Hoten'] = '%' . $filters['Hoten'] . '%';
             }
             if (!empty($filters['Email'])) {
                 $sql .= " AND t.Email LIKE :Email";
                 $params[':Email'] = '%' . $filters['Email'] . '%';
             }
             if (!empty($filters['Sdt'])) {
                 $sql .= " AND t.SDT LIKE :Sdt";
                 $params[':Sdt'] = '%' . $filters['Sdt'] . '%';
             }
             if (!empty($filters['Malop'])) {
                 $sql .= " AND ctl.Malop = :Malop";
                 $params[':Malop'] = $filters['Malop'];
             }
             if (!empty($filters['Trangthai'])) {
                 $sql .= " AND t.Trangthai = :Trangthai";
                 $params[':Trangthai'] = $filters['Trangthai'];
             }
             if (!empty($filters['Gioitinh'])) {
                 $sql .= " AND t.Gioitinh = :Gioitinh";
                 $params[':Gioitinh'] = $filters['Gioitinh'];
             }
             if (!empty($filters['Ngaysinh'])) {
                 $sql .= " AND t.Ngaysinh = :Ngaysinh";
                 $params[':Ngaysinh'] = $filters['Ngaysinh'];
             }
             if (!empty($filters['Vaitro'])) {
                 $sql .= " AND t.Vaitro = :Vaitro";
                 $params[':Vaitro'] = $filters['Vaitro'];
             }
         $sql .= " GROUP BY t.Manguoidung";

             if (!empty($filters['Sort'])) {
                 if ($filters['Sort'] === 'newest') {
                     $sql .= " ORDER BY t.Ngaytao DESC";
                 } elseif ($filters['Sort'] === 'oldest') {
                     $sql .= " ORDER BY t.Ngaytao ASC";
                 }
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