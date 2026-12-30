<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$uid = (int) ($_SESSION['user_id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tanggal    = $_POST['tanggal'];
    $keterangan = $_POST['keterangan'];
    $jenis      = $_POST['jenis'];
    $jumlah     = $_POST['jumlah'];

    $stmt = mysqli_prepare($koneksi,
        "INSERT INTO transaksi (tanggal, keterangan, jenis, jumlah, user_id) VALUES (?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssssi", $tanggal, $keterangan, $jenis, $jumlah, $uid);
    mysqli_stmt_execute($stmt);
}

header("Location: transaksi.php?pesan=simpan");
exit;
?>