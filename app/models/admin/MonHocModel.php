<?php
    class MonHocModel extends Model{
        private $table = "monhoc";
        private $data;
        public function getAllMonHoc(){
            $sql = "SELECT * FROM $this->table";
            return $this->db->query($sql, [], true)->fetchAll();
        }
        public function getMonHocById($id){
            $sql = "SELECT * FROM $this->table WHERE Mamonhoc = :id";
            $result = $this->db->query($sql, [':id' => $id], true)->fetch();
            return $result ?: null;
        }
        public function addMonHoc($data){
            $this->data = $data;
            return $this->db->insert($this->table, $this->data);
        }
        public function updateMonHoc($id, $data){
            $this->data = $data;
            return $this->db->update($this->table, $this->data, "Mamonhoc = '$id'");
        }
        public function deleteMonHoc($id){
            return $this->db->delete($this->table, "Mamonhoc = '$id'");
        }
        public function checkExistSubjectName($name, $id = null){
            $sql = "SELECT Mamonhoc FROM $this->table WHERE Tenmonhoc = :name";
            $params = [':name' => $name];
            if ($id) { $sql .= " AND Mamonhoc != :id"; $params[':id'] = $id; }
            $result = $this->db->query($sql, $params, true)->fetch();
            return $result !== false;
        }
    }
