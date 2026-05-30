<?php
    class ChuyenDeModel extends Model{
        private $table = "chuyende";
        private $data;
        public function getAllChuyenDe() {
            $sql = "SELECT cd.*, mh.Tenmonhoc 
                    FROM $this->table cd 
                    LEFT JOIN monhoc mh ON cd.Mamonhoc = mh.Mamonhoc 
                    ORDER BY mh.Tenmonhoc ASC, cd.Tenchuyende ASC";
            return $this->db->query($sql, [], true)->fetchAll();
        }
        public function getAllTrinhDo() {
            $sql = "SELECT DISTINCT Tentrinhdo FROM $this->table ORDER BY FIELD(Tentrinhdo, '10/12', '11/12', '12/12')";
            return $this->db->query($sql, [], true)->fetchAll();
        }
        public function getChuyenDeById($id){
            $sql = "SELECT * FROM $this->table WHERE Machuyende = :id";
            $result = $this->db->query($sql, [':id' => $id], true)->fetch();
            return $result ?: null;
        }
        public function addChuyenDe($data){
            $this->data = $data;
            return $this->db->insert($this->table, $this->data);
        }
        public function updateChuyenDe($id, $data){
            $this->data = $data;
            return $this->db->update($this->table, $this->data, "Machuyende = '$id'");
        }
        public function deleteChuyenDe($id){
            return $this->db->delete($this->table, "Machuyende = '$id'");
        }

        public function checkExistTopicName($name, $mamonhoc, $excludeId = null) {
            $sql = "SELECT Machuyende FROM $this->table WHERE Tenchuyende = :name AND Mamonhoc = :mamonhoc";
            $params = [':name' => $name, ':mamonhoc' => $mamonhoc];
            if ($excludeId) {
                $sql .= " AND Machuyende != :id";
                $params[':id'] = $excludeId;
            }
            return $this->db->query($sql, $params, true)->fetch() !== false;
        }

        public function countQuestionsInTopic($id) {
            $sql = "SELECT COUNT(*) as total FROM cauhoi WHERE Machuyende = :id";
            $result = $this->db->query($sql, [':id' => $id], true)->fetch();
            return $result['total'] ?? 0;
        }
    }
