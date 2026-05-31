<?php
include 'koneksi.php';
session_start();
if(!isset($_SESSION['username'])) header("Location: login.php");

$pesan = "";
if(isset($_POST['update_password'])){
    $pass_baru = md5($_POST['password_baru']);
    $username = $_SESSION['username'];
    
    $update = mysqli_query($koneksi, "UPDATE users SET password='$pass_baru' WHERE username='$username'");
    if($update) $pesan = "Password berhasil diubah!";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Profil Saya</title>
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow-sm p-4 col-md-6 mx-auto">
        <h4 class="fw-bold">Profil Saya</h4>
        <hr>
        <p>Username: <strong><?php echo $_SESSION['username']; ?></strong></p>
        <p>Nama: <strong><?php echo $_SESSION['nama']; ?></strong></p>
        
        <form method="POST">
            <div class="mb-3">
                <label>Masukkan Password Baru:</label>
                <input type="password" name="password_baru" class="form-control" required>
            </div>
            <button type="submit" name="update_password" class="btn btn-primary">Ubah Password</button>
            <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
        </form>
        <?php if($pesan) echo "<div class='alert alert-success mt-3'>$pesan</div>"; ?>
    </div>
</div>
</body>
</html>