<?php
class GiaoVienModel extends Model{
    private $table = "giaovien";
    private $data;
    public function getAllGiaoVien(){
        $sql = "SELECT * FROM $this->table";
        return $this->db->select($sql);
    }
    public function getGiaoVienById($id){
        $sql = "SELECT * FROM $this->table WHERE id = '$id'";
        return $this->db->selectOne($sql);
    }
    public function addGiaoVien($data){
        $this->data = $data;
        return $this->db->insert($this->table, $this->data);
    }
    public function updateGiaoVien($id, $data){
        $this->data = $data;
        return $this->db->update($this->table, $this->data, "id = '$id'");
    }
    public function deleteGiaoVien($id){
        return $this->db->delete($this->table, "id = '$id'");
    }
}