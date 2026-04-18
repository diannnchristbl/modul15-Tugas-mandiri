<?php
session_start(); 

if (!isset($_SESSION['namauser']) || $_SESSION['status'] !== "admin") {
    echo "<h1>Akses Terbatas!</h1>";
    echo "<p>Halaman ini hanya untuk Administrator.</p>";
    echo "<a href='login.php'>Kembali ke Login</a>";
    exit; 
}
?>