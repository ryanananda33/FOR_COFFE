<?php
session_start();
include '../config/koneksi.php';

// Proteksi admin
if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// Proses simpan menu
if (isset($_POST['simpan'])) {

    $nama_menu = mysqli_real_escape_string($koneksi, $_POST['nama_menu']);
    $harga     = (int) $_POST['harga'];
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);

    $gambar = null;

    /* ================= VALIDASI ================= */
    if ($nama_menu == "" || $harga <= 0) {
        $error = "Nama menu dan harga wajib diisi!";
    } else {

        /* ================= UPLOAD GAMBAR ================= */
        if (!empty($_FILES['gambar']['name'])) {

            $folder = "../assets/img/";
            if (!is_dir($folder)) {
                mkdir($folder, 0777, true);
            }

            $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg','jpeg','png','webp'];

            if (!in_array($ext, $allowed)) {
                $error = "Format gambar harus JPG, PNG, atau WEBP";
            } else {

                $nama_file = uniqid('menu_') . '.' . $ext;
                $path = $folder . $nama_file;

                if (move_uploaded_file($_FILES['gambar']['tmp_name'], $path)) {
                    $gambar = $nama_file;
                } else {
                    $error = "Gagal upload gambar";
                }
            }
        }

        /* ================= INSERT DATA ================= */
        if (!isset($error)) {
            mysqli_query($koneksi, "
                INSERT INTO menu (nama_menu, harga, deskripsi, gambar)
                VALUES ('$nama_menu', '$harga', '$deskripsi', '$gambar')
            ");

            header("Location: menu.php?success=tambah");
            exit;
        }
    }
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Menu | Admin For Coffee</title>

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
                    <h5 class="mb-0">Tambah Menu</h5>
                </div>

                <div class="card-body">
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger">
                            <?= $error; ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" enctype="multipart/form-data"> 
                        <div class="mb-3">
                            <label class="form-label">Nama Menu</label>
                            <input type="text" name="nama_menu" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Harga</label>
                            <input type="number" name="harga" class="form-control" min="1" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="3"></textarea>
                        </div>

                         <div class="mb-3">
                            <label class="form-label">Gambar</label>
                            <input type="file" name="gambar" class="form-control" min="1" required>
                        </div>

                        <div class="d-grid">
                            <button type="submit" name="simpan" class="btn btn-primary">
                                Simpan Menu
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
