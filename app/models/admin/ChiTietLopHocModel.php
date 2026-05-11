<?php
    class ChiTietLopHocModel extends Model{
        private $table = "chitietlophoc";
        private $data;
        public function getAllChiTietLopHoc(){
            $sql = "SELECT * FROM $this->table";
            return $this->db->select($sql);
        }
        public function getChiTietLopHocById($id){
            $sql = "SELECT * FROM $this->table WHERE id = '$id'";
            return $this->db->selectOne($sql);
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
