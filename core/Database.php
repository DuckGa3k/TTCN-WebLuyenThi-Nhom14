<?php
    class Database{
        protected $conn;
        function __construct()
        {
            global $db_config;
            $this->conn = Connection::getInstance($db_config);
            // var_dump($this->conn); //nó là một đối tượng PDO
        }
        // Phương thức để lấy một bản ghi duy nhất
        public function selectOne($sql, $params = []) {
            $statement = $this->query($sql, $params, true);
            return $statement->fetch(PDO::FETCH_ASSOC);
        }

        // Phương thức để lấy nhiều bản ghi
        public function select($sql, $params = []) {
            $statement = $this->query($sql, $params, true);
            return $statement->fetchAll(PDO::FETCH_ASSOC);
        }
    }