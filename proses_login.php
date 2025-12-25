<?php
// proses_login.php - FINAL: Menyimpan User ID
include 'koneksi.php'; 
session_start();

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

$username_aman = mysqli_real_escape_string($koneksi, $username);
$query = "SELECT * FROM user WHERE username='$username_aman' LIMIT 1";
$result = mysqli_query($koneksi, $query);
$user = mysqli_fetch_assoc($result);

if($user) {
    // Gunakan password_verify karena password di DB sudah dihash
    if (password_verify($password, $user['password'])) {
        
        $_SESSION['logged_in'] = TRUE;
        $_SESSION['username'] = $user['username'];
        $_SESSION['level'] = $user['level']; 
        $_SESSION['user_id'] = $user['id']; // <-- Kunci Reservasi/Ulasan
        
        header("location: UTS_PBW-A112415709_MuhammadHikmalAbror.php");
        exit();

    } else {
        echo "<script>alert('Login Gagal: Password salah!'); window.location.href = 'login_register.php';</script>";
    }
} else {
    echo "<script>alert('Login Gagal: Username tidak ditemukan!'); window.location.href = 'login_register.php';</script>";
}
?>