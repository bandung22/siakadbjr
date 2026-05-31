<?php
session_start();
include 'koneksi.php';

// Cek apakah yang login adalah admin. Kalau bukan, tidak boleh akses halaman ini
if(!isset($_SESSION['username']) || $_SESSION['level'] != 'admin'){
    header("Location: index.php");
    exit;
}

if(isset($_POST['simpan'])){
    // 1. Ambil data teks
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $jurusan = $_POST['jurusan'];
    
    // 2. Satpam: Cek apakah ada yang kosong
    if(empty($nim) || empty($nama)) {
        echo "<script>alert('NIM dan Nama tidak boleh kosong!'); window.history.back();</script>";
        exit; 
    }

    // 3. Satpam: Cek apakah NIM angka
    if(!is_numeric($nim)) {
        echo "<script>alert('NIM harus berisi angka, bro!'); window.history.back();</script>";
        exit;
    }

    // 4. Ambil data file foto
    $nama_foto = $_FILES['foto']['name'];
    $tmp_foto = $_FILES['foto']['tmp_name'];
    
    // Pindahin file ke folder foto_mahasiswa
    move_uploaded_file($tmp_foto, 'foto_mahasiswa/'.$nama_foto);
    
    // 5. Simpan ke database (sekarang dengan kolom 'foto')
    $query = "INSERT INTO mahasiswa (nim, nama, jurusan, foto) VALUES ('$nim', '$nama', '$jurusan', '$nama_foto')";
    $sql = mysqli_query($koneksi, $query);
    
    if($sql){
        header("Location: index.php");
    } else {
        echo "Gagal: " . mysqli_error($koneksi);
    }
}
// Ini tutup untuk if(isset($_POST['simpan']))
 // <--- TAMBAHKAN KURUNG KURAWAL TUTUP LAGI DI SINI
?>

<!DOCTYPE html>
<html lang="id">
<head>
...
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mahasiswa</title>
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
                        <h4 class="card-title mb-0 fw-bold text-secondary">Input Data Mahasiswa Baru</h4>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST" action="" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label fw-bold">NIM</label>
                                <input type="text" name="nim" class="form-control" required placeholder="Contoh: 24110110005">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Nama Lengkap</label>
                                <input type="text" name="nama" class="form-control" required placeholder="Masukkan nama lengkap">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Jurusan</label>
                                <input type="text" name="jurusan" class="form-control" required placeholder="Contoh: Sistem Informatika">
                            </div>
                            <div class="mb-3">
        <label class="form-label fw-bold">Foto Mahasiswa</label>
        <input type="file" name="foto" class="form-control" required>
    </div>
                            <div class="d-flex justify-content-end mt-4">
                                <a href="index.php" class="btn btn-secondary btn-sm me-2 fw-bold">Batal</a>
                                <button type="submit" name="simpan" class="btn btn-primary btn-sm fw-bold">Simpan Data</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>