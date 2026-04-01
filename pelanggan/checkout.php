<?php
session_start();
include '../config/koneksi.php';

// Proteksi
if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'pelanggan') {
    header("Location: ../login.php");
    exit;
}

// Tambah ke cart dari dashboard
if (isset($_POST['id_menu'])) {
    $id_menu = (int)$_POST['id_menu'];
    $jumlah  = (int)$_POST['jumlah'];

    $query = mysqli_query($koneksi, "SELECT * FROM menu WHERE id_menu = $id_menu");
    $menu = mysqli_fetch_assoc($query);

    if ($menu) {
        if (!isset($_SESSION['cart'][$id_menu])) {
            $_SESSION['cart'][$id_menu] = [
                'nama'   => $menu['nama_menu'],
                'harga'  => $menu['harga'],
                'jumlah' => $jumlah
            ];
        } else {
            $_SESSION['cart'][$id_menu]['jumlah'] += $jumlah;
        }
    }
}

// Aksi tombol
if (isset($_GET['aksi'])) {
    $id = (int)$_GET['id'];

    if ($_GET['aksi'] == 'tambah') {
        $_SESSION['cart'][$id]['jumlah']++;
    }

    if ($_GET['aksi'] == 'kurang') {
        $_SESSION['cart'][$id]['jumlah']--;
        if ($_SESSION['cart'][$id]['jumlah'] <= 0) {
            unset($_SESSION['cart'][$id]);
        }
    }

    if ($_GET['aksi'] == 'hapus') {
        unset($_SESSION['cart'][$id]);
    }

    header("Location: checkout.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Checkout | For Coffee</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
    <h4>Checkout Pesanan</h4>

    <?php if (empty($_SESSION['cart'])): ?>
        <div class="alert alert-warning">Keranjang kosong</div>
        <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
    <?php else: ?>

    <table class="table table-bordered text-center">
        <tr>
            <th>Menu</th>
            <th>Harga</th>
            <th>Qty</th>
            <th>Subtotal</th>
            <th>Aksi</th>
        </tr>

        <?php
        $total = 0;
        foreach ($_SESSION['cart'] as $id => $item):
            $subtotal = $item['harga'] * $item['jumlah'];
            $total += $subtotal;
        ?>
        <tr>
            <td><?= $item['nama']; ?></td>
            <td>Rp <?= number_format($item['harga']); ?></td>
            <td><?= $item['jumlah']; ?></td>
            <td>Rp <?= number_format($subtotal); ?></td>
            <td>
                <a href="?aksi=kurang&id=<?= $id; ?>" class="btn btn-sm btn-warning">−</a>
                <a href="?aksi=tambah&id=<?= $id; ?>" class="btn btn-sm btn-success">+</a>
                <a href="?aksi=hapus&id=<?= $id; ?>" class="btn btn-sm btn-danger">🗑️</a>
            </td>
        </tr>
        <?php endforeach; ?>
        <tr>
            <th colspan="3">Total</th>
            <th colspan="2">Rp <?= number_format($total); ?></th>
        </tr>
    </table>

    <form action="proses_checkout.php" method="post">
        <button class="btn btn-primary w-100">
            Checkout Sekarang 
        </button>
    </form>

    <?php endif; ?>
</div>
</body>
</html>
