<?php 
include "cek_session.php"; 
?>
<!DOCTYPE html>
<html>
<head>
    <title>Biodata Siswa RPL - Admin Only</title>
</head>
<body>
    <h2>Selamat Datang Admin: <?php echo $_SESSION['namauser']; ?></h2>
    <p>Konten rahasia biodata siswa hanya bisa dilihat oleh Anda.</p>
    
    <hr>
    <a href="logout.php">Logout</a>
</body>
</html>