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
            <div class="col-6 p-2">
                <h2 class="mt-5" style="font-weight: bold;">Login</h3>
                <p class="my-4">Masukkan username dan password</p>
                <form action="../controllers/login_controller.php" method="POST">
                    <label class="form-label" for="usn">Username</label>
                    <input class="form-control" type="text" name="usn">
                    <label class="form-label" for="pass">Password</label>
                    <input class="form-control" type="password" name="pass">
                    <div class="row my-3 mx-2">
                        <div class="col-auto">
                            <button type="submit" class="btn" style="background-color: darkslategray; color: white;">Login</button>
                        </div>
                    </div>
                    <p>Belum punya akun? <a href="register_page.php">Daftar disini</a></p>
                    <p style="font-size: small;">Default: admin/admin</p>
                </form>
            </div>
        </div>
    </div>
    
</body>
</html>