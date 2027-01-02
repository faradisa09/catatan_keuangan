
<?php
include "koneksi.php";
include "cek_login.php";


$q_masuk  = mysqli_query($koneksi, "SELECT COALESCE(SUM(jumlah), 0) AS total FROM transaksi WHERE jenis='Pemasukan' AND user_id=$uid");
$q_keluar = mysqli_query($koneksi, "SELECT COALESCE(SUM(jumlah), 0) AS total FROM transaksi WHERE jenis='Pengeluaran'AND user_id=$uid");
$q_jumlah = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM transaksi WHERE user_id=$uid") ;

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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        header { position: relative; }

    header a.logout {
        position: absolute;
        top: 16px;
        right: 20px;
        color: #ffffff !important;
        border: 1px solid #ffffff;
        border-radius: 8px;
        padding: 8px 14px;
        text-decoration: none;
   
    } 
    header .menu-atas{
        display: flex;
        flex-direction: row;
        justify-content: space-between;
        align-items: center;
        padding: 14px 40px;
        background: #1e3a8a;
    } 
    header.menu-atas .logo {
        color: white;
        font-size: 20px;
        font-weight: bold;
    }  
    header.menu-atas nav {
        display: flex;
        gap: 8px;
        background: none;
        padding: 0;
        margin: 0;
    }
    header.menu-atas a {
        color: white;
        text-decoration: none;
        padding: 8px 14px;
        border-radius: 16px;
        position: static;
        margin: 0;
    }
    header.menu-atas a.aktif {
        color: white;
        text-decoration: none;
        padding: 8px 14px;
        border-radius: 16px;
        margin: 0;
    }

    
    header a.logout:hover { background: #b91c1c; }
    header.menu-atas a.aktif { background: #3b82f6; }
    header.menu-atas a.logout { border: 1px solid white; }
    header.menu-atas a.logout:hover { background: #b91c1c; }
    </style>
</head>
<body>

<header class="menu-atas">
    
    <div class="logo"><i class="fa-solid fa-wallet"></i>CATATAN KEUANGAN</div>
    <nav>
        <a href="index.php" class="aktif"><i class="fa-solid fa-house"></i> Beranda</a>
        <a href="transaksi.php"><i class="fa-solid fa-file-lines"></i> Data Transaksi</a>
        <a href="tambah.php"><i class="fa-solid fa-circle-plus"></i> Tambah Transaksi</a>
        <a href="laporan.php"><i class="fa-solid fa-chart-column"></i> Laporan</a>
    </nav>
    <a href="logout.php" class="logout"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
</header>



<div class="container">
    <h2>Selamat Datang!</h2>
    <p>Berikut ringkasan keuangan kamu.</p>

        <div class="dashboard">
            <div class="card kartu-saldo">
            <h3><i class="fa-solid fa-wallet"></i>Total Saldo</h3>
            <p>Rp <?= number_format($saldo, 0, ',', '.') ?></p>
            <div class="bar"><span style="width: <?= min($terpakai, 100) ?>% ; background: #b91c1c;"></span></div>
            <small><?=$terpakai ?>% dari pemasukan sudah terpakai</small>
        </div>


        <div class="card">
            <h3><i class="fa-solid fa-arrow-down"></i> Total Pemasukan</h3>
            <p>Rp <?= number_format($pemasukan, 0, ',', '.') ?></p>
        </div>

        <div class="card" style="border-left-color: #b91c1c;">
            <h3 style="color: #b91c1c;"><i class="fa-solid fa-arrow-up"></i>Total Pengeluaran</h3>
            <p style="color: #b91c1c;">Rp <?= number_format($pengeluaran, 0, ',', '.') ?></p>
        </div>


    </div>
</div>

</body>
</html>


    </div>
</div>

</body>
</html>
