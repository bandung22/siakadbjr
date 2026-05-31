<?php
session_start();
include 'koneksi.php';

// Cek apakah yang login adalah admin. Kalau bukan, tidak boleh akses
if(!isset($_SESSION['username']) || $_SESSION['level'] != 'admin'){
    header("Location: index.php");
    exit;
}

// Ambil ID mahasiswa yang mau diedit dari URL
$id = $_GET['id'];

// Ambil data lama mahasiswa tersebut dari database berdasarkan ID
$query = "SELECT * FROM mahasiswa WHERE id = '$id'";
$sql = mysqli_query($koneksi, $query);
$data = mysqli_fetch_array($sql);

// Proses ketika tombol "Simpan Perubahan" diklik
if(isset($_POST['ubah'])){
    $nim     = $_POST['nim'];
    $nama    = $_POST['nama'];
    $jurusan = $_POST['jurusan'];

    // Perintah SQL untuk mengupdate data
  $query_update = "UPDATE mahasiswa SET nim='$nim', nama='$nama', jurusan='$jurusan' WHERE id='$id'";
    $sql_update   = mysqli_query($koneksi, $query_update);

    if($sql_update){
        header("Location: index.php");
    } else {
        echo "Gagal mengubah data! Error: " . mysqli_error($koneksi);
    }
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">SIAKAD UNGGUL</a>
        </div>
    </nav>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h4 class="card-title mb-0 fw-bold text-secondary">Edit Data Mahasiswa</h4>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label class="form-label fw-bold">NIM</label>
                                <input type="text" name="nim" class="form-control" value="<?php echo $data['nim']; ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Nama Lengkap</label>
                                <input type="text" name="nama" class="form-control" value="<?php echo $data['nama']; ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Jurusan</label>
                                <input type="text" name="jurusan" class="form-control" value="<?php echo $data['jurusan']; ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Ganti Foto (Kosongkan jika tidak ingin ganti):</label>
                                        <br>
                                <img src="foto_mahasiswa/<?= $data['foto'] ?>" width="100" class="mb-2">
                                <input type="file" name="foto" class="form-control">
                            </div>
                            <div class="d-flex justify-content-end mt-4">
                                <a href="index.php" class="btn btn-secondary btn-sm me-2 fw-bold">Batal</a>
                                <button type="submit" name="ubah" class="btn btn-warning btn-sm fw-bold text-white">Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>