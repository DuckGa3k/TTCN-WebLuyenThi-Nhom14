<?php
class HocVienModel extends Model{
    private $table = "hocvien";

    public function getAllHocVien(){
        $sql = "SELECT * FROM $this->table";
        return $this->db->query($sql, [], true)->fetchAll();
    }
    public function importFromExcel($data){
        $insertedCount = 0;
        foreach ($data as $row) {
            // Kiểm tra nếu email đã tồn tại thì bỏ qua
            $existing = $this->db->query("SELECT * FROM $this->table WHERE Email = :email", [':email' => $row['Email']], true)->fetch();
            if ($existing) {
                continue; // Bỏ qua nếu email đã tồn tại
            }
            // Chuẩn bị dữ liệu để insert
            $insertData = [
                'Hoten' => $row['Hoten'] ?? '',
                'Email' => $row['Email'] ?? '',
                'SDT' => $row['SDT'] ?? '',
                'Gioitinh' => $row['Gioitinh'] ?? '',
                'Ngaysinh' => $row['Ngaysinh'] ?? '',
                'Malop' => $row['Malop'] ?? '',
                'Trangthai' => $row['Trangthai'] ?? 'Đang hoạt động',
                'Vaitro' => 'Học viên'
            ];
            // Insert vào database
            if ($this->addHocVien($insertData)) {
                $insertedCount++;
            }
        }
        return $insertedCount;
    }
    public function getHocVienById($id){
        $sql = "SELECT * FROM $this->table WHERE Manguoidung = :id";
        $result = $this->db->query($sql, [':id' => $id], true)->fetch();
        return $result ?: null;
    }

    public function addHocVien($data){
        return $this->db->insert($this->table, $data);
    }

    public function updateHocVien($id, $data){
        return $this->db->update($this->table, $data, "Manguoidung = '$id'");
    }

    public function deleteHocVien($id){
        return $this->db->delete($this->table, "Manguoidung = '$id'");
    }
    public function filterHocVien($filters){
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

        return $this->db->query($sql, $params, true)->fetchAll();
    }
}