<?php 
require_once(__DIR__ . "/../connection.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    session_start();

    $username = trim($_POST['usn']);
    $password = trim($_POST['pass']);

    $validate = $mysqli->prepare("SELECT id_user, password, username FROM users WHERE username = ?");
    $validate->bind_param('s',$username);
    $validate->execute();
    $hasil = $validate->get_result();

    if ($hasil->num_rows <1) {
        echo "Username tidak ditemukan.";
    } else {
        $row = $hasil->fetch_assoc();

        if ($password == $row['password']) {
            session_start();
            $_SESSION['username'] = $row['username'];
            header("Location: ../views/main_page.php");
            exit;
        } else {
            echo "Password salah!";
        }
    }
}