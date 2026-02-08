<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

if ($_SESSION['status'] != 'admin') {
    echo "<script>alert('Akses ditolak! Hanya admin yang bisa mengakses halaman ini.'); window.location='index.php';</script>";
    exit;
}
?>