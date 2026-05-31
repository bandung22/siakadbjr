<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_akademik";

// Perintah untuk mengoneksikan ke database
$koneksi = mysqli_connect($host, $user, $pass, $db);

// Cek apakah koneksinya berhasil atau gagal
if (!$koneksi) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}
?>