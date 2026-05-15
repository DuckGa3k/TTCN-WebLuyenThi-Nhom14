<?php
// Base model
    class Model extends Database {
        protected $db; // Khai báo thuộc tính để lưu trữ đối tượng Database

        function __construct()
        {
            parent::__construct(); // Gọi constructor của Database để thiết lập kết nối
            }
        }
    