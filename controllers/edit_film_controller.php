<?php
require_once(__DIR__ . "/../connection.php");

$id = $_GET['id'];
$judul = $_GET['judul'];
$sutradara = $_GET['sutradara'];
$harga = $_GET['harga'];

$statement = $mysqli->prepare("UPDATE film SET judul_film = ?, sutradara = ?, harga_tiket = ? WHERE id_film = ?");
$statement->bind_param('ssii',$judul, $sutradara, $harga, $id);

if ($statement->execute()) {
    header("Location: ../views/main_page.php");
    exit;
} else {
    echo "Gagal edit film: $mysqli->error";
}