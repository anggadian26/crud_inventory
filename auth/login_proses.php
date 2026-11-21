<?php
session_start();
require_once __DIR__ . "/../config/config.php";
require_once __DIR__ . "/../config/database.php";

$username = $_POST['username'];
$password = md5($_POST['password']);

$loginQuery = mysqli_query($koneksi, "SELECT id, username, name, password, role 
            FROM users WHERE username = '$username' AND password = '$password' LIMIT 1");

$user = mysqli_fetch_assoc($loginQuery);

if ($user && password_verify($password, $user['password'])){
   $_SESSION['id'] = $user['id'];
   $_SESSION['username'] = $user['username'];
   
   header("Location: " . BASE_URL . "index.php");
   exit;
} else {
   header("Location: " . BASE_URL . "auth/login.php?pesan=gagal");
   exit;
}

?>