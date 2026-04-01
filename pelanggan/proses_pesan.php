<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'pelanggan') {
    header("Location: ../login.php");
    exit;
}

$id_menu = (int) $_POST['id_menu'];
$jumlah  = (int) $_POST['jumlah'];

if ($jumlah <= 0) {
    header("Location: ../pelanggan/pos.php");
    exit;
}

// Ambil menu
$q = mysqli_query($koneksi, "SELECT * FROM menu WHERE id_menu=$id_menu");
$menu = mysqli_fetch_assoc($q);

if (!$menu) {
    header("Location: ../pelanggan/pos.php");
    exit;
}

// Inisialisasi cart
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Jika menu sudah ada di cart
if (isset($_SESSION['cart'][$id_menu])) {
    $_SESSION['cart'][$id_menu]['qty'] += $jumlah;
    $_SESSION['cart'][$id_menu]['subtotal'] =
        $_SESSION['cart'][$id_menu]['qty'] * $menu['harga'];
} else {
    $_SESSION['cart'][$id_menu] = [
        'nama' => $menu['nama_menu'],
        'harga' => $menu['harga'],
        'qty' => $jumlah,
        'subtotal' => $menu['harga'] * $jumlah
    ];
}

header("Location: ../pelanggan/pos.php");
exit;
