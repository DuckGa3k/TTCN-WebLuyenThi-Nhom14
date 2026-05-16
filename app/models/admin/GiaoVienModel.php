<?php
class GiaoVienModel extends Model{
    private $table = "giaovien";
    private $data;
    public function getAllGiaoVien(){
        $sql = "SELECT * FROM $this->table";
        return $this->db->query($sql, [], true)->fetchAll();
    }
    public function getGiaoVienById($id){
        $sql = "SELECT * FROM $this->table WHERE Manguoidung = :id";
        return $this->db->query($sql, [':id' => $id], true)->fetch();
    }
    public function addGiaoVien($data){
        $this->data = $data;
        return $this->db->insert($this->table, $this->data);
    }
    public function updateGiaoVien($id, $data){
        $this->data = $data;
        return $this->db->update($this->table, $this->data, "Manguoidung = '$id'");
    }
    public function deleteGiaoVien($id){
        return $this->db->delete($this->table, "Manguoidung = '$id'");
    }
}