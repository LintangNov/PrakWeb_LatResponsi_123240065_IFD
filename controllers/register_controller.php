<?php 
require_once(__DIR__ . "/../connection.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        
        $username = trim($_POST["usn"]);
        $password = trim($_POST["pass"]);
        $nama_lengkap = trim($_POST["nama"]);
    
        $check = $mysqli->prepare("SELECT id_user FROM users WHERE username = ?");
        $check->bind_param("s",$username);
        $check->execute();
        $result = $check->get_result();
    
        if ($result->num_rows > 0) {
            echo "<script>alert('Username sudah ada!'); </script>";
            header("Location: ../views/register_page.php");
        } else {
            $created_at = date("Y-m-d H:i:s");
    
            $statement = $mysqli->prepare("INSERT INTO users (username, password, nama_lengkap, created_at) VALUES (?,?,?,?)");
            $statement->bind_param("ssss",$username,$password,$nama_lengkap,$created_at);
    
            if ($statement->execute()) {
                echo "<script>alert('Registrasi berhasil!')</script>";
                header("Location: ../views/login_page.php");
            } else {
                echo "Registrasi gagal: " . $mysqli->error;
            }
            $statement->close();
        }
        $check->close();
    } catch (mysqli_sql_exception $e) {
        echo "Registrasi gagal: " . $e;
    }
}

