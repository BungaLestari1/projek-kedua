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
            <li>
							<a href="tentang.php"><span class="glyphicon glyphicon-info-sign"></span> About</a>
						</li>
             <li>
							<a href="layanan.php"><span class="glyphicon glyphicon-pencil"></span> Layanan</a>
						</li>
            
           
                          <li class="active">
							<a href="kontak.php"><span class="glyphicon glyphicon-pencil"></span>Kontak</a>
						</li>
             <li>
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
		<div class="container mt-5">
  <h2 class="text-center">Formulir Pesan Jasa Editing</h2>
  <p class="text-center text-muted">Silakan isi data dengan benar untuk menggunakan jasa kami</p>
  
  <form action="proses-pesan.php" method="POST">
    <div class="form-group">
      <label>Nama Lengkap</label>
      <input type="text" name="nama_lengkap" class="form-control" required>
    </div>
    <div class="form-group">
      <label>No Telepon</label>
      <input type="tel" name="telepon" class="form-control" required>
    </div>
    <div class="form-group">
      <label>Email</label>
      <input type="email" name="email" class="form-control" required>
    </div>
    <div class="form-group">
      <label>Jenis Jasa</label>
      <select name="jenis_jasa" class="form-control" required>
        <option value="">-- Pilih Jasa --</option>
        <option value="Edit Foto">Edit Foto</option>
        <option value="Edit Video">Edit Video</option>
        <option value="Edit Dokumen">Edit Dokumen</option>
        <option value="Lainnya">Lainnya</option>
      </select>
    </div>
    <button type="submit" class="btn btn-primary">Pesan Sekarang</button>
  </form>
</div>


<!-- Footer -->
<footer class="text-center" style="margin-top:50px; padding:20px; background:#222; color:#fff;">
  <p>&copy; 2025 EditPro - Jasa Editing Profesional</p>
</footer>


</body>
</html>