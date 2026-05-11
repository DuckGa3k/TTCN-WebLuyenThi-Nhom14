<?php
    class MonHocModel extends Model{
        private $table = "monhoc";
        private $data;
        public function getAllMonHoc(){
            $sql = "SELECT * FROM $this->table";
            return $this->db->select($sql);
        }
        public function getMonHocById($id){
            $sql = "SELECT * FROM $this->table WHERE id = '$id'";
            return $this->db->selectOne($sql);
        }
        public function addMonHoc($data){
            $this->data = $data;
            return $this->db->insert($this->table, $this->data);
        }
        public function updateMonHoc($id, $data){
            $this->data = $data;
            return $this->db->update($this->table, $this->data, "id = '$id'");
        }
        public function deleteMonHoc($id){
            return $this->db->delete($this->table, "id = '$id'");
        }

    }
