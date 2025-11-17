<?php 
require_once(__DIR__ . "/../connection.php");

session_start();
$username = $_SESSION['username'];
$statement = $mysqli->prepare("SELECT * FROM film");
$statement->execute();
$hasil = $statement->get_result();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>
    <nav class="navbar text-white" style="background-color: rgb(23, 60, 94); color: white;">
        <div class="container-fluid">
            <div class="col p-3 mx-auto">
                <h1>Manajemen Film Bioskop</h1>
                <?php 
                echo "<p>Selamat datang, $username | <a href='../controllers/logout_controller.php' style='color: white;'>Logout</a></p>";
                ?>
            </div>
        </div>
    </nav>
    <div class="container-fluid mx-3 mt-5 pe-3">
        <div class="col-auto px-3">
            <a href="tambah_film_page.php" class="btn btn-success">Tambah Film</a>
        </div>
        <div class="mt-3">
            <table class="table border border-light">
                <thead class="text-white" style="background-color: rgb(23, 60, 94);">
                    <tr class="border border-light text-white">
                        <th class="border border-light">ID</th>
                        <th class="border border-light">Judul Film</th>
                        <th class="border border-light">Sutradara</th>
                        <th class="border border-light">Harga Tiket</th>
                        <th class="border border-light">Aksi</th>
                    </tr>
                </thead>
                <tbody class="table table-secondary">
                    <?php
                        $total_harga = 0;
                        while ($row = $hasil->fetch_assoc()) {
                            $total_harga += $row['harga_tiket'];
                            echo "<tr class='border border-light'>";
                            echo "<td class='border border-light text-dark'>" . $row['id_film'] . "</td>";
                            echo "<td class='border border-light text-dark'>" . $row['judul_film'] . "</td>";
                            echo "<td class='border border-light text-dark'>" . $row['sutradara'] . "</td>";
                            echo "<td class='border border-light text-dark'>Rp" . $row['harga_tiket'] . "</td>";
                            echo "<td><a href='edit_page.php?id_film=". $row['id_film'] ."' style='color: darkblue;'>Edit</a> | <a href='../controllers/hapus_controller.php?id_film=" . $row['id_film'] . "' style='color: red;'>Hapus</a></td>";
                            echo "</tr>";
                        }
                        echo "<tr class='border border-light' style='font-weight: bold;'>";
                        echo "<td class='border border-light text-dark' colspan='3'>Total Harga Tiket</td>"; 
                        echo "<td class='border border-light text-dark' colspan='2'>Rp$total_harga</td>"; 
                        echo"</tr>";
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>