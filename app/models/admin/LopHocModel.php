<?php
    class LopHocModel extends Model{
        private $table = "lophoc";
        private $data;
        public function getAllLopHoc(){
            $sql = "SELECT * FROM $this->table";
            return $this->db->select($sql);
        }
        public function getLopHocById($id){
            $sql = "SELECT * FROM $this->table WHERE id = '$id'";
            return $this->db->selectOne($sql);
        }
        public function addLopHoc($data){
            $this->data = $data;
            return $this->db->insert($this->table, $this->data);
        }
        public function updateLopHoc($id, $data){
            $this->data = $data;
            return $this->db->update($this->table, $this->data, "id = '$id'");
        }
        public function deleteLopHoc($id){
            return $this->db->delete($this->table, "id = '$id'");
        }
    }
