<!DOCTYPE html>
<html>
<head>
    <title>Data Layanan (Admin)</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="DataTables/datatables.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-default navbar-fixed-top" id="scrollspy">
    <div class="container">
        <div class="navbar-header">
            <button type="button" class="navbar-toggle collapsed" data-toggle="collapse"
                    data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
                <span class="sr-only">Toggle Nav</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </button>
            <a class="navbar-brand" href="index.php">Flower Edits</a>
        </div>
        <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
            <ul class="nav navbar-nav navbar-right">
                <li><a href="dashboard.php"><span class="glyphicon glyphicon-home"></span> Dashboard</a></li>
                <li><a href="tampil-layanan-admin.php"><span class="glyphicon glyphicon-list-alt"></span> Data Layanan</a></li>
                <li><a href="tampil-pemesanan.php"><span class="glyphicon glyphicon-list-alt"></span> Data Pemesanan</a></li>
                
                <li><a href="logout.php"><span class="glyphicon glyphicon-log-out"></span> Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<?php include 'koneksi.php'; ?>

<div class="container mt-4">
    <br><br><br>
    <center><h1>Data Layanan</h1></center>

    <div class="text-right mb-3">
        <a href="tambah-layanan.php" class="btn btn-primary">
            <span class="glyphicon glyphicon-plus"></span> Tambah Layanan
        </a>
    </div>

   <table id="dataTable" class="table table-striped table-bordered">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Layanan</th>
            <th>Deskripsi</th>
            <th>Paket Basic</th>
            <th>Paket Pro</th>
            <th>Paket Premium</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
   <?php
$no = 1;
$sql = mysqli_query($conn, "SELECT * FROM layanan ORDER BY id_layanan ASC") or die(mysqli_error($conn));
while ($row = mysqli_fetch_assoc($sql)) {
?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $row['nama_layanan']; ?></td>
            <td><?= $row['deskripsi']; ?></td>
            <td>Rp <?= number_format($row['paket_basic'],0,',','.'); ?></td>
            <td>Rp <?= number_format($row['paket_pro'],0,',','.'); ?></td>
            <td>Rp <?= number_format($row['paket_premium'],0,',','.'); ?></td>
            <td>
                <a href="edit-layanan.php?id=<?= $row['id_layanan']; ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="hapus-layanan.php?id=<?= $row['id_layanan']; ?>" 
                   onclick="return confirm('Yakin hapus data ini?')" 
                   class="btn btn-danger btn-sm">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>
</div>

<center><a href="dashboard.php" class="btn btn-info">Kembali</a></center>


<!-- Footer -->
<footer class="text-center" style="margin-top:50px; padding:20px; background:#222; color:#fff;">
  <p>&copy; 2025 EditPro - Jasa Editing Profesional</p>
</footer>
<script src="bootstrap/js/jquery.min.js"></script>
<script src="bootstrap/js/bootstrap.min.js"></script>
<script src="DataTables/datatables.min.js"></script>
<script>
$(document).ready(function() {
    $('#dataTable').DataTable();
});
</script>

</body>
</html>