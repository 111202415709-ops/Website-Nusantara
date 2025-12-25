<?php
// admin_dashboard.php - KOREKSI FINAL: Menangani ERROR jika tabel belum ada
session_start();
include 'koneksi.php'; 

// 1. Cek Autentikasi dan Level Akses
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== TRUE || $_SESSION['level'] !== 'admin') {
    header("location: UTS_PBW-A112415709_MuhammadHikmalAbror.php");
    exit();
}

$username = $_SESSION['username'];

// 2. Data Tabel (untuk menghitung jumlah baris)
$tables = [
    'user' => 'Data Pengguna (Login)',
    'destinasi' => 'Destinasi Wisata',
    'paket_perjalanan' => 'Daftar Paket Trip',
    'reservasi' => 'Pemesanan Aktif',
    'transportasi' => 'Opsi Transportasi',
    'pembayaran' => 'Histori Pembayaran',
    'ulasan' => 'Ulasan Pengguna',
    'diskon' => 'Kode Diskon / Promo',
    'galeri_destinasi' => 'Galeri Foto Destinasi',
    'transaksi_log' => 'Log Transaksi'
];

// 3. Query hitungan dengan penanganan error
$summary = [];
foreach ($tables as $table_name => $description) {
    // KOREKSI: Gunakan SHOW TABLES LIKE untuk memastikan tabel ada
    $check_table = mysqli_query($koneksi, "SHOW TABLES LIKE '$table_name'");
    
    if ($check_table && mysqli_num_rows($check_table) > 0) {
        $result = mysqli_query($koneksi, "SELECT COUNT(*) AS count FROM $table_name");
        $count = mysqli_fetch_assoc($result)['count'] ?? 0;
    } else {
        $count = 'N/A'; // Tampilkan N/A jika tabel belum ada
    }
    
    $summary[] = ['name' => $table_name, 'description' => $description, 'count' => $count];
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ADMIN DASHBOARD - Explore Nusantara</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background-color: #eef1f5; color: #333; }
        .header { background-color: #00796b; color: white; padding: 20px 40px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .header h1 { font-size: 24px; margin: 0; }
        .welcome { font-size: 14px; }
        .container { padding: 40px; max-width: 1200px; margin: 0 auto; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; }
        .stat-card { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); transition: transform 0.3s; }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 6px 20px rgba(0,0,0,0.1); }
        .stat-card h3 { color: #009688; font-size: 16px; margin-bottom: 5px; }
        .stat-card p { font-size: 12px; color: #666; }
        .stat-card .count { font-size: 36px; font-weight: 700; color: #333; margin-top: 10px; }
        .logout-btn { background-color: #f44336; color: white; padding: 8px 15px; border-radius: 5px; text-decoration: none; transition: background-color 0.3s; }
        .logout-btn:hover { background-color: #d32f2f; }
        .back-link { display: block; margin-top: 30px; color: #00796b; text-decoration: none; font-weight: 600; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Dashboard Admin - Pengelolaan Data 9 Tabel</h1>
        <div class="user-info">
            <span class="welcome">Selamat datang, <?= htmlspecialchars(strtoupper($username)) ?> (Admin) |</span>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </div>

    <div class="container">
        <h2>Ringkasan Data (9 Tabel Sistem)</h2>
        <p style="margin-bottom: 25px; color: #777;">Data berikut diambil langsung dari MySQL (`db_nusantara`) dan diperbarui secara real-time.</p>

        <div class="stats-grid">
            <?php foreach ($summary as $item): ?>
                <div class="stat-card">
                    <h3><?= htmlspecialchars($item['description']) ?></h3>
                    <p>Tabel: <code><?= $item['name'] ?></code></p>
                    <div class="count"><?= $item['count'] ?></div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <a href="UTS_PBW-A112415709_MuhammadHikmalAbror.php" class="back-link">← Kembali ke Halaman Utama (Frontend)</a>
    </div>
</body>
</html>