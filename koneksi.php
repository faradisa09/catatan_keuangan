<?php
$koneksi= mysqli_connect("Localhost","root","","catatan_keuangan");

if(!$koneksi){
    die("Koneksi database gagal: " . mysqli_connect_error());
}
$host = "localhost";
$user = "root";
$password = "";
$database = "catatan_keuangan";

$koneksi = mysqli_connect(
    $host,
    $user,
    $password,
    $database
);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>
