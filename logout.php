<?php
// logout.php - FINAL KONSISTEN
session_start(); 
$_SESSION = array();
session_destroy();
// Redirect ke halaman utama
header("location: UTS_PBW-A112415709_MuhammadHikmalAbror.php");
exit();
?>