<?php
session_start();
// Menghapus semua session yang terdaftar
session_destroy();
// Lempar balik ke halaman login
header("Location: login.php");
exit;
?>