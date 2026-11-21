<?php 
$server = "localhost";
$username = "root";
$password = "dian26";
$database = "inventory_php";

// Koneksi dan memilih database di server
$koneksi = mysqli_connect($server, $username,
$password, $database)
or die(mysqli_connect_error());

?>