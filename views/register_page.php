<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="../style.css">
</head>
<body>

    <div class="container-fluid p-2">
        <div class="row">
            <div class="col-6 vh-100">
                <img class="img-fit" style="height: 100%; width: auto; object-fit: cover;" src="../film.jpg" alt="film">
            </div>
            <div class="col-6 p-4">
                <h2 class="mt-5" style="font-weight: bold;">Register</h3>
                <p class="my-4">Isi semua data dengan benar</p>
                <form action="../controllers/register_controller.php" method="POST">
                    <label class="form-label" for="nama">Nama Lengkap</label>
                    <input class="form-control" type="text" name="nama">
                    <label class="form-label" for="usn">Username</label>
                    <input class="form-control" type="text" name="usn">
                    <label class="form-label" for="pass">Password</label>
                    <input class="form-control" type="password" name="pass">
                    <label class="form-label" for="passconfirm">Konfirmasi Password</label>
                    <input class="form-control" type="password" name="passconfirm">
                    <div class="row my-3 mx-2">
                        <div class="col-auto">
                            <button type="submit" class="btn" style="background-color: darkslategray; color: white;">Register</button>
                        </div>
                        <div class="col-auto">
                            <button href="login_page.php" class="btn" style="background-color: darkslategray; color: white;" disabled>Kembali</button>
                        </div>
                    </div>
                    <p>Sudah punya akun? <a href="login_page.php">Login disini</a></p>
                </form>
            </div>
        </div>
    </div>
    
</body>
</html>