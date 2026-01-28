<?php
include "koneksi.php";

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // pastikan aman dari SQL injection

    $query = "DELETE FROM pemesanan WHERE id = $id";
    $result = mysqli_query($conn, $query);

    if ($result) {
        echo "<script>alert('Data berhasil dihapus'); window.location='tampil-pemesanan.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus data'); window.location='tampil-pemesanan.php';</script>";
    }
} else {
    header("Location: tampil-pemesanan.php");
    exit;
}
?>