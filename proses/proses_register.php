<?php
session_start();
include '../config/koneksi.php';

// Cegah akses langsung
if (!isset($_POST['register'])) {
    header("Location: ../register.php");
    exit;
}

// Ambil & amankan input
$nama     = trim(mysqli_real_escape_string($koneksi, $_POST['nama']));
$username = trim(mysqli_real_escape_string($koneksi, $_POST['username']));
$password = trim($_POST['password']);

// Validasi sederhana
if ($nama == "" || $username == "" || $password == "") {
    header("Location: ../register.php?error=Semua field wajib diisi");
    exit;
}

// Cek username sudah ada atau belum
$cekUser = mysqli_query(
    $koneksi,
    "SELECT id_user FROM users WHERE username = '$username'"
);

if (mysqli_num_rows($cekUser) > 0) {
    header("Location: ../register.php?error=Username sudah digunakan");
    exit;
}

// Hash password (AMAN)
$passwordHash = password_hash($password, PASSWORD_DEFAULT);

// Simpan ke database (role default = pelanggan)
$sql = "INSERT INTO users (nama, username, password, role)
        VALUES ('$nama', '$username', '$passwordHash', 'pelanggan')";

if (mysqli_query($koneksi, $sql)) {
    header("Location: ../login.php?success=Registrasi berhasil, silakan login");
    exit;
} else {
    header("Location: ../register.php?error=Registrasi gagal");
    exit;
}
