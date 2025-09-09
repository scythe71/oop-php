<?php
    session_start();
    require_once "comics.php";

    $crud = new Comics;
    $comics = $crud->getData("comics");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KolonchiRamma | My List</title>
    <link rel="stylesheet" type="text/css" href="../style.css">
    <link rel="icon"  type="image/jpg" href="../images/KR.jpg">
    <link rel="stylesheet" href="../../../assets/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter&display=swap" rel="stylesheet">

    <!-- Tambahkan SweetAlert2 -->
    <script src="../../../assets/js/sweetalert2.all.min.js"></script>
</head>

<body>
    <header class="head-list">
        <div class="nav-left">
            <a href="../index.php">
                <img src="../images/icon.png" alt="KolonchiRamma">
            </a>
        </div>
    </header>

    <div class="my-list">
        <h4>My List</h4>
        <nav>
            <a href="add-list.php" class="btn-add"><i class="fa-solid fa-plus"></i> Add New</a>
        </nav>

        <br>

        <table>
            <thead>
                <tr>
                    <th>COVER</th>
                    <th>
                        <div class="th-flex">
                            <span>NAME</span>
                            <i class="fa-solid fa-sort" onclick="sortTable(1, this)"></i>
                        </div>  
                    </th>
                    <th>
                        <div class="th-flex">
                            <span>STATUS</span>
                            <i class="fa-solid fa-sort" onclick="sortTable(2, this)"></i>
                        </div>  
                    </th>
                    <th>
                        <div class="th-flex">
                            <span>R-STATUS</span>
                            <i class="fa-solid fa-sort" onclick="sortTable(3, this)"></i>
                        </div>  
                    </th>
                    <th>
                        <div class="th-flex">
                            <span>COUNTRY</span>
                            <i class="fa-solid fa-sort" onclick="sortTable(4, this)"></i>
                        </div>  
                    </th>
                    <th>
                        <div class="th-flex">
                            <span>SCORE</span>
                            <i class="fa-solid fa-sort" onclick="sortTable(5, this)"></i>
                        </div>  
                    </th>
                    <th>
                        <div class="th-flex">
                            <span>C-RATE</span>
                            <i class="fa-solid fa-sort" onclick="sortTable(6, this)"></i>
                        </div>  
                    </th>
                    <th>
                        <div class="th-flex">
                            <span>PROG</span>
                            <i class="fa-solid fa-sort" onclick="sortTable(7, this)"></i>
                        </div>  
                    </th>
                    <th></th>
                </tr>
            </thead>
            <tbody id="comic-table">

                <?php
                    foreach ($comics as $key => $comic) {
                        echo "<tr>";

                        echo "<td class='eye-icon'>";
                        echo "<i class='fa-solid fa-eye'
                              onclick='preview(\"". $comic['address'] . "\", \"". $comic['name'] . "\")'></i>";
                        echo "</td>";

                        echo "<td>" . $comic['name']. "</td>";
                        echo "<td>" . $comic['status_comic']. "</td>";
                        echo "<td>" . $comic['status_read']. "</td>";
                        echo "<td>" . $comic['country']. "</td>";
                        echo "<td>" . $comic['score']. "</td>";
                        echo "<td>" . $comic['content_rating']. "</td>";
                        echo "<td>" . $comic['last_chapter']. "</td>";

                        echo "<td class='action-icon'>";
                        echo "<a href='edit-list.php?id=" . $comic['id'] . "'>
                              <i class='fa-solid fa-pen-to-square'></i></a> ";
                        echo "<a href='#' onclick='confirmDelete(" . $comic['id'] .")'>
                              <i class='fa-solid fa-trash'></i></a>";
                        echo "</td>";

                        echo "</tr>";
                    }
                ?>
            </tbody>
        </table>

        <div id="pagination-controls"></div>
    </div>    
 
    <script>
        const rowsPerPage = 8; //menentukan baris yang akan ditampilkan di satu halaman
        const table = document.getElementById("comic-table"); //mengambil data dari id yang ada di html
        let rows = Array.from((table.querySelectorAll("tr"))); //mengambil semua elemen <tr> yang ada di dalam tabel
        const pagination = document.getElementById("pagination-controls"); //mengambil data dari id yang ada di html
        let currentPage = 1; //menginisialisasi nomor halaman saat ini 1
        let totalPages = Math.ceil(rows.length / rowsPerPage); //menghitung total halaman dengan membagi 
                                                               // jumlah baris dengan jumlah baris per halaman

        function showPage(page) {
            currentPage = page;
            let start = (page - 1) * rowsPerPage;
            let end = start + rowsPerPage;
            rows.forEach((row, index) => {
                row.style.display = (index >= start && index < end) ? "" : "none";
            });
            updatePagination();
        }

        function updatePagination() {
            pagination.innerHTML = "";
            const prev = document.createElement("button");
            prev.textContent = "Previous";
            prev.disabled = currentPage === 1;
            prev.onclick = () => showPage(currentPage - 1);

            const next = document.createElement("button");
            next.textContent = "Next"; //salah tidak perhatian prev.textContent = "Next";
            next.disabled = currentPage === totalPages; //prev.disabled 
            next.onclick = () => showPage(currentPage + 1); //prev.onclick

            pagination.appendChild(prev);
            pagination.appendChild(document.createTextNode(` Page ${currentPage} of ${totalPages} `));
            pagination.appendChild(next);
        }

        let sortDirection = -1;
        function sortTable(colIndex, el) {

            document.querySelectorAll(".fa-sort, .fa-sort-up, .fa-sort-down").forEach(icon => {
                icon.classList.remove("fa-sort-up", "fa-sort-down", "sorted");
                icon.classList.add("fa-sort");
            });

            sortDirection = -sortDirection;
            let iconClassToAdd = sortDirection === 1 ? "fa-sort-up" : "fa-sort-down";

            if(el) {
                el.classList.remove("fa-sort");
                el.classList.add(iconClassToAdd, "sorted");
            }

            rows.sort((a, b) => {
                const aText = a.children[colIndex].textContent.trim();
                const bText = b.children[colIndex].textContent.trim();

                if (colIndex === 7) {
                    const aNum = parseFloat(aText);
                    const bNum = parseFloat(bText);

                    if (!isNaN(aNum) && !isNaN(bNum)) {
                        return sortDirection * (aNum - bNum);
                    }

                    const aIsEmptyOrZero = aText === '' || aText === "0";
                    const bIsEmptyOrZero = bText === '' || bText === "0";

                    if (aIsEmptyOrZero && bIsEmptyOrZero) {
                        return sortDirection * aText.localeCompare(bText);
                    }
                    if (aIsEmptyOrZero) {
                        return sortDirection * -1;
                    }
                    if (bIsEmptyOrZero) {
                        return sortDirection * 1;
                    }

                    return sortDirection * aText.localeCompare(bText, undefined, {numeric: true});
                }

                return sortDirection * aText.localeCompare(bText, undefined, {numeric: true});
            });
            rows.forEach(row => table.appendChild(row));
            showPage(1);
        }

        function confirmDelete(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: 'This comic will be permanently deleted.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonColor: '#4a90e2',
                cancelButtonText: 'Cancel'
            }).then(() => {
                window.location.href = 'deletelogic.php?id=' + id;
            })
        }

        function preview(address, name) {
            Swal.fire({
            text: name,
            imageUrl: address,
            imageWidth: 210,
            imageHeight: 300,
            imageAlt: "Preview"
            });
        }

        showPage(1);
        
    </script>
    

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