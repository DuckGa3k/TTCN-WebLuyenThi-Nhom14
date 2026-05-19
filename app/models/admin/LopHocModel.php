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
             $sql = "SELECT lh.*, mh.Tenmonhoc, nd.Hoten as TenGiaoVien, ctgd.Magiaovien,
                            GROUP_CONCAT(DISTINCT ctl.Mahocvien) as StudentIds
                     FROM $this->table lh
                     LEFT JOIN monhoc mh ON lh.Mamonhoc = mh.Mamonhoc
                     LEFT JOIN chitietgiangday ctgd ON lh.Malop = ctgd.Malop
                     LEFT JOIN nguoidung nd ON ctgd.Magiaovien = nd.Manguoidung
                     LEFT JOIN chitietlophoc ctl ON lh.Malop = ctl.Malop
                     GROUP BY lh.Malop
                     ORDER BY lh.Malop DESC";
            return $this->db->query($sql, [], true)->fetchAll();
        }
        public function getLopHocById($id){
            $sql = "SELECT * FROM $this->table WHERE Malop = :id";
            $result = $this->db->query($sql, [':id' => $id], true)->fetch();
            return $result ?: null;
        }
        public function addLopHoc($data){
            $this->data = $data;
            if($this->db->insert($this->table, $this->data)) {
                return $this->db->lastInsertId();
            }
            return false;
        }
        public function updateLopHoc($id, $data){
            $this->data = $data;
            return $this->db->update($this->table, $this->data, "Malop = '$id'");
        }
        public function updateStatus($id, $status){
            $sql = "UPDATE $this->table SET Trangthai = :status WHERE Malop = :id";
            return $this->db->query($sql, [':status' => $status, ':id' => $id]);
        }
         public function updateGiaoVien($classId, $teacherId) {
             // Xóa phân công cũ của lớp này
             $this->db->delete('chitietgiangday', "Malop = '$classId'");
             // Thêm phân công mới
             return $this->db->insert('chitietgiangday', ['Malop' => $classId, 'Magiaovien' => $teacherId]);
         }
         public function syncStudents($classId, $studentIds) {
             // Xóa các liên kết cũ
             $this->db->delete('chitietlophoc', "Malop = '$classId'");
             // Thêm các liên kết mới
             if (!empty($studentIds)) {
                 foreach ($studentIds as $sid) {
                     $this->db->insert('chitietlophoc', [
                         'Malop' => $classId,
                         'Mahocvien' => $sid,
                         'Ngaythamgia' => date('Y-m-d')
                     ]);
                 }
             }
         }
        public function deleteLopHoc($id){
            return $this->db->delete($this->table, "Malop = '$id'");
        }
         public function checkExistClassName($name, $excludeId = null){
             $sql = "SELECT Malop FROM $this->table WHERE Tenlop = :name";
             $params = [':name' => $name];
             if ($excludeId) {
                 $sql .= " AND Malop != :id";
                 $params[':id'] = $excludeId;
             }
             return $this->db->query($sql, $params, true)->fetch() !== false;
        }
        public function countStudentsInClass($id){
            $sql = "SELECT COUNT(*) as total FROM chitietlophoc WHERE Malop = :id";
            $result = $this->db->query($sql, [':id' => $id], true)->fetch();
            return $result['total'] ?? 0;
        }
        public function checkSubjectInUse($subjectId) {
            // Kiểm tra xem có lớp học nào đang thuộc môn học này không
            $sql = "SELECT COUNT(*) as total FROM $this->table WHERE Mamonhoc = :id";
            $result = $this->db->query($sql, [':id' => $subjectId], true)->fetch();
            return ($result['total'] ?? 0) > 0;
        }

        public function getMalopByTenlop($tenlop) {
            $sql = "SELECT Malop FROM $this->table WHERE Tenlop = :tenlop";
            $result = $this->db->query($sql, [':tenlop' => $tenlop], true)->fetch();
            return $result['Malop'] ?? null;
        }
    }
