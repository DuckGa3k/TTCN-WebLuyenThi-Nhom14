<?php
class HocVienModel extends Model{
    private $table = "hocvien";

    public function getAllHocVien(){
        $sql = "SELECT * FROM $this->table";
        return $this->db->query($sql, [], true)->fetchAll();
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
}