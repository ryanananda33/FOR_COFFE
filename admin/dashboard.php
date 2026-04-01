<?php
session_start();
include '../config/koneksi.php';

// Proteksi halaman admin
if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// Hitung data
$totalMenu     = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM menu"));
$totalPesanan  = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM pesanan"));
$pesananPending = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM pesanan WHERE status='pending'"));
$pesananDone    = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM pesanan WHERE status='done'"));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin | For Coffee</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <span class="navbar-brand">Admin For Coffee</span>
        <a href="../logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
</nav>

<div class="container mt-4">
    <h4 class="mb-4">Dashboard Admin</h4>

    <div class="row">
        <div class="col-md-3 mb-3">
            <div class="card shadow text-center">
                <div class="card-body">
                    <h6>Total Menu</h6>
                    <h3><?= $totalMenu; ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card shadow text-center">
                <div class="card-body">
                    <h6>Total Pesanan</h6>
                    <h3><?= $totalPesanan; ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card shadow text-center">
                <div class="card-body">
                    <h6>Pesanan Pending</h6>
                    <h3 class="text-warning"><?= $pesananPending; ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card shadow text-center">
                <div class="card-body">
                    <h6>Pesanan Selesai</h6>
                    <h3 class="text-success"><?= $pesananDone; ?></h3>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <a href="menu.php" class="btn btn-danger me-2">Kelola Menu</a>
        <a href="pesanan.php" class="btn btn-primary">Data Pesanan</a>
    </div>
</div>

<!-- FOOTER -->
<footer class="py-3 text-center">
<small>© 2026 For Coffee. All Rights Reserved.</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
