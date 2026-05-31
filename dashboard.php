<?php
include 'koneksi.php';
session_start();

// Proteksi halaman, jika belum login tendang ke login.php
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit;
}

// 1. Mengambil jumlah total mahasiswa
$query_mhs = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM mahasiswa");
$data_mhs = mysqli_fetch_assoc($query_mhs);
$total_mahasiswa = $data_mhs['total'];

// 2. Mengambil data jumlah mahasiswa PER JURUSAN untuk grafik
$query_grafik = mysqli_query($koneksi, "SELECT jurusan, COUNT(*) as jumlah FROM mahasiswa GROUP BY jurusan");

$list_jurusan = [];
$list_jumlah = [];

while($row = mysqli_fetch_assoc($query_grafik)){
    $list_jurusan[] = $row['jurusan']; // Menyimpan nama jurusan (cth: sistem informatika)
    $list_jumlah[] = $row['jumlah'];   // Menyimpan jumlah mahasiswanya
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SIAKAD UNGGUL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .navbar-brand { font-weight: 700; letter-spacing: 1px; }
        .card-counter {
            border: none;
            border-radius: 15px;
            transition: transform 0.3s;
        }
        .card-counter:hover { transform: translateY(-5px); }
        .chart-container {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand" href="dashboard.php">🎓 SIAKAD UNGGUL</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link active fw-bold" href="dashboard.php"><i class="fa-solid fa-gauge me-1"></i> Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white-50" href="index.php"><i class="fa-solid fa-users me-1"></i> Data Mahasiswa</a>
                </li>
            </ul>
            <div class="d-flex align-items-center text-white me-3 small">
                <i class="fa-solid fa-user-circle me-1 text-info fs-5"></i> Hallo, <strong><?php echo $_SESSION['nama']; ?></strong>&nbsp;(<?php echo ucfirst($_SESSION['level']); ?>)
            </div>
            <a href="profil.php" class="btn btn-info btn-sm fw-bold me-2">Profil</a>
<a href="logout.php" class="btn btn-danger btn-sm fw-bold px-3" onclick="return confirm('Yakin mau logout?')">Logout</a>
        </div>
    </div>
</nav>

<div class="container">
    <div class="row mb-4">
        <div class="col">
            <div class="p-4 bg-white rounded-3 shadow-sm border-start border-primary border-4">
                <h2 class="fw-bold mb-1">Selamat Datang di SIAKAD UNGGUL</h2>
                <p class="text-muted mb-0">Sistem Informasi Academic ringkas, aman, dan responsif.</p>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card card-counter bg-primary text-white p-3 shadow-sm">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50 text-uppercase fw-bold small">Total Mahasiswa</h6>
                        <h2 class="fw-bold mb-0"><?php echo $total_mahasiswa; ?></h2>
                    </div>
                    <i class="fa-solid fa-user-graduate fs-1 text-white-50"></i>
                </div>
                <hr class="my-2 text-white-50">
                <a href="index.php" class="text-white text-decoration-none small d-flex align-items-center justify-content-between">
                    <span>Lihat Detail Data</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card card-counter bg-success text-white p-3 shadow-sm">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50 text-uppercase fw-bold small">Hak Akses Anda</h6>
                        <h3 class="fw-bold mb-0"><?php echo strtoupper($_SESSION['level']); ?></h3>
                    </div>
                    <i class="fa-solid fa-shield-halved fs-1 text-white-50"></i>
                </div>
                <hr class="my-2 text-white-50">
                <span class="small text-white-50">Sistem berjalan dengan enkripsi MD5 aman</span>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="chart-container">
                <h5 class="fw-bold text-dark mb-3 text-center"><i class="fa-solid fa-chart-pie me-2 text-primary"></i>Grafik Sebaran Jurusan Mahasiswa</h5>
                <canvas id="grafikJurusan" style="max-height: 350px;"></canvas>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // Mengonversi array PHP menjadi array JavaScript menggunakan json_encode
    const dataJurusan = <?php echo json_encode($list_jurusan); ?>;
    const dataJumlah = <?php echo json_encode($list_jumlah); ?>;

    const ctx = document.getElementById('grafikJurusan').getContext('2d');
    new Chart(ctx, {
        type: 'bar', // Ubah jadi 'pie' kalau mau grafik lingkaran, ganti 'bar' untuk grafik batang
        data: {
            labels: dataJurusan,
            datasets: [{
                label: 'Jumlah Mahasiswa',
                data: dataJumlah,
                backgroundColor: [
                    'rgba(54, 162, 235, 0.7)',  // Biru
                    'rgba(255, 99, 132, 0.7)',  // Merah
                    'rgba(75, 192, 192, 0.7)',  // Hijau Toska
                    'rgba(255, 206, 86, 0.7)'   // Kuning
                ],
                borderColor: [
                    'rgba(54, 162, 235, 1)',
                    'rgba(255, 99, 132, 1)',
                    'rgba(75, 192, 192, 1)',
                    'rgba(255, 206, 86, 1)'
                ],
                borderWidth: 1,
                borderRadius: 5 // Membuat ujung batang grafik agak melengkung manis
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1 // Agar angka di sumbu Y naik per 1 angka bulat
                    }
                }
            }
        }
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>