<?php
    require_once __DIR__ . "/../database/config.php";

    
    class Validation {
        public function check_empty($data, $fields) {

            $errors = [];
            foreach ($fields as $value) {
                if (empty(trim($data[$value] ?? ''))) {
                    $errors[] = "$value is required";
                }
            }

            if (!empty($errors)) {
                $_SESSION["errors"] = $errors;
                return false;
            }
            return true;
        }

        public function check_num($data, $fields) {
            $errors = [];
            foreach ($fields as $value) {
                if (!is_numeric($data[$value] ?? '')) {
                    if ($data[$value] !== '') {
                        $errors[] = "$value is not a number";
                    }
                }
            }

            if (!empty($errors)) {
                $_SESSION["errors"] = $errors;
                return false;
            }
            return true;
	    }

        public function getInt($type, $name) {
            return filter_input($type, $name, FILTER_VALIDATE_INT);
        }
    }
?>