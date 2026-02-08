<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "10423028_P5_WEB";

$conn = mysqli_connect($servername,$username,$password,$dbname);

if (!$conn){
    die("Koneksi Gagal : " . mysqli_connect_error());
}

return $conn;

?>