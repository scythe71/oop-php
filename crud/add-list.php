<?php
    session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KolonchiRamma | Add List</title>
    <link rel="stylesheet" type="text/css" href="../style.css">
    <link rel="icon"  type="image/jpg" href="../images/KR.jpg">
    <link href="https://fonts.googleapis.com/css2?family=Inter&display=swap" rel="stylesheet">

    <!-- Tambahkan SweetAlert2 -->
    <script src="../../../assets/js/sweetalert2.all.min.js"></script>
</head>

<body>

    <main class="center-wrapper">
        <div class="edit-list">
            <h4>Add List</h4>
            <form action="addlogic.php" method="POST" class="form-grid">
                <div class="form-group">
                    <label for="address">Comic Image: </label>
                    <input type="text" name="address">
                </div>
                <div class="form-group">
                    <label for="name">Comic Name: </label>
                    <input type="text" name="name">
                </div>
                <div class="form-group">
                    <label for="status_comic">Comic Status: </label>
                    <select name="status_comic">
                        <option>On-Going</option>
                        <option>Slow-Going</option>
                        <option>Finished</option>
                        <option>Hiatus</option>
                        <option>Discontinued</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="status_read">Read Status: </label>
                    <select name="status_read">
                        <option>Reading</option>
                        <option>Pending</option>
                        <option>Update</option>
                        <option>Completed</option>
                        <option>Stalled</option>
                        <option>Dropped</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="country">Country: </label>
                    <select name="country">
                        <option>CN</option>
                        <option>JP</option>
                        <option>KR</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="content_rating">Content Rating: </label>
                    <select name="content_rating">
                        <option>High</option>
                        <option>Mid</option>
                        <option>Low</option>
                        <option>None</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="score">Rating Comic: </label>
                    <input type="number" min="0" step="0.5" max="10" name="score">
                </div>
                <div class="form-group">
                    <label for="last_chapter">Progress: </label>
                    <input type="number" name="last_chapter" min="0" max="9999" step="0.5">
                </div>
                <div class="form-group buttons">
                    <input type="submit" name="cancel" value="Cancel">
                    <input type="submit" name="add" value="Save">
                </div>

            </form>
        </div>
    </main>

    <?php
        if (isset($_SESSION['flash_error'])) {

            $message = $_SESSION['flash_error'];
            unset($_SESSION['flash_error']);

            echo "<script>
                Swal.fire('Error!', '$message', 'error');
            </script>";
        }

        if (isset($_SESSION['flash_empty'])) {

            $message = $_SESSION['flash_empty'];
            unset($_SESSION['flash_empty']);

            echo "<script>
                Swal.fire('Error!', '$message', 'error');
            </script>";
        }
        
    include_once "footer.php";
    ?>
</body>
</html>