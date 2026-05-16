<?php
    class ChiTietLopHocModel extends Model{
        private $table = "chitietlophoc";
        private $data;
        public function getAllChiTietLopHoc(){
            $sql = "SELECT * FROM $this->table";
            return $this->db->query($sql, [], true)->fetchAll();
        }
        public function getChiTietLopHocById($id){
            $sql = "SELECT * FROM $this->table WHERE id = :id";
            $result = $this->db->query($sql, [':id' => $id], true)->fetch();
            return $result ?: null;
        }
        public function addChiTietLopHoc($data){
            $this->data = $data;
            return $this->db->insert($this->table, $this->data);
        }
        public function updateChiTietLopHoc($id, $data){
            $this->data = $data;
            return $this->db->update($this->table, $this->data, "id = '$id'");
        }
        public function deleteChiTietLopHoc($id){
            return $this->db->delete($this->table, "id = '$id'");
        }
    }
