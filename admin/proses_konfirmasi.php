<?php
include '../config/koneksi.php';

$id_pesanan = $_POST['id_pesanan'];
$metode     = $_POST['metode'];
$total      = $_POST['total'];

// Ambil user dari pesanan
$q = mysqli_fetch_assoc(mysqli_query($koneksi,
    "SELECT id_user FROM pesanan WHERE id_pesanan='$id_pesanan'"
));

// Insert ke transaksi
mysqli_query($koneksi, "
    INSERT INTO transaksi (id_pesanan, id_user, metode_pembayaran, total_bayar, status)
    VALUES ('$id_pesanan', '{$q['id_user']}', '$metode', '$total', 'paid')
");

// Update pesanan
mysqli_query($koneksi, "
    UPDATE pesanan SET status='done' WHERE id_pesanan='$id_pesanan'
");

header("Location: pesanan.php");
