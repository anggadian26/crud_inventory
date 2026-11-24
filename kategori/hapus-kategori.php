<?php
include_once __DIR__ . '/../config/config.php';
include_once __DIR__ . '/../config/database.php';

session_start();
if (empty($_SESSION['id']) OR empty($_SESSION['username'])) {
   header("Location: " . BASE_URL . "auth/login.php");
   exit();
} else {
   $id = $_GET['id'];

   mysqli_query($koneksi, "DELETE FROM kategori WHERE id = '$id'");

   header("Location: " . BASE_URL . "kategori/kategori.php");
}
?>