<?php
include 'koneksi.php';
session_start();

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password']; // hashing sederhana

    // gunakan mysqli_query dengan $conn
    $sql = mysqli_query($conn, "SELECT * FROM admin WHERE username='$username' AND password='$password'");

    if ($sql && mysqli_num_rows($sql) > 0) {
        $_SESSION['admin'] = $username;
        echo "<script>alert('Login berhasil'); window.location='dashboard.php';</script>";
    } else {
        echo "<script>alert('Username atau password salah');</script>";
    }
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Login Admin</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <h2 class="text-center">Login Admin</h2>
            <form method="POST">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" name="login" class="btn btn-primary btn-block">
                    <span class="glyphicon glyphicon-log-in"></span> Login
                </button>
            </form>
        </div>
    </div>
    <center><a href="index.php" class="btn btn-info">Kembali</a></center>
</div>
</body>
</html>