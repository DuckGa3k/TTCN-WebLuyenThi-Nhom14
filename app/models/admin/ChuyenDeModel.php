<?php
    class ChuyenDeModel extends Model{
        private $table = "chuyende";
        private $data;
        public function getAllChuyenDe(){
            $sql = "SELECT * FROM $this->table";
            return $this->db->query($sql, [], true)->fetchAll();
        }
        public function getChuyenDeById($id){
            $sql = "SELECT * FROM $this->table WHERE id = :id";
            $result = $this->db->query($sql, [':id' => $id], true)->fetch();
            return $result ?: null;
        }
        public function addChuyenDe($data){
            $this->data = $data;
            return $this->db->insert($this->table, $this->data);
        }
        public function updateChuyenDe($id, $data){
            $this->data = $data;
            return $this->db->update($this->table, $this->data, "id = '$id'");
        }
        public function deleteChuyenDe($id){
            return $this->db->delete($this->table, "id = '$id'");
        }
    }
