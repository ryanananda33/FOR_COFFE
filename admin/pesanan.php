<?php
session_start();
include '../config/koneksi.php';

// Proteksi admin
if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// Ambil semua pesanan
$query = mysqli_query($koneksi, "
    SELECT 
        p.id_pesanan,
        p.tanggal,
        p.total,
        p.status,
        u.nama
    FROM pesanan p
    JOIN users u ON p.id_user = u.id_user
    ORDER BY p.id_pesanan ASC
");


?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pesanan | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <span class="navbar-brand">Admin For Coffee</span>
         <div>
            <a href="dashboard.php" class="btn btn-outline-light btn-sm">Dashboard</a>
            <a href="../logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <h4>Data Pesanan</h4>

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th width="220">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php $no=1; while($row=mysqli_fetch_assoc($query)): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= date('d-m-Y H:i', strtotime($row['tanggal'])); ?></td>
                    <td><?= $row['nama']; ?></td>
                    <td>Rp <?= number_format($row['total']); ?></td>
                    <td>
                        <span class="badge <?= $row['status']=='pending'?'bg-warning':'bg-success'; ?>">
                            <?= ucfirst($row['status']); ?>
                        </span>
                    </td>
                    <td>
                        <!-- EDIT -->
                        <?php if ($row['status'] == 'pending'): ?>
                            <a href="edit_pesanan.php?id=<?= $row['id_pesanan']; ?>"
                            class="btn btn-primary btn-sm">
                            Edit
                            </a>
                        <?php else: ?>
                            <span class="text-muted">Terkunci</span>
                        <?php endif; ?>


                        <!-- KONFIRMASI -->
                        <?php if($row['status']=='pending'): ?>
                        <button class="btn btn-success btn-sm"
                            data-bs-toggle="modal"
                            data-bs-target="#konfirmasi<?= $row['id_pesanan']; ?>">
                            Konfirmasi
                        </button>
                        <?php endif; ?>

                        <!-- HAPUS -->
                        <a href="hapus_pesanan.php?id=<?= $row['id_pesanan'] ?>"
                         onclick="return confirm('Yakin ingin menghapus pesanan ini?')"
                         class="btn btn-sm btn-danger">
                         Hapus
                        </a>
                    </td>
                </tr>

<!-- ============== MODAL KONFIRMASI ============== -->
<div class="modal fade" id="konfirmasi<?= $row['id_pesanan']; ?>">
<div class="modal-dialog">
<form method="post" action="proses_konfirmasi.php">
<div class="modal-content">
<div class="modal-header bg-success text-white">
    <h5>Konfirmasi Pembayaran</h5>
</div>
<div class="modal-body">
    <input type="hidden" name="id_pesanan" value="<?= $row['id_pesanan']; ?>">
    <input type="hidden" name="total" value="<?= $row['total']; ?>">

    <label>Metode Pembayaran</label>
    <select name="metode" class="form-control" required>
        <option value="cash">Cash</option>
        <option value="transfer">Transfer</option>
    </select>
</div>
<div class="modal-footer">
    <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
    <button class="btn btn-success">Konfirmasi</button>
</div>
</div>
</form>
</div>
</div>

<?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- FOOTER -->
<footer class="py-3 text-center">
<small>© 2026 For Coffee. All Rights Reserved.</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
