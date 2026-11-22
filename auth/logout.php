<?php
session_start();
require_once __DIR__ . '/../config/config.php';

// Kosongkan isi session 
$_SESSION= []; 
session_destroy();

header('Location: ' . BASE_URL . 'auth/login.php?pesan=logout')
?>