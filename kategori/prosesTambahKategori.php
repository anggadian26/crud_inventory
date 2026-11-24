<?php
include_once __DIR__ . '/../config/config.php';
include_once __DIR__ . '/../config/database.php';

$nama_kategori = $_POST['nama_kategori'];
$deskripsi = $_POST['deskripsi'];

$query = $koneksi->prepare("INSERT INTO kategori(nama_kategori, deskripsi) VALUES (?, ?)");
$query->bind_param("ss", $nama_kategori, $deskripsi);
$query->execute();

header("Location: " . BASE_URL . "kategori/kategori.php");

?>