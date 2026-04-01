<?php
session_start();
include '../config/koneksi.php';

// Proteksi admin
if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// Validasi ID pesanan
if (!isset($_GET['id'])) {
    header("Location: pesanan.php");
    exit;
}

$id_pesanan = (int) $_GET['id'];

// Cek pesanan
$cek = mysqli_query($koneksi, "
    SELECT * FROM pesanan 
    WHERE id_pesanan = '$id_pesanan' AND status = 'pending'
");

if (mysqli_num_rows($cek) == 0) {
    header("Location: pesanan.php");
    exit;
}

// Update status pesanan
mysqli_query($koneksi, "
    UPDATE pesanan 
    SET status = 'done'
    WHERE id_pesanan = '$id_pesanan'
");

// Redirect kembali
header("Location: pesanan.php?success=1");
exit;
?>
