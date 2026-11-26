<?php
session_start();
include_once __DIR__ . '/../config/config.php';
include_once __DIR__ . '/../config/database.php';

$id_produk = $_POST['id'];
$id_brand = $_POST['id_brand'];
$id_kategori = $_POST['id_kategori'];
$nama_produk = $_POST['nama_produk'];
$kode_produk = $_POST['kode_produk'];
$stok = $_POST['stok'];
$user_id = $_SESSION['id'];

$query = $koneksi->prepare("UPDATE produk SET id_brand = ?, id_kategori = ?, nama_produk = ?, kode_produk = ?, stok = ?, update_by = ? WHERE id = ?");
$query->bind_param("iissiii", $id_brand, $id_kategori, $nama_produk, $kode_produk, $stok, $user_id, $id_produk);
$query->execute();

header("Location: " . BASE_URL . "produk/produk.php");

?>