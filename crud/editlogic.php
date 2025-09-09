<?php
    session_start();
    require_once "comics.php";
    require_once "validation.php";

    $crud = new Comics;
    $validation = new Validation;

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        if(isset($_POST["save"])) {
            if (isset($_POST['csrf_token']) && $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
                die("CSRF token mismatch!");
            }
            $id = $validation->getInt(INPUT_POST, 'id');

            $name = $_POST['name'] ?? '';
            $address = $_POST['address'] ?? '';
            $status_comic = $_POST["status_comic"] ?? '';
            $status_read = $_POST["status_read"] ?? '';
            $country = $_POST["country"] ?? '';
            $content_rating = $_POST["content_rating"] ?? '';
            $last_chapter = $_POST["last_chapter"] ?? '';
            $score = $_POST["score"] ?? '';

            $isValid = $validation->check_empty($_POST, ["name", "status_comic", "status_read", "country", "content_rating"]);
            $isNumber = $validation->check_num($_POST, ["last_chapter", "score"]);

            if (!$isValid) {
                $_SESSION['flash_empty'] = "You have empty fields!";
                header("Location: add-list.php");
                exit;
            } elseif (!$isNumber) {
                $_SESSION['flash_error'] = "Rating Comic and Progress must be numbers!";
                header("Location: add-list.php");
                exit;
            } else {
                $comics = $crud->update("comics", "sssssdds", $id, [
                    "name"              => $name,
                    "status_comic"      => $status_comic,
                    "status_read"       => $status_read,
                    "country"           => $country,
                    "content_rating"    => $content_rating,
                    "score"             => $score,
                    "last_chapter"      => $last_chapter,
                    "address"           => $address
                ]);

                
                if ($comics["status"] === "error") {
                    $_SESSION['flash_error'] = $comics["message"];
                    header("Location: edit-list.php?id=$id");
                    exit();
                } elseif ($comics["status"] === "success") {
                    $_SESSION['flash_success'] = $comics["message"];
                    header("Location: my-list.php");
                    exit();
                }
            } 
        } else if(isset($_POST["cancel"])) {
            header("Location: my-list.php");
            die();
        }
    }
?>