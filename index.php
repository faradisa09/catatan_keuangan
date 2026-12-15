
<?php
include "koneksi.php";
include "cek_login.php";


$pemasukan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(jumlah) AS total FROM transaksi WHERE jenis='Pemasukan'"))['total'] ?? 0;

$pengeluaran = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(jumlah) AS total FROM transaksi WHERE jenis='Pengeluaran'"))['total'] ?? 0;

$saldo = $pemasukan - $pengeluaran;

$jumlah = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM transaksi"))['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Catatan Keuangan</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
    <h1>CATATAN KEUANGAN</h1>
    <p>Aplikasi Pengelolaan Keuangan Pribadi</p>
</header>

<nav>
    <a href="index.php">Beranda</a>
    <a href="transaksi.php">Data Transaksi</a>
    <a href="tambah.php">Tambah Transaksi</a>
    <a href="laporan.php">Laporan</a>
</nav>

<div class="container">
    <h2>Selamat Datang!</h2>
    <p>Berikut ringkasan keuangan kamu.</p>

    <div class="dashboard">
        <div class="card">
            <h3>Total Pemasukan</h3>
            <p>Rp <?= number_format($pemasukan, 0, ',', '.') ?></p>
        </div>

        <div class="card">
            <h3>Total Pengeluaran</h3>
            <p>Rp <?= number_format($pengeluaran, 0, ',', '.') ?></p>
        </div>

        <div class="card">
            <h3>Total Saldo</h3>
            <p>Rp <?= number_format($saldo, 0, ',', '.') ?></p>
        </div>

        <div class="card">
            <h3>Jumlah Transaksi</h3>
            <p><?= $jumlah ?></p>
        </div>
    </div>
</div>

</body>
</html>
