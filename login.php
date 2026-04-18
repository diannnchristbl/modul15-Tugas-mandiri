<?php
session_start();

if (isset($_SESSION['namauser']) && $_SESSION['status'] === "admin") {
    header("Location: hal_biodata.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login Session</title>
</head>
<body>
    <h2>Login Siswa RPL</h2>
    <form method="post" action="proses_login.php">
        Username: <input type="text" name="username" required><br><br>
        Password: <input type="password" name="password" required><br><br>
        <input type="submit" name="submit" value="Login">
    </form>
</body>
</html>