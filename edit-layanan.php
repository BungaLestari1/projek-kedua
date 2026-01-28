<?php include 'koneksi.php'; 
$id = $_GET['id']; // ambil id dari URL
$data = $conn->query("SELECT * FROM layanan WHERE id_layanan='$id'")->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Layanan</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <br><br><br>
    <center><h2>Edit Layanan</h2></center>

    <form method="POST">
        <div class="form-group">
            <label>Nama Layanan</label>
            <input type="text" name="nama_layanan" class="form-control" 
                   value="<?= $data['nama_layanan']; ?>" required>
        </div>
        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control" required><?= $data['deskripsi']; ?></textarea>
        </div>
        <div class="form-group">
            <label>Paket Basic</label>
            <input type="number" name="paket_basic" class="form-control" 
                   value="<?= $data['paket_basic']; ?>" required>
        </div>
        <div class="form-group">
            <label>Paket Pro</label>
            <input type="number" name="paket_pro" class="form-control" 
                   value="<?= $data['paket_pro']; ?>" required>
        </div>
        <div class="form-group">
            <label>Paket Premium</label>
            <input type="number" name="paket_premium" class="form-control" 
                   value="<?= $data['paket_premium']; ?>" required>
        </div>
        <button type="submit" name="update" class="btn btn-primary">
            <span class="glyphicon glyphicon-save"></span> Update
        </button>
        <a href="tampil-layanan-admin.php" class="btn btn-default">Kembali</a>
    </form>
</div>

<?php
if(isset($_POST['update'])){
    $nama       = $_POST['nama_layanan'];
    $deskripsi  = $_POST['deskripsi'];
    $basic      = $_POST['paket_basic'];
    $pro        = $_POST['paket_pro'];
    $premium    = $_POST['paket_premium'];

    $sql = $conn->query("UPDATE layanan SET 
        nama_layanan='$nama',
        deskripsi='$deskripsi',
        paket_basic='$basic',
        paket_pro='$pro',
        paket_premium='$premium'
        WHERE id_layanan='$id'");

    if($sql){
        echo "<script>alert('Data berhasil diupdate'); window.location='tampil-layanan-admin.php';</script>";
    } else {
        echo "<script>alert('Gagal update data');</script>";
    }
}
?>
</body>
</html>