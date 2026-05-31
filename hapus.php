<?php
include 'koneksi.php';

// Ambil ID dari URL
$id = $_GET['id'];

// Perintah SQL untuk menghapus data berdasarkan ID
$query = "DELETE FROM mahasiswa WHERE id = '$id'";
$sql = mysqli_query($koneksi, $query);

if($sql){
    // Kalau sukses, balik lagi ke halaman utama
    header("Location: index.php");
} else {
    echo "Gagal menghapus data!";
}
?>