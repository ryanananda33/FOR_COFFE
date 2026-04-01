<?php
session_start();
include '../config/koneksi.php';

// Proteksi sederhana
if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}

$id = (int)$_GET['id'];

// Ambil pesanan
$pesanan = mysqli_query($koneksi, "
    SELECT p.*, u.nama
    FROM pesanan p
    JOIN users u ON p.id_user = u.id_user
    WHERE p.id_pesanan = $id
");

$data = mysqli_fetch_assoc($pesanan);

if (!$data) {
    header("Location: dashboard.php");
    exit;
}

// Ambil detail pesanan
$detail = mysqli_query($koneksi, "
    SELECT m.nama_menu, d.jumlah, d.subtotal
    FROM detail_pesanan d
    JOIN menu m ON d.id_menu = m.id_menu
    WHERE d.id_pesanan = $id
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pesanan Berhasil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-body">
            <h4 class="text-center mb-3">Pesanan Berhasil</h4>

            <p class="text-center">
                Nama Pemesan: <strong><?= htmlspecialchars($data['nama']); ?></strong>
            </p>

            <table class="table table-bordered text-center">
                <thead class="table-light">
                    <tr>
                        <th>Menu</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $total = 0;
                    while ($d = mysqli_fetch_assoc($detail)):
                        $total += $d['subtotal'];
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($d['nama_menu']); ?></td>
                        <td><?= $d['jumlah']; ?></td>
                        <td>Rp <?= number_format($d['subtotal']); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
                <tfoot>
                    <tr class="table-success fw-bold">
                        <td colspan="2">Total</td>
                        <td>Rp <?= number_format($total); ?></td>
                    </tr>
                </tfoot>
            </table>

            <div class="alert alert-warning text-center">
                Silakan segera menuju kasir untuk melakukan pembayaran
            </div>

            <div class="text-center">
                <a href="dashboard.php" class="btn btn-success">
                    Kembali ke Menu
                </a>
            </div>
        </div>
    </div>
</div>

</body>
</html>
