<?php
include_once __DIR__ . '/../config/config.php';
include_once __DIR__ . '/../config/database.php';

$nama_brand = $_POST['nama_brand'];
$deskripsi = $_POST['deskripsi'];

$query = $koneksi->prepare("INSERT INTO brand(nama_brand, deskripsi) VALUES (?, ?)");
$query->bind_param("ss", $nama_brand, $deskripsi);
$query->execute();

header("Location: " . BASE_URL . "brand/brand.php");

?>