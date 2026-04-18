<?php
session_start(); 

if (isset($_POST['submit'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    
    if ($username == "admin" && $password == "12345") {
        $_SESSION['namauser'] = $username; 
        $_SESSION['status'] = "admin";    
        header("Location: hal_biodata.php");
    } else {
        echo "<script>
                alert('Akses Ditolak! Hanya Admin yang boleh masuk.'); 
                window.location='login.php';
              </script>";
    }
}
?>