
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
                <h1>Tambah Film Baru</h1>
                <p>Isi Form Untuk Menambahkan Film</p>
            </div>
        </div>
    </nav>
    <div class="container-fluid m-3">
        <div class="col-auto p-3">
            <form action="../controllers/tambah_film_controller.php" method="GET">
                <label class="form-label" for="judul">Judul Film</label>
                <input class="form-control" type="text" name="judul">
                <label class="form-label mt-2" for="sutradara">Sutradara</label>
                <input class="form-control" type="text" name="sutradara">
                <label class="form-label mt-2" for="harga">Harga Tiket (Rp)</label>
                <input class="form-control" type="text" name="harga">
                <div class="row mt-4">
                    <div class="col-auto">
                        <button class="btn btn-success" type="submit">Simpan</button>
                    </div>
                    <div class="col-auto">
                        <button class="btn btn-secondary" type="submit">Kembali</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</body>
</html>