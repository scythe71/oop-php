<?php
    session_start();
    include "comics.php";
    include "validation.php";

    $crud = new Comics;
    $validation = new Validation;

    $id = $validation->getInt(INPUT_GET, 'id');
    if (!$id) {
        header("Location: my-list.php");
        exit();
    }

    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    $result = $crud->getById("comics", $id);

    if ($result["status"] === "error") {
        echo $result["message"];
    } elseif ($result["status"] === "empty") {
        echo $result["message"];
    } elseif ($result["status"] === "success") {

        $comic = $result["data"];

        $name = $comic["name"];
        $SC = $comic['status_comic'];
        $address = $comic['address'];
        $SR = $comic['status_read'];
        $CR = $comic['country'];
        $content_rating = $comic['content_rating'];
        $score = $comic['score'];
        $last_chapter = $comic["last_chapter"];
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KolonchiRamma | Edit List</title>
    <link rel="stylesheet" type="text/css" href="../style.css">
    <link rel="icon"  type="image/jpg" href="../images/KR.jpg">
    <link href="https://fonts.googleapis.com/css2?family=Inter&display=swap" rel="stylesheet">
</head>
<body>
    <main class="center-wrapper">
    <div class="edit-list">
        <h4>Edit List</h4>
        <form action="editlogic.php" method="POST" class="form-grid">
                <input type="hidden" name="id" value="<?php echo $id ?>">
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token'] ?>">

                <div class="form-group">
                    <label for="address">Comic Image: </label>
                    <input type="text" name="address" 
                    value="<?php echo htmlspecialchars($address) ?>">
                </div>

                <div class="form-group">
                    <label for="name">Comic Name: </label>
                    <input type="text" name="name" 
                    value="<?php echo htmlspecialchars($name) ?>">
                </div>
                <div class="form-group">
                    <label for="status_comic">Comic Status: </label>
                    <select name="status_comic">
                        <option <?php echo htmlspecialchars(($SC == 'On-Going') ? "selected": "")?>>On-Going</option>
                        <option <?php echo htmlspecialchars(($SC == 'Slow-Going') ? "selected": "")?>>Slow-Going</option>
                        <option <?php echo htmlspecialchars(($SC == 'Finished') ? "selected": "")?>>Finished</option>
                        <option <?php echo htmlspecialchars(($SC == 'Hiatus') ? "selected": "")?>>Hiatus</option>
                        <option <?php echo htmlspecialchars(($SC == 'Discontinued') ? "selected": "")?>>Discontinued</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="status_read">Read Status: </label>
                    <select name="status_read">
                        <option <?php echo htmlspecialchars(($SR == 'Reading') ? "selected": "")?>>Reading</option>
                        <option <?php echo htmlspecialchars(($SR == 'Pending') ? "selected": "")?>>Pending</option>
                        <option <?php echo htmlspecialchars(($SR == 'Update') ? "selected": "")?>>Update</option>
                        <option <?php echo htmlspecialchars(($SR == 'Completed') ? "selected": "")?>>Completed</option>
                        <option <?php echo htmlspecialchars(($SR == 'Stalled') ? "selected": "")?>>Stalled</option>
                        <option <?php echo htmlspecialchars(($SR == 'Dropped') ? "selected": "")?>>Dropped</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="country">Country: </label>
                    <select name="country">
                        <option <?php echo htmlspecialchars(($CR == 'CN') ? "selected": "")?>>CN</option>
                        <option <?php echo htmlspecialchars(($CR == 'JP') ? "selected": "")?>>JP</option>
                        <option <?php echo htmlspecialchars(($CR == 'KR') ? "selected": "")?>>KR</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="content_rating">Content Rating: </label>
                    <select name="content_rating">
                        <option <?php echo htmlspecialchars(($content_rating == 'High') ? "selected": "")?>>High</option>
                        <option <?php echo htmlspecialchars(($content_rating == 'Mid') ? "selected": "")?>>Mid</option>
                        <option <?php echo htmlspecialchars(($content_rating == 'Low') ? "selected": "")?>>Low</option>
                        <option <?php echo htmlspecialchars(($content_rating == 'None') ? "selected": "")?>>None</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="score">Rating Comic: </label>
                    <input type="number" min="0" step="0.5" max="10" name="score" 
                    value="<?php echo htmlspecialchars($score) ?>">
                </div>
                <div class="form-group">
                    <label for="last_chapter">Progress: </label>
                    <input type="number" name="last_chapter" min="0" step="0.5" 
                    value="<?php echo htmlspecialchars($last_chapter) ?>">
                </div>
                <div class="form-group buttons">
                    <input type="submit" name="cancel" value="Cancel">
                    <input type="submit" name="save" value="Save">
                </div>
        </form>
    </div>
    </main>

    <?php
        if (isset($_SESSION['flash_success'])) {

            $message = $_SESSION['flash_success'];
            unset($_SESSION['flash_success']);

            echo "<script>
                Swal.fire('Success!', '$message', 'success');
            </script>";
        } 

        if (isset($_SESSION['flash_error'])) {

            $message = $_SESSION['flash_error'];
            unset($_SESSION['flash_error']);

            echo "<script>
                Swal.fire('Error!', '$message', 'error');
            </script>";
        }
        
    include_once "footer.php";
    ?>
</body>
</html>