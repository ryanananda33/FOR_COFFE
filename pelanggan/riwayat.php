<?php
session_start();
include '../config/koneksi.php';

// Proteksi halaman
if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'pelanggan') {
    header("Location: ../login.php");
    exit;
}

$id_user = $_SESSION['id_user'];

// Ambil riwayat pesanan pelanggan
$query = mysqli_query($koneksi, "
    SELECT p.id_pesanan, p.total, p.status, p.tanggal,
           m.nama_menu, d.jumlah, d.subtotal
    FROM pesanan p
    JOIN detail_pesanan d ON p.id_pesanan = d.id_pesanan
    JOIN menu m ON d.id_menu = m.id_menu
    WHERE p.id_user = '$id_user'
    ORDER BY p.id_pesanan DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Pesanan | For Coffee</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <span class="navbar-brand"> For Coffee</span>
        <div>
            <a href="dashboard.php" class="btn btn-outline-light btn-sm">Dashboard</a>
            <a href="../logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <h4 class="mb-4">Riwayat Pesanan</h4>

    <?php if (mysqli_num_rows($query) > 0): ?>
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Menu</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    while ($row = mysqli_fetch_assoc($query)):
                    ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= date('d-m-Y H:i', strtotime($row['tanggal'])); ?></td>
                        <td><?= $row['nama_menu']; ?></td>
                        <td><?= $row['jumlah']; ?></td>
                        <td>Rp <?= number_format($row['subtotal']); ?></td>
                        <td class="fw-bold">
                            Rp <?= number_format($row['total']); ?>
                        </td>
                        <td>
                            <?php if ($row['status'] == 'pending'): ?>
                                <span class="badge bg-warning text-dark">Pending</span>
                            <?php else: ?>
                                <span class="badge bg-success">Done</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-warning text-center">
            Belum ada pesanan 
        </div>
    <?php endif; ?>
</div>

<!-- FOOTER -->
<footer class="py-3 text-center">
<small>© 2026 For Coffee. All Rights Reserved.</small>
</footer>