<?php
include "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_lengkap = $_POST['nama_lengkap'];
    $telepon      = $_POST['telepon'];
    $email        = $_POST['email'];
    $jenis_jasa   = $_POST['jenis_jasa'];

    $sql = "INSERT INTO pemesanan (nama_lengkap, telepon, email, jenis_jasa)
            VALUES ('$nama_lengkap','$telepon','$email','$jenis_jasa')";

    if (mysqli_query($conn, $sql)) {
        echo "
        <div style='text-align:center; margin-top:50px; font-family:Arial;'>
            <h3 style='color:green;'>Pesanan berhasil dikirim!</h3>
            <a href='kontak.php' class='btn btn-success'>Kembali ke Form</a>
        </div>
        ";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>