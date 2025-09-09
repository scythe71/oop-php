<?php
    require_once "../comics.php";
    require_once "../validation.php";

    $crud = new Comics;
    $validation = new Validation;

    $id = $validation->getInt(INPUT_GET, "id");
    if (!$id) {
        header("Location: my-list.php");
        exit();
    }

    $result = $crud->delete("comics", $id);

    if ($result["status"] === "error") {
        echo $result["message"];
    } elseif ($result["status"] === "empty") {
        echo $result["message"];
    } elseif ($result["status"] === "success") {
        header("Location: my-list.php?hapus=1");
    }
?>