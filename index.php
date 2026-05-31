<?php
session_start();
include 'koneksi.php';

// JIKA BELUM LOGIN, dipaksa pindah ke halaman login
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit;
}

// LOGIKA PENCARIAN
// Cek apakah user ada mengetik sesuatu di kolom cari
if(isset($_GET['cari'])){
    $kata_kunci = $_GET['cari'];
    // Cari data yang NIM atau Nama-nya mirip dengan kata kunci
    $query = "SELECT * FROM mahasiswa WHERE nim LIKE '%$kata_kunci%' OR nama LIKE '%$kata_kunci%'";
} else {
    // Kalau nggak ada pencarian, tampilkan semua data seperti biasa
    $query = "SELECT * FROM mahasiswa";
}

$sql = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Akademik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            nav, .form-control, .btn, .navbar-text, th:last-child, td:last-child, .card-header a, .card-header button, form {
                display: none !important;
            }
            .card {
                border: none !important;
                box-shadow: none !important;
            }
            body {
                background-color: white !important;
                padding-top: 0 !important;
            }
        }
    </style>
</head>
<body class="bg-light">

    <!-- Navbar / Bar Atas -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold text-white" href="dashboard.php">🎓 SIAKAD UNGGUL</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link text-white-50" href="dashboard.php">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active fw-bold text-white" href="index.php">Data Mahasiswa</a>
                </li>
            </ul>
            <div class="d-flex align-items-center text-white me-3 small">
                Halo, <strong><?php echo $_SESSION['nama']; ?></strong>&nbsp;(<?php echo strtoupper($_SESSION['level']); ?>)
            </div>
            <a href="profil.php" class="btn btn-info btn-sm fw-bold me-2">Profil</a>
<a href="logout.php" class="btn btn-danger btn-sm fw-bold px-3" onclick="return confirm('Yakin mau logout?')">Logout</a>
        </div>
    </div>
</nav>

    <!-- Konten Utama -->
    <div class="container">
        <div class="card shadow-sm">
           <div class="card-header bg-white py-3">
                <div class="row align-items-center">
                    <div class="col-md-4">
                        <h4 class="card-title mb-0 fw-bold text-secondary">Daftar Mahasiswa</h4>
                    </div>
                    
                    <div class="col-md-5 my-2 my-md-0">
                        <form method="GET" action="" class="d-flex">
                            <input type="text" name="cari" class="form-control form-control-sm me-2" placeholder="Cari berdasarkan NIM atau Nama..." value="<?php echo isset($_GET['cari']) ? $_GET['cari'] : ''; ?>">
                            <button type="submit" class="btn btn-secondary btn-sm me-1">Cari</button>
                            <?php if(isset($_GET['cari'])) : ?>
                                <a href="index.php" class="btn btn-outline-danger btn-sm">Reset</a>
                            <?php endif; ?>
                        </form>
                    </div>

                    <div class="col-md-3 text-md-end d-flex justify-content-md-end gap-2">
                        <button onclick="window.print()" class="btn btn-success btn-sm fw-bold">🖨️ Cetak Laporan</button>

                        <?php if($_SESSION['level'] == 'admin') : ?>
                            <a href="tambah.php" class="btn btn-primary btn-sm fw-bold">+ Tambah Mahasiswa</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
                </div>
            </div>
            
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th width="10%">No</th>
                                <th>NIM</th>
                                <th>Nama</th>
                                <th>Jurusan</th>
                                <th>Foto</th>
                                <!-- Kolom Aksi cuma muncul buat ADMIN -->
                                <?php if($_SESSION['level'] == 'admin') : ?>
                                    <th width="20%">Aksi</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            // Cek apakah data hasil query ada atau kosong
                            if(mysqli_num_rows($sql) > 0) {
                                while($data = mysqli_fetch_array($sql)){ 
                                ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td class="fw-bold text-secondary"><?php echo $data['nim']; ?></td>
                                    <td><?php echo $data['nama']; ?></td>
                                    <td><span class="badge bg-info text-dark"><?php echo $data['jurusan']; ?></span></td>
                                    <td><img src="foto_mahasiswa/<?php echo $data['foto']; ?>" width="50" height="50" style="object-fit: cover; border-radius: 5px;"></td>
    
                                    
                                    <!-- Tombol Edit & Hapus cuma muncul buat ADMIN -->
                                    <?php if($_SESSION['level'] == 'admin') : ?>
                                    <td>
                                        <a href="edit.php?id=<?php echo $data['id']; ?>" class="btn btn-warning btn-sm me-1 fw-bold text-white">Edit</a>
                                        <a href="hapus.php?id=<?php echo $data['id']; ?>" onclick="return confirm('Yakin mau hapus data ini?')" class="btn btn-danger btn-sm fw-bold">Hapus</a>
                                    </td>
                                    <?php endif; ?>
                                </tr>
                                <?php 
                                }
                            } else {
                                // Jika data tidak ditemukan setelah dicari
                                $kolom_span = ($_SESSION['level'] == 'admin') ? 5 : 4;
                                echo "<tr><td colspan='$kolom_span' class='text-center text-muted py-3'>Data tidak ditemukan.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>