<?php
$server = "localhost";    
$user = "root";          
$pass = "";              
$database = "db_nusantara"; 

$koneksi = mysqli_connect($server, $user, $pass, $database);

if ($koneksi) { 
	echo "Koneksi ke MySQL dan database '$database' berhasil! <br>"; 
    
    // Uji query 
    $test_query = mysqli_query($koneksi, "SELECT COUNT(*) FROM user");
    if ($test_query) {
        $count = mysqli_fetch_row($test_query)[0];
        echo "Tabel 'user' ditemukan, memiliki $count baris data. SISTEM SIAP DIGUNAKAN.";
    } else {
        echo "Gagal menjalankan query. Database mungkin kosong atau tabel belum ada.";
    }

} else { 
	die("Koneksi Database Gagal: " . mysqli_connect_error() . "<br> PASTIKAN XAMPP MYSQL SUDAH RUNNING."); 
}
?>