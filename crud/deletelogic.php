<?php
    session_start();
    require_once "comics.php";
    require_once "validation.php";

    $crud = new Comics;
    $validation = new Validation;

    $id = $validation->getInt(INPUT_GET, "id");
    if (!$id) {
        header("Location: my-list.php");
        exit();
    }

    $comics = $crud->delete("comics", $id);

    if ($comics["status"] === "error") {
        $_SESSION["flash_error"] = $comics["message"];
        header("Location: my-list.php");
        exit();
    } elseif ($comics["status"] === "success") {
        $_SESSION['flash_success'] = $comics["message"];
        header("Location: my-list.php");
        exit();
    }
?>