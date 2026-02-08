<?php
require 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = (int) $_POST['id'];
    $getImg = mysqli_query($conn, "SELECT images FROM data_card WHERE id = $id");
    $imgData = mysqli_fetch_assoc($getImg);
    $imagePath = 'img/' . $imgData['images'];

    $hapus = mysqli_query($conn, "DELETE FROM data_card WHERE id = $id");

    if ($hapus) {
        if (file_exists($imagePath)) {
            unlink($imagePath); 
        }
        header("Location: data.php?status=sukses");
        exit;
    } else {
        header("Location: data.php?status=gagal");
        exit;
    }
} else {
    header("Location: data.php?status=invalid");
    exit;
}
?>