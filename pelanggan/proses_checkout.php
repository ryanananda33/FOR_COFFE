<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: dashboard.php");
    exit;
}

$id_user = $_SESSION['id_user'];
$total = 0;

// Simpan pesanan
mysqli_query($koneksi, "INSERT INTO pesanan (id_user, total, status)
                        VALUES ($id_user, 0, 'pending')");
$id_pesanan = mysqli_insert_id($koneksi);

// Detail pesanan
foreach ($_SESSION['cart'] as $id_menu => $item) {
    $subtotal = $item['harga'] * $item['jumlah'];
    $total += $subtotal;

    mysqli_query($koneksi, "INSERT INTO detail_pesanan
        (id_pesanan, id_menu, jumlah, subtotal)
        VALUES ($id_pesanan, $id_menu, {$item['jumlah']}, $subtotal)");
}

// Update total
mysqli_query($koneksi, "UPDATE pesanan SET total = $total
                        WHERE id_pesanan = $id_pesanan");

// Bersihkan cart
unset($_SESSION['cart']);

header("Location: sukses.php?id=$id_pesanan");
exit;
