<?php include 'koneksi.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Layanan</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <br><br><br>
    <center><h2>Tambah Layanan</h2></center>

    <form method="POST">
        <div class="form-group">
            <label>Nama Layanan</label>
            <input type="text" name="nama_layanan" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control" required></textarea>
        </div>
        <div class="form-group">
            <label>Paket Basic</label>
            <input type="number" name="paket_basic" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Paket Pro</label>
            <input type="number" name="paket_pro" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Paket Premium</label>
            <input type="number" name="paket_premium" class="form-control" required>
        </div>
        <button type="submit" name="simpan" class="btn btn-primary">
            <span class="glyphicon glyphicon-save"></span> Simpan
        </button>
        <a href="tampil-layanan-admin.php" class="btn btn-default">Kembali</a>
    </form>
</div>

<?php
if(isset($_POST['simpan'])){
    $nama       = $_POST['nama_layanan'];
    $deskripsi  = $_POST['deskripsi'];
    $basic      = $_POST['paket_basic'];
    $pro        = $_POST['paket_pro'];
    $premium    = $_POST['paket_premium'];

    $sql = $conn->query("INSERT INTO layanan (nama_layanan, deskripsi, paket_basic, paket_pro, paket_premium) 
                            VALUES ('$nama','$deskripsi','$basic','$pro','$premium')");

    if($sql){
        echo "<script>alert('Data berhasil ditambahkan'); window.location='tampil-layanan-admin.php';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan data');</script>";
    }
}
?>
</body>
</html>