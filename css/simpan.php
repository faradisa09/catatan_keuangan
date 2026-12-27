<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

if($_SERVER['REQUEST_METHOD']== 'POST') {
    $tanggal    = $_POST['tanggal'];
    $keterangan = $_POST['keterangan'];
    $jenis      = $_POST['jenis'];
    $jumlah     = $_POST['jumlah'];

    $stmt = mysqli_prepare($koneksi, 
        "INSERT INTO transaksi (tanggal, keterangan, jenis, jumlah) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssss", $tanggal, $keterangan, $jenis, $jumlah);
    mysqli_stmt_execute($stmt);
    
    if (!mysqli_stmt_execute($stmt)) {
        die("Gagal menyimpan: " . mysqli_stmt_error($stmt));
        
    }
}
header("Location: index.php");
exit;