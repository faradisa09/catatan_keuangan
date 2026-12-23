
<?php
include "koneksi.php";
include "cek_login.php";


$q_masuk  = mysqli_query($koneksi, "SELECT COALESCE(SUM(jumlah), 0) AS total FROM transaksi WHERE jenis='Pemasukan'");
$q_keluar = mysqli_query($koneksi, "SELECT COALESCE(SUM(jumlah), 0) AS total FROM transaksi WHERE jenis='Pengeluaran'");
$q_jumlah = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM transaksi") ;

if (!$q_masuk || !$q_keluar || !$q_jumlah) {
    die("Terjadi kesalahan pada query: " . mysqli_error($koneksi));
}


$pemasukan   = $q_masuk ? (int) (mysqli_fetch_assoc($q_masuk)['total']?? 0) : 0;
$pengeluaran = $q_keluar ? (int) (mysqli_fetch_assoc($q_keluar)['total']?? 0) : 0;
$jumlah      = $q_jumlah ? (int)(mysqli_fetch_assoc($q_jumlah)['total']?? 0) : 0;
$saldo = $pemasukan - $pengeluaran;

$terpakai = $pengeluaran > 0 ? round($pengeluaran / $pemasukan * 100) : 0;


?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Catatan Keuangan</title>
    <link rel="stylesheet" href="css/style.css?v=3">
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
            <div class="card kartu-saldo">
            <h3>Total Saldo</h3>
            <p>Rp <?= number_format($saldo, 0, ',', '.') ?></p>
            <div class="card"style="width: <?= min($terpakai, 100) ?>%"></span></div>
            <small><?=$terpakai ?>% dari pemasukan sudah terpakai</small>
            
            <p><?= $terpakai ?>%</p>
        </div>
        

        <div class="card">
            <h3>Total Pemasukan</h3>
            <p>Rp <?= number_format($pemasukan, 0, ',', '.') ?></p>
        </div>

        <div class="card" style="border-left-color: #b91c1c;">
            <h3 style="color: #b91c1c;">Total Pengeluaran</h3>
            <p style="color: #b91c1c;">Rp <?= number_format($pengeluaran, 0, ',', '.') ?></p>
        </div>

        

        <div class="card">
            <h3>Jumlah Transaksi</h3>
            <p><?= $jumlah ?></p>
        </div>

        
    </div>
</div>

</body>
</html>
