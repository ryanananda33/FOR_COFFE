<?php
session_start();
include '../config/koneksi.php';

// Proteksi admin
if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// Validasi ID menu
if (!isset($_GET['id'])) {
    header("Location: menu.php");
    exit;
}

$id = (int) $_GET['id'];

// Ambil data menu
$data = mysqli_query($koneksi, "SELECT * FROM menu WHERE id_menu = '$id'");
$menu = mysqli_fetch_assoc($data);

if (!$menu) {
    header("Location: menu.php");
    exit;
}

// Proses update menu
if (isset($_POST['update'])) {
    $nama_menu = mysqli_real_escape_string($koneksi, $_POST['nama_menu']);
    $harga     = (int) $_POST['harga'];
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);

    if ($nama_menu != "" && $harga > 0) {
        mysqli_query($koneksi, "
            UPDATE menu 
            SET nama_menu = '$nama_menu',
                harga = '$harga',
                deskripsi = '$deskripsi'
            WHERE id_menu = '$id'
        ");
        header("Location: menu.php");
        exit;
    } else {
        $error = "Nama menu dan harga wajib diisi!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Menu | Admin For Coffee</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <span class="navbar-brand">Admin For Coffee</span>
        <div>
            <a href="menu.php" class="btn btn-outline-light btn-sm">Kembali</a>
            <a href="../logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Edit Menu</h5>
                </div>

                <div class="card-body">
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger">
                            <?= $error; ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Nama Menu</label>
                            <input type="text" name="nama_menu" class="form-control"
                                   value="<?= $menu['nama_menu']; ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Harga</label>
                            <input type="number" name="harga" class="form-control" min="1"
                                   value="<?= $menu['harga']; ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="3"><?= $menu['deskripsi']; ?></textarea>
                        </div>

                        <div class="d-grid">
                            <button type="submit" name="update" class="btn btn-primary">
                                Update Menu
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- FOOTER -->
<footer class="py-3 text-center">
<small>© 2026 For Coffee. All Rights Reserved.</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
