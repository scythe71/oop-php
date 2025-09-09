<?php
    class DbConfig {	
        private const DB_SERVER = 'localhost';
        private const DB_USER = 'root';
        private const DB_PASS = '';
        private const DB_NAME = 'list';
        
        protected $conn;
        
        public function __construct() {
            try {
                mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

                $this->conn = new mysqli(
                    self::DB_SERVER,
                    self::DB_USER,
                    self::DB_PASS,
                    self::DB_NAME
                );
            } catch(mysqli_sql_exception $e) {
                echo "Could not connect to the database!<br>";
                exit;
            }
        }

        public function __destruct() {
            if ($this->conn) {
                $this->conn->close();
            }
        }
    } 
?>