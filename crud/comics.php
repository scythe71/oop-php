<?php
    // Using __DIR__ to ensure correct path resolution
    require_once __DIR__ . "/../database/config.php";

    class Comics extends DBConfig {

        public function __construct() {
            parent::__construct();
        }

        // SELECT without condition
        public function getData($table) {
            $query = "SELECT * FROM $table";
            $result = $this->conn->query($query);

            if ($result === false) {
                return false;
            }

            $rows = [];
            while ($row = $result->fetch_assoc()) {
                $rows[] = $row;
            }
            return $rows;
        }

        // INSERT with prepared statements
        public function insert($table, $types, $data) {
            // implode columns and values
            $columns = implode(", ", array_keys($data));
            $params = array_values($data);
            // making placeholders (?,?,?) for prepared statement 
            $placeholders = rtrim(str_repeat("?,", count($data)), ",");

            $query = "INSERT INTO $table ($columns) VALUES ($placeholders)";
            $stmt = $this->conn->prepare($query);

            if (!$stmt) {
                return [
                    "status" => "error",
                    "message" => "Failed to prepare statement! Error: " . $this->conn->error
                ];
            }

            // using ... to unpack array values directly
            // because bind_param requires references, we need to ensure $params are passed correctly
            $stmt->bind_param($types, ...$params);

            $connect = $stmt->execute();

            if (!$connect) {
                $stmt->close();
                return [
                    "status" => "error",
                    "message" => "Failed to insert data! Error: {$stmt->error}"
                ];
            }

            $stmt->close();

            return [
                "status" => "success",
                "message" => "Data added successfully."
                // "data" => $this->conn->insert_id
            ];
        }

        // UPDATE
        public function update($table, $types, $id, $data) {
            $set = [];
            foreach ($data as $key => $value) {
                // wrong $set[] = "$key=$value"; // This is vulnerable to SQL injection AND
                // $set[] = "$key='?'"; // This will literally set the column to the string '?'
                $set[] = "$key=?";
            }
            $setString = implode(", ", $set);

            $query = "UPDATE $table SET $setString WHERE id = ?";
            $stmt = $this->conn->prepare($query);

            if (!$stmt) {
                return [
                    "status" => "error_query",
                    "message" => "Failed to prepare statement! Error: " . $this->conn->error
                ];
            }

            $params = array_values($data);
            $params[] = $id;
            $stmt->bind_param("{$types}i", ...$params);

            $connect = $stmt->execute();
            if (!$connect) {
                $stmt->close();
                return [
                    "status" => "error_update",
                    "message" => "Failed to update data! Error: {$stmt->error}"
                ];
            }
            
            $stmt->close();

            return [
                "status" => "success",
                "message" => "Data update successfully."
                // "data" => $this->conn->insert_id
            ];
        }

        // DELETE
        public function delete($table, $id) {
            $query = "DELETE FROM $table WHERE ID = ?";

            $stmt = $this->conn->prepare($query);
            if (!$stmt) {
                return [
                    "status" => "error",
                    "message" => "Failed to prepare statement! Error: " . $this->conn->error
                ];
            }

            $stmt->bind_param("i", $id);
            $execute = $stmt->execute();

            if (!$execute) {
                $stmt->close();
                return [
                    "status" => "error",
                    "message" => "Failed to delete data! Error: {$stmt->error}"
                ];
            }

            $stmt->close();
            return [
                "status" => "success",
                "message" => "Data delete successfully."
            ];
        }

        // SELECT BY ID
        public function getById($table, $id) {
            $query = "SELECT * FROM $table WHERE id = ?";
            $stmt = $this->conn->prepare($query);

            if (!$stmt) {
                return [
                    "status" => "error",
                    "message" => "Failed to prepare statement! Error: " . $this->conn->error
                ];
            }

            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows < 1) {
                return [
                    "status" => "empty",
                    "message" => "No data available."
                ];
            }

            $comic = $result->fetch_assoc();
            $stmt->close();

            return [
                "status" => "success",
                "data" => $comic
            ];
        }

        public function __destruct() {
            parent::__destruct();
        }
    }
?>