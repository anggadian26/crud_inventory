<?php
include_once __DIR__ . '/../config/config.php';
include_once __DIR__ . '/../config/database.php';

$id = $_POST['id'];
$nama_brand = $_POST['nama_brand'];
$deskripsi = $_POST['deskripsi'];

$query = $koneksi->prepare("UPDATE brand SET nama_brand = ?, deskripsi = ? WHERE id = ?");
$query->bind_param("ssi", $nama_brand, $deskripsi, $id);
$query->execute();

header("Location: " . BASE_URL . "brand/brand.php");

?>