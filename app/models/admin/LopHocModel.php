<?php
    class LopHocModel extends Model{
        private $table = "lophoc";
        private $data;
        public function __construct(){
            parent::__construct();
            // Ghi đè charset để hỗ trợ tiếng Việt có dấu mà không cần sửa Core
            $this->query("SET NAMES utf8mb4");
        }
        public function getAllLopHoc(){
            $sql = "SELECT * FROM $this->table";
            return $this->db->query($sql, [], true)->fetchAll();
        }
        public function getLopHocById($id){
            $sql = "SELECT * FROM $this->table WHERE Malop = :id";
            $result = $this->db->query($sql, [':id' => $id], true)->fetch();
            return $result ?: null;
        }
        public function addLopHoc($data){
            $this->data = $data;
            return $this->db->insert($this->table, $this->data);
        }
        public function updateLopHoc($id, $data){
            $this->data = $data;
            return $this->db->update($this->table, $this->data, "Malop = '$id'");
        }
        public function updateStatus($id, $status){
            $sql = "UPDATE $this->table SET Trangthai = :status WHERE Malop = :id";
            return $this->db->query($sql, [':status' => $status, ':id' => $id]);
        }
        public function deleteLopHoc($id){
            return $this->db->delete($this->table, "Malop = '$id'");
        }
        public function checkExistClassName($name){
            $sql = "SELECT Malop FROM $this->table WHERE Tenlop = :name";
            return $this->db->query($sql, [':name' => $name], true)->fetch() !== false;
        }
        public function countStudentsInClass($id){
            $sql = "SELECT COUNT(*) as total FROM nguoidung WHERE Malop = :id AND Vaitro = 'Học viên'";
            $result = $this->db->query($sql, [':id' => $id], true)->fetch();
            return $result['total'] ?? 0;
        }
        public function checkSubjectInUse($subjectId) {
            // Kiểm tra xem có lớp học nào đang thuộc môn học này không
            $sql = "SELECT COUNT(*) as total FROM $this->table WHERE Mamonhoc = :id";
            $result = $this->db->query($sql, [':id' => $subjectId], true)->fetch();
            return ($result['total'] ?? 0) > 0;
        }
    }
