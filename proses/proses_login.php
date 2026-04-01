<?php
session_start();
include __DIR__ . '/../config/koneksi.php';

// Cegah akses langsung
if (!isset($_POST['login'])) {
    header("Location: ../login.php");
    exit;
}

$username = trim(mysqli_real_escape_string($koneksi, $_POST['username']));
$password = $_POST['password'];

$query = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username' LIMIT 1");

if (mysqli_num_rows($query) == 1) {
    $user = mysqli_fetch_assoc($query);

    // AUTO HASH LOGIC
    if (strlen($user['password']) < 60) {
        // password lama (polos)
        if ($password === $user['password']) {
            $newHash = password_hash($password, PASSWORD_DEFAULT);
            mysqli_query($koneksi, "UPDATE users SET password='$newHash' WHERE id_user='{$user['id_user']}'");
        } else {
            header("Location: ../login.php?error=Password salah");
            exit;
        }
    } else {
        // password sudah hash
        if (!password_verify($password, $user['password'])) {
            header("Location: ../login.php?error=Password salah");
            exit;
        }
    }

    $_SESSION['id_user'] = $user['id_user'];
    $_SESSION['nama']    = $user['nama'];
    $_SESSION['role']    = $user['role'];

    if ($user['role'] == 'admin') {
        header("Location: ../admin/dashboard.php");
    } else {
        header("Location: ../pelanggan/dashboard.php");
    }
    exit;
}

header("Location: ../login.php?error=Username tidak ditemukan");
exit;
