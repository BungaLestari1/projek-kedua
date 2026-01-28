<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Flower Edits</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">

		<link href="bootstrap/css/styles.css" rel="stylesheet">
  </head>
<body>

<nav class="navbar navbar-default navbar-fixed-top" id="scrollspy">
      <div class="container">
        <div class="navbar-header">
          <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
            <span class="sr-only">Toggle Nav</span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
          </button>
          <a class="navbar-brand" href="index.php">Flower Edits</a>
    
            </div>
        <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
          <ul class="nav navbar-nav navbar-right">
            <li >
							<a href="index.php"><span class="glyphicon glyphicon-home"></span> Home </span></a>
						</li>
            <li >
							<a href="tentang.php"><span class="glyphicon glyphicon-info-sign"></span> About</a>
						</li>
             <li >
							<a href="layanan.php"><span class="glyphicon glyphicon-pencil"></span> Layanan</a>
						</li>
           
             <li>
							<a href="kontak.php"><span class="glyphicon glyphicon-pencil"></span>Kontak</a>
						</li>

                         <li class="active">
  <a href="tampil-layanan.php">
    <span class="glyphicon glyphicon-shopping-cart"></span> Paket Pemesanan
  </a>
</li>
<li>
  <a href="login.php">
    <span class="glyphicon glyphicon-log-in"></span> Login Admin
  </a>
</li>
			</ul>
        </div>
      </div>
    </nav><!-- Akhir script Navbar -->

    <!-- Judul -->
<!-- Judul -->


<!-- Layanan Utama -->
<div class="container text-center" style="margin-top:30px;">
  <div class="row">

 <?php include 'koneksi.php'; ?>    

<div class="container mt-4">
    <br><br><br>
    <center><h1>Data Layanan</h1></center>

    <table id="dataTable" class="table table-striped table-bordered">
        <thead>
        <tr>
            <th>No</th>
            <th>Nama Layanan</th>
            <th>Deskripsi</th>
            <th>Paket Basic</th>
            <th>Paket Pro</th>
            <th>Paket Premium</th>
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
        </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

</div>

<!-- Ajakan Pesan Sekarang -->
<div class="container text-center" style="margin-top:50px; margin-bottom:40px;">
  <div class="panel panel-success">
    <div class="panel-heading">
      <h3 class="panel-title">Butuh bantuan editing sekarang?</h3>
    </div>
    <div class="panel-body">
      <p>Jangan ragu! Hubungi kami dan kami siap bantu menyempurnakan konten Anda.</p>
      <a href="kontak.php" class="btn btn-success btn-lg">
        <span class="glyphicon glyphicon-send"></span> Pesan Sekarang
      </a>
    </div>
  </div>
</div>
<div class="container">
            <div class="row">
                <div class="col-4 text-center mb-4">
                    <h1>Kontak Kami</h1>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 text-center mb-3">
                    <h2><span class="glyphicon glyphicon-home"></span> Alamat</h2>
                    <p>dusun II Koto Popal<br>Riau, Indonesia</p>
                </div>
                <div class="col-md-4 text-center mb-3">
                    <h2><span class="glyphicon glyphicon-earphone"></span> Telepon</h2>
                    <p>083827585357</p>
                </div>
                <div class="col-md-4 text-center mb-3">
                    <h2><span class="glyphicon glyphicon-envelope"></span> Email</h2>
                    <p>bungalestari17177@gmail.com</p>
                </div>
            </div>
        </div>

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