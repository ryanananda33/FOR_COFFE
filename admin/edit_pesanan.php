<?php
session_start();
include '../config/koneksi.php';

/* ===================== PROTEKSI ADMIN ===================== */
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

/* ===================== FUNCTION ===================== */
function updateTotalPesanan($koneksi, $id_pesanan)
{
    mysqli_query($koneksi, "
        UPDATE pesanan
        SET total = (
            SELECT IFNULL(SUM(subtotal), 0)
            FROM detail_pesanan
            WHERE id_pesanan = '$id_pesanan'
        )
        WHERE id_pesanan = '$id_pesanan'
    ");
}

/* ===================== UPDATE QTY ===================== */
if (isset($_POST['update_qty'])) {
    $id_detail = $_POST['id_detail'];
    $jumlah    = (int) $_POST['jumlah'];

    $d = mysqli_fetch_assoc(mysqli_query($koneksi, "
        SELECT d.id_pesanan, m.harga
        FROM detail_pesanan d
        JOIN menu m ON d.id_menu = m.id_menu
        WHERE d.id_detail = '$id_detail'
    "));

    if ($d && $jumlah > 0) {
        $subtotal = $jumlah * $d['harga'];

        mysqli_query($koneksi, "
            UPDATE detail_pesanan
            SET jumlah = '$jumlah', subtotal = '$subtotal'
            WHERE id_detail = '$id_detail'
        ");

        updateTotalPesanan($koneksi, $d['id_pesanan']);
    }

    header("Location: edit_pesanan.php?id=" . $d['id_pesanan']);
    exit;
}

/* ===================== TAMBAH ITEM ===================== */
if (isset($_POST['tambah_item'])) {
    $id_pesanan = $_POST['id_pesanan'];
    $id_menu    = $_POST['id_menu'];
    $jumlah     = (int) $_POST['jumlah'];

    $m = mysqli_fetch_assoc(mysqli_query($koneksi, "
        SELECT harga FROM menu WHERE id_menu = '$id_menu'
    "));

    if ($m && $jumlah > 0) {
        $subtotal = $jumlah * $m['harga'];

        $cek = mysqli_fetch_assoc(mysqli_query($koneksi, "
            SELECT id_detail, jumlah
            FROM detail_pesanan
            WHERE id_pesanan = '$id_pesanan'
              AND id_menu = '$id_menu'
        "));

        if ($cek) {
            $newQty = $cek['jumlah'] + $jumlah;
            $newSub = $newQty * $m['harga'];

            mysqli_query($koneksi, "
                UPDATE detail_pesanan
                SET jumlah = '$newQty', subtotal = '$newSub'
                WHERE id_detail = '{$cek['id_detail']}'
            ");
        } else {
            mysqli_query($koneksi, "
                INSERT INTO detail_pesanan (id_pesanan, id_menu, jumlah, subtotal)
                VALUES ('$id_pesanan', '$id_menu', '$jumlah', '$subtotal')
            ");
        }

        updateTotalPesanan($koneksi, $id_pesanan);
    }

    header("Location: edit_pesanan.php?id=" . $id_pesanan);
    exit;
}

/* ===================== HAPUS ITEM ===================== */
if (isset($_POST['hapus_item'])) {
    $id_detail  = $_POST['id_detail'];
    $id_pesanan = $_POST['id_pesanan'];

    mysqli_query($koneksi, "
        DELETE FROM detail_pesanan WHERE id_detail = '$id_detail'
    ");

    updateTotalPesanan($koneksi, $id_pesanan);

    header("Location: edit_pesanan.php?id=" . $id_pesanan);
    exit;
}

/* ===================== KONFIRMASI PESANAN ===================== */
if (isset($_POST['konfirmasi'])) {
    $id_pesanan = $_POST['id_pesanan'];
    $metode     = $_POST['metode'];

    $p = mysqli_fetch_assoc(mysqli_query($koneksi, "
        SELECT id_user, status, total
        FROM pesanan
        WHERE id_pesanan = '$id_pesanan'
    "));

    if ($p && $p['status'] === 'pending') {
        $cek = mysqli_num_rows(mysqli_query($koneksi, "
            SELECT id_transaksi FROM transaksi WHERE id_pesanan = '$id_pesanan'
        "));

        if ($cek == 0) {
            mysqli_query($koneksi, "
                INSERT INTO transaksi
                (id_pesanan, id_user, metode_pembayaran, total_bayar, status)
                VALUES
                ('$id_pesanan', '{$p['id_user']}', '$metode', '{$p['total']}', 'paid')
            ");

            mysqli_query($koneksi, "
                UPDATE pesanan SET status = 'done'
                WHERE id_pesanan = '$id_pesanan'
            ");
        }
    }

    header("Location: edit_pesanan.php?id=" . $id_pesanan);
    exit;
}

/* ===================== DATA PESANAN ===================== */
$id_pesanan = $_GET['id'];

$pesanan = mysqli_fetch_assoc(mysqli_query($koneksi, "
    SELECT p.*, u.nama
    FROM pesanan p
    JOIN users u ON p.id_user = u.id_user
    WHERE p.id_pesanan = '$id_pesanan'
"));

$detail = mysqli_query($koneksi, "
    SELECT d.*, m.nama_menu, m.harga
    FROM detail_pesanan d
    JOIN menu m ON d.id_menu = m.id_menu
    WHERE d.id_pesanan = '$id_pesanan'
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Pesanan - For Coffee</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

    <!-- HEADER -->
    <div class="card mb-4">
        <div class="card-body">
            <h4>Edit Pesanan</h4>
            <p>
                <strong>Nama Pelanggan :</strong> <?= htmlspecialchars($pesanan['nama']) ?><br>
                <strong>Status :</strong>
                <span class="badge bg-<?= $pesanan['status'] == 'pending' ? 'warning' : 'success' ?>">
                    <?= strtoupper($pesanan['status']) ?>
                </span><br>
                <strong>Total :</strong> Rp <?= number_format($pesanan['total'], 0, ',', '.') ?>
            </p>
        </div>
    </div>

    <!-- TABLE DETAIL PESANAN -->
    <div class="card mb-4">
        <div class="card-header">
            <strong>Detail Pesanan</strong>
        </div>
        <div class="card-body p-0">
            <table class="table table-bordered table-striped mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Menu</th>
                        <th>Harga</th>
                        <th width="160">Jumlah</th>
                        <th>Subtotal</th>
                        <th width="120">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; while ($row = mysqli_fetch_assoc($detail)) : ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['nama_menu']) ?></td>
                        <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                        <td>
                            <form method="post" class="d-flex gap-1">
                                <input type="hidden" name="id_detail" value="<?= $row['id_detail'] ?>">
                                <input type="number" name="jumlah" class="form-control form-control-sm" value="<?= $row['jumlah'] ?>" min="1">
                                <button type="submit" name="update_qty" class="btn btn-sm btn-primary">
                                    Update
                                </button>
                            </form>
                        </td>
                        <td>Rp <?= number_format($row['subtotal'], 0, ',', '.') ?></td>
                        <td>
                            <form method="post" onsubmit="return confirm('Hapus item ini?')">
                                <input type="hidden" name="id_detail" value="<?= $row['id_detail'] ?>">
                                <input type="hidden" name="id_pesanan" value="<?= $id_pesanan ?>">
                                <button type="submit" name="hapus_item" class="btn btn-sm btn-danger">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- TAMBAH ITEM -->
    <div class="card mb-4">
        <div class="card-header">
            <strong>Tambah Menu</strong>
        </div>
        <div class="card-body">
            <form method="post" class="row g-2">
                <input type="hidden" name="id_pesanan" value="<?= $id_pesanan ?>">

                <div class="col-md-6">
                    <select name="id_menu" class="form-select" required>
                        <option value="">-- Pilih Menu --</option>
                        <?php
                        $menu = mysqli_query($koneksi, "SELECT * FROM menu");
                        while ($m = mysqli_fetch_assoc($menu)) :
                        ?>
                        <option value="<?= $m['id_menu'] ?>">
                            <?= $m['nama_menu'] ?> - Rp <?= number_format($m['harga'], 0, ',', '.') ?>
                        </option>
                        <?php endwhile ?>
                    </select>
                </div>

                <div class="col-md-3">
                    <input type="number" name="jumlah" class="form-control" placeholder="Jumlah" min="1" required>
                </div>

                <div class="col-md-3">
                    <button type="submit" name="tambah_item" class="btn btn-success w-100">
                        Tambah
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- KONFIRMASI -->
    <?php if ($pesanan['status'] == 'pending') : ?>
    <div class="card mb-4">
        <div class="card-header">
            <strong>Konfirmasi Pembayaran</strong>
        </div>
        <div class="card-body">
            <form method="post" class="row g-2">
                <input type="hidden" name="id_pesanan" value="<?= $id_pesanan ?>">

                <div class="col-md-6">
                    <select name="metode" class="form-select" required>
                        <option value="">-- Metode Pembayaran --</option>
                        <option value="cash">Cash</option>
                        <option value="transfer">Transfer</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <button type="submit" name="konfirmasi" class="btn btn-primary w-100">
                        Konfirmasi & Selesaikan
                    </button>
                </div>
            </form>
        </div>
    </div>
    <?php endif ?>

    <a href="pesanan.php" class="btn btn-secondary">← Kembali</a>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
