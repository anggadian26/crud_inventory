<?php

if (session_start() === PHP_SESSION_NONE) {
   session_start();
}

require_once __DIR__ . '/config.php';

if (!isset($_SESSION['id'])) {
   header("Location: " . BASE_URL . "auth/login.php");
}

?>