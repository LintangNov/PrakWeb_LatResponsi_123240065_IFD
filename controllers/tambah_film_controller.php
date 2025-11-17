<?php 
require_once(__DIR__ . "\..\connection.php");

$judul = $_GET['judul'];
$sutradara = $_GET['sutradara'];
$harga = $_GET['harga'];

try {
    $statement = $mysqli->prepare("INSERT INTO film (judul_film, sutradara, harga_tiket) VALUES (?,?,?)");
    $statement->bind_param('ssi',$judul,$sutradara,$harga);

    if ($statement->execute()) {
        header("Location: ../views/main_page.php");
    } else {
        echo "Input film gagal: $connection->error";
    }
} catch (mysqli_sql_exception $e) {
    throw $e;
}