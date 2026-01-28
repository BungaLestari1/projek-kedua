<?php
include 'koneksi.php';

$id = $_GET['id']; // ambil id dari URL

$sql = $conn->query("DELETE FROM layanan WHERE id_layanan='$id'");

if($sql){
    echo "<script>alert('Data berhasil dihapus'); window.location='tampil-layanan-admin.php';</script>";
} else {
    echo "<script>alert('Gagal menghapus data'); window.location='tampil-layanan-admin.php';</script>";
}
?>