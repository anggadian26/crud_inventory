<?php
include_once __DIR__ . '/../config/config.php';
include_once __DIR__ . '/../config/database.php';

$id = $_POST['id'];
$nama_kategori = $_POST['nama_kategori'];
$deskripsi = $_POST['deskripsi'];

$query = $koneksi->prepare("UPDATE kategori SET nama_kategori = ?, deskripsi = ? WHERE id = ?");
$query->bind_param("ssi", $nama_kategori, $deskripsi, $id);
$query->execute();

header("Location: " . BASE_URL . "kategori/kategori.php");

?>