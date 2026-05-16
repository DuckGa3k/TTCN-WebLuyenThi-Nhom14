<?php
    class LopHocModel extends Model{
        private $table = "lophoc";
        private $data;
        public function getAllLopHoc(){
            $sql = "SELECT * FROM $this->table";
            return $this->db->query($sql, [], true)->fetchAll();
        }
        public function getLopHocById($id){
            $sql = "SELECT * FROM $this->table WHERE id = :id";
            $result = $this->db->query($sql, [':id' => $id], true)->fetch();
            return $result ?: null;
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
