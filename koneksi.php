<?php
// koneksi.php - KODE FINAL DENGAN 9 TABEL TANPA FOREIGN KEY

$server = "localhost";    
$user = "root";          
$pass = "";              
$database = "db_nusantara"; 

$koneksi = mysqli_connect($server, $user, $pass, $database);

if (!$koneksi) { 
	die("Koneksi Database Gagal: " . mysqli_connect_error()); 
}


// 1. QUERY PEMBUATAN 9 TABEL (TANPA FK)


$queries_create_table = [
    "CREATE TABLE IF NOT EXISTS user (
        id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        level VARCHAR(10) NOT NULL DEFAULT 'user'
    )",
    "CREATE TABLE IF NOT EXISTS destinasi (
        id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
        nama_destinasi VARCHAR(100) NOT NULL UNIQUE,
        pulau VARCHAR(50),
        deskripsi TEXT
    )",
    "CREATE TABLE IF NOT EXISTS paket_perjalanan (
        id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
        destinasi_id INT(11) NOT NULL,
        nama_paket VARCHAR(100) NOT NULL,
        harga INT(11) NOT NULL,
        durasi_hari INT(11),
        variasi_tambahan TEXT
    )",
    "CREATE TABLE IF NOT EXISTS transportasi (
        id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
        destinasi_id INT(11) NOT NULL,
        jenis_kendaraan VARCHAR(50) NOT NULL,
        harga_tiket INT(11) NOT NULL,
        detail VARCHAR(255)
    )",
    "CREATE TABLE IF NOT EXISTS reservasi (
        id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
        user_id INT(11) NOT NULL,
        paket_id INT(11) NOT NULL,
        total_harga INT(11) NOT NULL,
        tanggal_reservasi DATE NOT NULL,
        jumlah_orang INT(5) NOT NULL,
        status VARCHAR(20) DEFAULT 'Pending'
    )",
    "CREATE TABLE IF NOT EXISTS pembayaran (
        id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
        reservasi_id INT(11) NOT NULL UNIQUE,
        metode VARCHAR(50) NOT NULL,
        jumlah_bayar INT(11) NOT NULL,
        tanggal_bayar DATETIME DEFAULT CURRENT_TIMESTAMP,
        status_pembayaran VARCHAR(20) NOT NULL DEFAULT 'Belum Lunas'
    )",
    "CREATE TABLE IF NOT EXISTS ulasan (
        id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
        user_id INT(11) NOT NULL,
        paket_id INT(11) NOT NULL,
        rating INT(1),
        komentar TEXT,
        tanggal_ulasan DATETIME DEFAULT CURRENT_TIMESTAMP
    )",
    "CREATE TABLE IF NOT EXISTS diskon (
        id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
        kode_diskon VARCHAR(50) NOT NULL UNIQUE,
        persentase DECIMAL(5,2) NOT NULL,
        tanggal_kadaluarsa DATE
    )",
    "CREATE TABLE IF NOT EXISTS galeri_destinasi (
        id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
        destinasi_id INT(11) NOT NULL,
        nama_file VARCHAR(255) NOT NULL,
        keterangan VARCHAR(255)
    )"
];

foreach ($queries_create_table as $query) {
    mysqli_query($koneksi, $query);
}


// 2. SEEDING (ISI DATA AWAL)


// --- User Admin: hikmal/123456 ---
$check_user = mysqli_query($koneksi, "SELECT COUNT(*) FROM user WHERE username='hikmal'");
if (mysqli_fetch_row($check_user)[0] == 0) {
    $password_hashed = password_hash('123456', PASSWORD_DEFAULT);
    mysqli_query($koneksi, "INSERT INTO user (username, password, level) VALUES 
        ('hikmal', '$password_hashed', 'admin'),
        ('farhan', '$password_hashed', 'user')
    ");
}

// --- Destinasi, Paket, Transportasi & Galeri ---
$check_destinasi = mysqli_query($koneksi, "SELECT COUNT(*) FROM destinasi");
$row_count = mysqli_fetch_row($check_destinasi)[0];

if ($row_count == 0) {
    mysqli_query($koneksi, "INSERT INTO destinasi (id, nama_destinasi, pulau, deskripsi) VALUES 
        (1, 'Bali', 'Pulau Dewata', 'Pusat seni, budaya, dan pantai eksotis di Indonesia.'),
        (2, 'Gunung Bromo', 'Jawa Timur', 'Kawasan vulkanik yang terkenal dengan pemandangan matahari terbit.'),
        (3, 'Raja Ampat', 'Papua Barat Daya', 'Gugusan pulau dengan keanekaragaman hayati laut terkaya di dunia.')
    ");
    
    mysqli_query($koneksi, "INSERT INTO paket_perjalanan (destinasi_id, id, nama_paket, harga, durasi_hari, variasi_tambahan) VALUES
        (1, 101, 'Paket Spiritual & Pantai', 4500000, 4, 'Penerbangan Bisnis, Hotel Bintang 5'),
        (2, 102, 'Paket Sunrise Adventure', 2800000, 2, 'Jeep 4x4 Pribadi, Penginapan Premium'),
        (3, 103, 'Paket Diving Eksklusif', 9500000, 5, 'Sewa alat selam premium, Kapal Speedboat Khusus')
    ");

    mysqli_query($koneksi, "INSERT INTO transportasi (destinasi_id, jenis_kendaraan, harga_tiket, detail) VALUES
        (1, 'Pesawat', 1500000, 'Tiket pesawat PP Jakarta-Denpasar'),
        (2, 'Kereta', 350000, 'Tiket Kereta PP Surabaya-Malang'),
        (3, 'Kapal Cepat', 800000, 'Tiket Ferry Waisai-Sorong')
    ");

    mysqli_query($koneksi, "INSERT INTO diskon (kode_diskon, persentase, tanggal_kadaluarsa) VALUES
        ('NEWUSER10', 10.00, '2026-12-31'),
        ('BROADBAND25', 25.00, '2026-06-30')
    ");

    mysqli_query($koneksi, "INSERT INTO galeri_destinasi (destinasi_id, nama_file, keterangan) VALUES
        (1, 'Bali.webp', 'Pantai Kuta'),
        (2, 'bromo.webp', 'Kawah Bromo'),
        (3, 'Raja_Ampat.webp', 'Pulau Pianemo')
    ");
}
?>