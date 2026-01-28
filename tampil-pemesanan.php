<?php
include "koneksi.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Pemesanan</title>
  <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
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
<br>
<br>
<br>
<div class="container mt-5">
  <h2 class="text-center">Data Pemesanan Jasa Editing</h2>
  <table class="table table-bordered table-striped">
   <thead>
  <tr>
    <th>ID</th>
    <th>Nama Lengkap</th>
    <th>Telepon</th>
    <th>Email</th>
    <th>Jenis Jasa</th>
    <th>Tanggal Pesan</th>
    <th>Aksi</th>
  </tr>
</thead>
<tbody>
  <?php
  $sql = mysqli_query($conn, "SELECT * FROM pemesanan ORDER BY id DESC");
  while ($row = mysqli_fetch_assoc($sql)) {
      echo "<tr>
              <td>{$row['id']}</td>
              <td>{$row['nama_lengkap']}</td>
              <td>{$row['telepon']}</td>
              <td>{$row['email']}</td>
              <td>{$row['jenis_jasa']}</td>
              <td>{$row['created_at']}</td>
              <td>
                <a href='hapus-pemesanan.php?id={$row['id']}' 
                   class='btn btn-danger btn-sm'
                   onclick=\"return confirm('Yakin ingin menghapus data ini?');\">
                   Hapus
                </a>
              </td>
            </tr>";
  }
  ?>
</tbody>
  </table>
</div>
</body>
</html>