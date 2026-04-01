<?php
session_start();
require '../config/koneksi.php';

/* PROTEKSI ADMIN */
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

/* VALIDASI ID */
if (!isset($_GET['id'])) {
    die('ID pesanan tidak ditemukan');
}

$id_pesanan = (int) $_GET['id'];

/* HAPUS DETAIL PESANAN */
mysqli_query($koneksi, "
    DELETE FROM detail_pesanan 
    WHERE id_pesanan = $id_pesanan
");

/* HAPUS PESANAN */
mysqli_query($koneksi, "
    DELETE FROM pesanan 
    WHERE id_pesanan = $id_pesanan
");

/* REDIRECT */
header("Location: pesanan.php");
exit;
