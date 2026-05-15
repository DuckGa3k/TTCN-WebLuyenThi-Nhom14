<?php
    class Database{
        protected $conn;
        function __construct()
        {
            global $db_config;
            $this->conn = Connection::getInstance($db_config);
            // var_dump($this->conn); //nó là một đối tượng PDO
        }

        public function query($sql, $params = [], $isFetch = false) {
            $statement = $this->conn->prepare($sql);
            $statement->execute($params);
            return $statement;
        }

        public function select($sql, $params = []) {
            return $this->query($sql, $params)->fetchAll();
        }

        public function selectOne($sql, $params = []) {
            $result = $this->query($sql, $params)->fetch();
            return $result ?: null;
        }

        public function insert($table, $data) {
            $keys = array_keys($data);
            $fields = implode(',', $keys);
            $placeholders = ':' . implode(',:', $keys);
            $sql = "INSERT INTO $table ($fields) VALUES ($placeholders)";
            return $this->query($sql, $data);
        }

        public function update($table, $data, $condition) {
            $updateStr = "";
            foreach ($data as $key => $value) {
                $updateStr .= "$key=:$key,";
            }
            $updateStr = rtrim($updateStr, ',');
            $sql = "UPDATE $table SET $updateStr WHERE $condition";
            return $this->query($sql, $data);
        }

        public function delete($table, $condition) {
            $sql = "DELETE FROM $table WHERE $condition";
            return $this->query($sql);
        }
    }