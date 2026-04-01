<?php
// config/koneksi.php

$host     = "localhost";
$user     = "root";
$password = "";
$database = "db_for_coffe"; // ← SESUAI phpMyAdmin

$koneksi = mysqli_connect($host, $user, $password, $database);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>
