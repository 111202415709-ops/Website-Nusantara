<?php
// proses_register.php
include 'koneksi.php'; 
session_start();

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if (empty($username) || empty($password)) {
    echo "<script>alert('Username dan Password tidak boleh kosong.'); window.location.href = 'login_register.php';</script>";
    exit();
}

$username_aman = mysqli_real_escape_string($koneksi, $username);
$password_hashed = password_hash($password, PASSWORD_DEFAULT);

// Cek apakah username sudah ada
$check = mysqli_query($koneksi, "SELECT id FROM user WHERE username='$username_aman'");
if (mysqli_num_rows($check) > 0) {
    echo "<script>alert('Pendaftaran Gagal: Username sudah terdaftar.'); window.location.href = 'login_register.php';</script>";
    exit();
}

$query = "INSERT INTO user (username, password, level) VALUES ('$username_aman', '$password_hashed', 'user')";

if (mysqli_query($koneksi, $query)) {
    echo "<script>alert('Pendaftaran Berhasil! Silakan Login.'); window.location.href = 'login_register.php';</script>";
} else {
    echo "<script>alert('Pendaftaran Gagal: " . mysqli_error($koneksi) . "'); window.location.href = 'login_register.php';</script>";
}
?>