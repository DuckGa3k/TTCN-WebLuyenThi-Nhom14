<?php
// Base model
    class Model {
        protected $db; // Khai báo thuộc tính để lưu trữ đối tượng Database

        function __construct()
        {
            global $database; // Truy cập đối tượng $database toàn cục đã được khởi tạo trong bootstrap.php

            if ($database instanceof Database) {
                $this->db = $database; // Gán đối tượng Database cho thuộc tính $db của model
            } else {
                // Tùy chọn: xử lý lỗi nếu đối tượng Database không được khởi tạo đúng cách
                error_log("Error: Database instance not properly initialized for Model.");
            }
        }
    }