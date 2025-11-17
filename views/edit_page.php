<?php
require_once(__DIR__ . "/../connection.php");

$prev = $_SERVER['HTTP_REFERER'];
$data = null;
$id = $_GET["id_film"];
$statement = $mysqli->prepare("SELECT * FROM film WHERE id_film = ?");
$statement->bind_param('s', $id);

if ($statement->execute()) {
    $hasil = $statement->get_result();
    $data = $hasil->fetch_object();
    $statement->close();
} else {
    echo "Pengambilan data gagal: $mysqli->error";
    exit;
}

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
                <h1>Edit Film</h1>
                <p>Perbarui Informasi Film</p>
            </div>
        </div>
    </nav>
    <div class="container-fluid m-3">
        <div class="col-auto p-3">
            <form action="../controllers/edit_film_controller.php" method="GET">
                <label class="form-label" for="id">ID Film</label>
                <?php
                    echo "<input class='form-control' type='text' name='id' value='$data->id_film' readonly>";
                    echo "
                    <label class='form-label' for='judul'>Judul Film</label>
                    <input class='form-control' type='text' name='judul' value='$data->judul_film'>
                    <label class='form-label mt-2' for='sutradara'>Sutradara</label>
                    <input class='form-control' type='text' name='sutradara' value='$data->sutradara'>
                    <label class='form-label mt-2' for='harga'>Harga Tiket (Rp)</label>
                    <input class='form-control' type='text' name='harga' value='$data->harga_tiket'>
                    ";
                ?>
                
                <div class="row mt-4">
                    <div class="col-auto">
                        <button class="btn btn-success" type="submit">Simpan</button>
                    </div>
                    <div class="col-auto">
                        <?php
                            echo'<a class="btn btn-secondary" href="'. $prev .'">Kembali</a>';
                        ?>
                        
                    </div>
                </div>
            </form>
        </div>
    </div>
</body>
</html>