<?php
session_start();
if(!isset($_SESSION['admin'])){
    echo "<script>alert('Silakan login terlebih dahulu'); window.location='login.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2>Selamat Datang, <?= $_SESSION['admin']; ?>!</h2>
    <p>Ini adalah halaman dashboard admin.</p>
    <a href="tampil-layanan-admin.php" class="btn btn-info">Kelola Layanan</a>
      <a href="tampil-pemesanan.php" class="btn btn-info">Kelola Pemesanan</a>
    <a href="logout.php" class="btn btn-danger">Logout</a>
</div>
</body>
</html>