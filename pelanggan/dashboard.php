<?php
session_start();
include '../config/koneksi.php';

// Proteksi halaman
if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'pelanggan') {
    header("Location: ../login.php");
    exit;
}

// ===============================
// LOGIKA TAMBAH KE CART
// ===============================
if (isset($_POST['id_menu'], $_POST['jumlah'])) {
    $id_menu = (int)$_POST['id_menu'];
    $jumlah  = (int)$_POST['jumlah'];

    if ($jumlah > 0) {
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

    // Supaya tidak resubmit saat refresh
    header("Location: dashboard.php");
    exit;
}

// Ambil menu
$queryMenu = mysqli_query($koneksi, "SELECT * FROM menu");

// Hitung total item cart
$totalItem = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $totalItem += $item['jumlah'];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Pelanggan | For Coffee</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="bg-light">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">For Coffee</a>

        <div class="ms-auto d-flex align-items-center">
            <!-- ICON CART -->
            <a href="checkout.php" class="btn btn-success me-3">
                🛒 Keranjang (<?= $totalItem; ?>)
            </a>

               <a href="riwayat.php" class="btn btn-warning me-3">
                Riwayat Pesanan
            </a>

            <span class="text-white me-2">
                Halo, <strong><?= $_SESSION['nama']; ?></strong>
            </span>

            <a href="../logout.php" class="btn btn-danger btn-sm">
                Logout
            </a>
        </div>
    </div>
</nav>

<!-- CONTENT -->
<div class="container my-4">
    <h4 class="mb-4">Daftar Menu</h4>

    <div class="row g-4">
        <?php if (mysqli_num_rows($queryMenu) > 0): ?>
            <?php while ($menu = mysqli_fetch_assoc($queryMenu)): ?>
                <div class="col-md-3">
                    <div class="card h-100 shadow-sm">
                        <img src="../assets/img/<?= $menu['gambar'] ?: 'logo.png'; ?>"
                             class="card-img-top menu-img">

                        <div class="card-body text-center">
                            <h5><?= $menu['nama_menu']; ?></h5>
                            <p class="fw-bold text-success">
                                Rp <?= number_format($menu['harga']); ?>
                            </p>

                            <!-- TAMBAH KE CART (TIDAK PINDAH HALAMAN) -->
                            <form method="post">
                                <input type="hidden" name="id_menu" value="<?= $menu['id_menu']; ?>">

                                <input type="number"
                                       name="jumlah"
                                       class="form-control mb-2"
                                       min="1"
                                       value="1"
                                       required>

                                <button type="submit" class="btn btn-primary btn-sm w-100">
                                    Tambah ke Keranjang
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="text-center">Menu belum tersedia.</p>
        <?php endif; ?>
    </div>
</div>

<!-- FOOTER -->
<footer class="py-3 text-center">
<small>© 2026 For Coffee. All Rights Reserved.</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
