<?php
session_start();
include_once __DIR__ . '/../config/config.php';
include_once __DIR__ . '/../config/database.php';

if (empty($_SESSION['id']) || empty($_SESSION['username'])) {
   header("Location: " . BASE_URL . "auth/login.php");
   exit();
}

$id_user = $_SESSION['id'];
$kode_produk = $_POST['kode_produk'];
$nama_produk = $_POST['nama_produk'];
$id_kategori = $_POST['id_kategori'];
$id_brand = $_POST['id_brand'];
$stok = $_POST['stok'];

$query = $koneksi->prepare("INSERT INTO produk(kode_produk, nama_produk, id_kategori, id_brand, stok, update_by) VALUES (?, ?, ?, ?, ?, ?)");
$query->bind_param("ssiiii", $kode_produk, $nama_produk, $id_kategori, $id_brand, $stok, $id_user);
$query->execute();

header("Location: " . BASE_URL . "produk/produk.php");

?>