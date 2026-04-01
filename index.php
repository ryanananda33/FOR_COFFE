<?php
session_start();
include 'config/koneksi.php';

$queryMenu = mysqli_query($koneksi, "SELECT * FROM menu");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>For Coffee</title>

<!-- Bootstrap 5 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

<style>
body {
    font-family: 'Poppins', sans-serif;
}

.hero {
    background: linear-gradient(135deg, #0118D8, #1B56FD);
    color: white;
    padding: 130px 20px;
    text-align: center;
}

.menu-card img {
    height: 300px;
    object-fit: cover;
}

/* ===== KUNJUNGI KAMI ===== */
.kunjungi {
    background: #0118D8;
    color: white;
    padding: 80px 20px;
}

.kunjungi .box {
    background: rgba(255,255,255,0.12);
    border-radius: 15px;
    padding: 40px 20px;
}

.icon-circle {
    width: 55px;
    height: 55px;
    border-radius: 50%;
    background: rgba(0, 0, 0, 0.2);
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 15px;
}

.social-icons a svg {
    transition: transform 0.2s ease, opacity 0.2s ease;
}

.social-icons a:hover svg {
    transform: scale(1.15);
    opacity: 0.85;
}

footer {
    background: #0F0E0E;
    color: #ffffffff;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark navbar-expand-lg fixed-top">
<div class="container">
    <img src="assets/img/logo2.png" width="70">
    <a class="navbar-brand fw-bold ms-2" href="#">For Coffee</a>

    <div class="ms-auto">
        <?php if (isset($_SESSION['id_user'])): ?>
            <a href="<?= $_SESSION['role']=='admin' ? 'admin/dashboard.php' : 'pelanggan/dashboard.php' ?>" 
               class="btn btn-warning btn-sm">Dashboard</a>
            <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
        <?php else: ?>
            <a href="login.php" class="btn btn-outline-light btn-sm">Login</a>
            <a href="register.php" class="btn btn-warning btn-sm">Daftar</a>
        <?php endif; ?>
    </div>
</div>
</nav>

<!-- HERO -->
<section class="hero">
<div class="container mt-5">
    <h1 class="fw-bold">Nikmati Kopi Terbaik Setiap Hari</h1>
    <p class="lead">Pesan kopi favoritmu dengan mudah & cepat</p>
    <a href="#menu" class="btn btn-warning btn-lg mt-3">Lihat Menu</a>
</div>
</section>

<!-- MENU -->
<section class="py-5" id="menu">
<div class="container">
    <h3 class="text-center fw-bold mb-4">Menu</h3>

    <div class="row g-4">
    <?php if (mysqli_num_rows($queryMenu) > 0): ?>
        <?php while ($menu = mysqli_fetch_assoc($queryMenu)): ?>
        <div class="col-md-4">
            <div class="card menu-card shadow h-100">
                <img src="assets/img/<?= $menu['gambar'] ?: 'logo.png'; ?>" class="card-img-top">
                <div class="card-body text-center">
                    <h5><?= $menu['nama_menu']; ?></h5>
                    <p class="text-muted">Rp <?= number_format($menu['harga']); ?></p>

                    <?php if (isset($_SESSION['id_user']) && $_SESSION['role']=='pelanggan'): ?>
                        <a href="pelanggan/dashboard.php?id=<?= $menu['id_menu']; ?>" class="btn btn-dark">Pesan</a>
                    <?php else: ?>
                        <small class="text-muted">Login untuk memesan</small>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p class="text-center">Menu belum tersedia.</p>
    <?php endif; ?>
    </div>
</div>
</section>

<!-- KUNJUNGI KAMI -->
<section class="kunjungi text-center">
<div class="container">
    <h2 class="fw-bold mb-5">Kunjungi Kami!</h2>

    <div class="box">
        <div class="row">

            <div class="col-md-4 mb-4">
                <div class="icon-circle">
                    <img src="assets/img/lokasi.svg" width="28">
                </div>
                <h5>Lokasi</h5>
                <p>
                    Jl. Gandasoli–Ragawacana No 0772<br>
                    Kec. Kramatmulya, Kab. Kuningan
                </p>
            </div>

            <div class="col-md-4 mb-4">
                <div class="icon-circle">
                    <img src="assets/img/jam.svg" width="28">
                </div>
                <h5>Jam Operasional</h5>
                <p>
                    Weekday : 09.00 – 22.00<br>
                    Weekend : 08.00 – 23.00
                </p>
            </div>

            <div class="col-md-4 mb-4">
                <div class="icon-circle">
                    <img src="assets/img/kontak.svg" width="28">
                </div>
                <h5>Kontak</h5>
                <p>
                    Telp: 0814-6114-3708<br>
                    Email: forcoffee@gmail.com
                </p>
            </div>

            <!-- FOLLOW US -->
            <div class="col-12 mt-4">
                <h5 class="fw-semibold mb-3">Follow Us</h5>

                <div class="social-icons d-flex justify-content-center gap-4">

                    <!-- Instagram -->
                    <a href="https://www.instagram.com/for_coffee.id" target="_blank" class="text-white">
                            <img src="assets/img/instagram.svg" width="28">
                    </a>

                    <!-- TikTok -->
                    <a href="https://www.tiktok.com/@for_coffee.id" target="_blank" class="text-white">
                         <img src="assets/img/tiktok.svg" width="28">
                    </a>

                </div>
            </div>

        </div>
    </div>
</div>
</section>

<!-- FOOTER -->
<footer class="py-3 text-center">
<small>© 2026 For Coffee. All Rights Reserved.</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
