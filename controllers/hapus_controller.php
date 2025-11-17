<?php

require_once(__DIR__ . "/../connection.php");

$id = $_GET['id_film'];

$statement = $mysqli->prepare("DELETE from film WHERE id_film = ?");
$statement->bind_param('i',$id);
if ($statement->execute()) {
    header("Location: ../views/main_page.php");
    exit;
} else {
    echo "Hapus gagal: $statement->error";
}