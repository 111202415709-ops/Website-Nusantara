<?php
// destinasi.php - KODE FINAL DENGAN DEBUGGING EKSTREM UNTUK RESERVASI
session_start();
include 'koneksi.php'; 

// 1. Cek Autentikasi dan Debugging User ID
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== TRUE) {
    header("location: login_register.php");
    exit();
}

$user_id = $_SESSION['user_id'] ?? null; 
$username = $_SESSION['username'];

// DEBUGGING KRITIS: Jika user_id kosong, kita tidak bisa reservasi.
if (!$user_id) {
    echo "<script>alert('ERROR Sesi Kritis: User ID tidak ditemukan (Nilai: " . var_export($user_id, true) . "). Mohon login ulang.'); window.location.href='logout.php';</script>";
    exit();
}


// --- 2. LOGIKA RESERVASI (Mengisi tabel reservasi & pembayaran) ---
if (isset($_POST['submit_reservasi'])) {
    
    $paket_id = (int)$_POST['paket_id'];
    $jumlah_orang = (int)$_POST['jumlah_orang'];
    $tanggal_reservasi = mysqli_real_escape_string($koneksi, $_POST['tanggal_reservasi']);
    
    // DEBUGGING INPUT: Periksa apakah input utama valid
    if ($paket_id <= 0 || $jumlah_orang <= 0 || empty($tanggal_reservasi)) {
        echo "<script>alert('ERROR INPUT: Data Reservasi tidak lengkap atau tidak valid.');</script>";
        exit();
    }
    
    // Ambil harga paket
    $query_harga = mysqli_query($koneksi, "SELECT harga FROM paket_perjalanan WHERE id = $paket_id");
    $harga_paket = mysqli_fetch_assoc($query_harga)['harga'] ?? 0;
    
    if ($harga_paket <= 0) {
        echo "<script>alert('ERROR LOGIKA: Harga Paket ID $paket_id tidak ditemukan atau nol.');</script>";
        exit();
    }

    $total_harga = $harga_paket * $jumlah_orang;
    
    mysqli_begin_transaction($koneksi);

    try {
        // 1. Masukkan ke tabel RESERVASI
        $query_reservasi = "INSERT INTO reservasi (user_id, paket_id, total_harga, tanggal_reservasi, jumlah_orang, status) 
                            VALUES ('$user_id', '$paket_id', '$total_harga', '$tanggal_reservasi', '$jumlah_orang', 'Pending')";
        
        if (!mysqli_query($koneksi, $query_reservasi)) {
            // Tampilkan error SQL yang menyebabkan kegagalan input
            throw new Exception("Gagal input reservasi: " . mysqli_error($koneksi));
        }

        $reservasi_id = mysqli_insert_id($koneksi);

        // 2. Masukkan ke tabel PEMBAYARAN 
        $query_pembayaran = "INSERT INTO pembayaran (reservasi_id, metode, jumlah_bayar, status_pembayaran) 
                             VALUES ('$reservasi_id', 'Transfer Bank', '$total_harga', 'Menunggu Pembayaran')";
        
        if (!mysqli_query($koneksi, $query_pembayaran)) {
            throw new Exception("Gagal input pembayaran: " . mysqli_error($koneksi));
        }
        
        mysqli_commit($koneksi);
        echo "<script>alert('Reservasi Berhasil! (Tabel reservasi & pembayaran terisi). Total biaya Rp " . number_format($total_harga, 0, ',', '.') . "');</script>";
        
    } catch (Exception $e) {
        mysqli_rollback($koneksi);
        // Tampilkan pesan error MySQL yang spesifik
        echo "<script>alert('Reservasi Gagal! Error: " . $e->getMessage() . "');</script>";
    }
}


// --- 3. LOGIKA ULASAN (Sama seperti sebelumnya) ---
if (isset($_POST['submit_ulasan'])) {
    $paket_id = (int)$_POST['paket_id_ulasan'];
    $rating = (int)$_POST['rating'];
    $komentar = mysqli_real_escape_string($koneksi, $_POST['komentar']);

    $query_ulasan = "INSERT INTO ulasan (user_id, paket_id, rating, komentar) 
                     VALUES ('$user_id', '$paket_id', '$rating', '$komentar')";

    if (mysqli_query($koneksi, $query_ulasan)) {
        echo "<script>alert('Ulasan Berhasil Disimpan! (Tabel ulasan terisi).');</script>";
    } else {
        echo "<script>alert('Gagal menyimpan ulasan! Error MySQL: " . mysqli_error($koneksi) . "');</script>";
    }
}


// --- 4. Query untuk mengambil data paket dari DB ---
$query_data = "
    SELECT p.id AS paket_id, p.nama_paket, p.harga, p.variasi_tambahan, d.deskripsi
    FROM paket_perjalanan p JOIN destinasi d ON p.destinasi_id = d.id
    ORDER BY p.harga ASC
";
$result_data = mysqli_query($koneksi, $query_data);
// ... (Bagian HTML dan CSS di bawah ini tidak perlu diubah lagi)
$destinasi_data = mysqli_fetch_all($result_data, MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Destinasi Khusus</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; color: #333; padding: 20px; background: url('bromo.webp') no-repeat center center fixed; background-size: cover; position: relative; }
        body::before { content: ''; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.4); z-index: -1; }
        .container { max-width: 900px; margin: 0 auto; background: rgba(255, 255, 255, 0.9); padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.4); z-index: 1; position: relative; }
        h1 { color: #00796b; border-bottom: 3px solid #009688; padding-bottom: 10px; margin-bottom: 30px; text-align: center; }
        .trip-card { border: 1px solid #e0e0e0; border-radius: 8px; margin-bottom: 20px; padding: 20px; background-color: #ffffff; transition: box-shadow 0.3s; }
        .trip-card:hover { box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15); }
        h2 { color: #009688; margin-bottom: 10px; font-size: 20px; }
        .price { font-size: 24px; color: #d32f2f; font-weight: 600; margin: 10px 0; }
        .variations { font-size: 14px; color: #555; border-left: 3px solid #ffc107; padding-left: 10px; margin-top: 10px; }
        .welcome-user { text-align: center; margin-bottom: 30px; font-weight: 600; color: #00796b; }
        .button-group { display: flex; justify-content: center; gap: 10px; margin-top: 20px; }
        .btn-link, .btn-submit { display: inline-block; background-color: #004d40; color: white; padding: 10px 15px; border-radius: 6px; text-decoration: none; transition: background-color 0.3s; border: none; cursor: pointer; }
        .btn-link:hover, .btn-submit:hover { background-color: #00796b; }
        .btn-logout { background-color: #f44336; }
        .btn-logout:hover { background-color: #d32f2f; }
        .form-section { background: rgba(255, 255, 255, 0.95); padding: 25px; border-radius: 10px; margin-top: 30px; border: 1px solid #ddd; }
        .form-section h2 { border-bottom: 2px solid #ccc; padding-bottom: 10px; margin-bottom: 20px; color: #00796b; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 600; font-size: 14px; }
        .form-group select, .form-group input, .form-group textarea { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Menu Destinasi & Interaksi</h1>
        <p class="welcome-user">Halo, <?= htmlspecialchars($username) ?>! Silakan kirim reservasi/ulasan Anda.</p>
        
        <?php foreach ($destinasi_data as $trip): ?>
            <div class="trip-card">
                <div style="float: right; font-size: 14px; color: #999;">ID Paket: <?= $trip['paket_id'] ?></div>
                <h2><?= $trip['nama_paket'] ?></h2>
                <p><?= $trip['deskripsi'] ?></p>
                <div class="price">
                    Harga: Rp <?= number_format($trip['harga'], 0, ',', '.') ?>
                </div>
                <div class="variations">
                    Variasi Tambahan: <?= $trip['variasi_tambahan'] ?>
                </div>
            </div>
        <?php endforeach; ?>

        <hr style="margin: 40px 0; border-color: #009688;">
        
        <div class="form-section" id="reservasi-form">
            <h2>Formulir Reservasi Perjalanan</h2>
            <form action="destinasi.php" method="POST">
                <div class="form-group">
                    <label for="paket_id">Pilih Paket Perjalanan:</label>
                    <select name="paket_id" id="paket_id" required>
                        <?php mysqli_data_seek($result_data, 0); while($paket = mysqli_fetch_assoc($result_data)): ?>
                            <option value="<?= $paket['paket_id'] ?>"><?= $paket['nama_paket'] ?> (Rp <?= number_format($paket['harga'], 0) ?>)</option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="jumlah_orang">Jumlah Orang:</label>
                    <input type="number" name="jumlah_orang" id="jumlah_orang" min="1" required value="1">
                </div>
                <div class="form-group">
                    <label for="tanggal_reservasi">Tanggal Keberangkatan:</label>
                    <input type="date" name="tanggal_reservasi" id="tanggal_reservasi" required min="<?= date('Y-m-d', strtotime('+1 day')) ?>">
                </div>
                <button type="submit" name="submit_reservasi" class="btn-submit">Kirim Reservasi & Bayar</button>
            </form>
        </div>

        <hr style="margin: 40px 0; border-color: #009688;">
        
        <div class="form-section" id="ulasan-form">
            <h2>Kirim Ulasan Paket (Tabel Ulasan)</h2>
            <form action="destinasi.php" method="POST">
                <div class="form-group">
                    <label for="paket_id_ulasan">Pilih Paket yang Diulas:</label>
                    <select name="paket_id_ulasan" id="paket_id_ulasan" required>
                        <?php mysqli_data_seek($result_data, 0); while($paket = mysqli_fetch_assoc($result_data)): ?>
                            <option value="<?= $paket['paket_id'] ?>"><?= $paket['nama_paket'] ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="rating">Rating (1-5 Bintang):</label>
                    <input type="number" name="rating" id="rating" min="1" max="5" required value="5">
                </div>
                <div class="form-group">
                    <label for="komentar">Komentar/Testimoni:</label>
                    <textarea name="komentar" id="komentar" rows="3" required></textarea>
                </div>
                <button type="submit" name="submit_ulasan" class="btn-submit" style="background-color: #ff9800;">Kirim Ulasan</button>
            </form>
        </div>
        
        <div class="button-group">
            <a href="UTS_PBW-A112415709_MuhammadHikmalAbror.php" class="btn-link">← Kembali ke Home</a>
            <a href="logout.php" class="btn-link btn-logout">Logout</a>
        </div>
    </div>
</body>
</html>