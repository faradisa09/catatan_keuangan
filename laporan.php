
<?php
include "koneksi.php";
include "cek_login.php";


$bulan = $_GET['bulan'] ?? date('Y-m');

$stmt = mysqli_prepare($koneksi,
    "SELECT
    SUM(CASE WHEN jenis='Pemasukan' THEN jumlah ELSE 0 END) AS pemasukan,
    SUM(CASE WHEN jenis='Pengeluaran' THEN jumlah ELSE 0 END) AS pengeluaran
    FROM transaksi
    WHERE DATE_FORMAT(tanggal, '%Y-%m') = ? AND user_id=$uid"
);

mysqli_stmt_bind_param($stmt, "s", $bulan);
mysqli_stmt_execute($stmt);

$hasil = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

$pemasukan = $hasil['pemasukan'] ?? 0;
$pengeluaran = $hasil['pengeluaran'] ?? 0;
$saldo = $pemasukan - $pengeluaran;

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan</title>
    <link rel="stylesheet" href="css/style.css?v=10">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
    .ringkasan {
        display: flex;
        gap: 16px;
        margin-bottom: 16px;
    }

    .ringkasan .card {
        flex: 1;
        width: auto !important;
        margin: 0 !important;
    }

    .ringkasan .card:nth-child(2) {
        border-left-color: #b91c1c !important;
    }

    .ringkasan .card:nth-child(3) {
        border-left-color: #1e3a8a !important;
    }
     .ringkasan {
        display: grid !important;
        grid-template-columns: 1fr 1fr 1fr;
    }

    .ringkasan button {
        grid-column: 1;
        justify-self: start;
    }
</style>
</head>
<body>

<header>
    <h1><i class="fa-solid fa-chart-column"></i>LAPORAN KEUANGAN</h1>
    <p>Ringkasan keuangan pribadi</p>
</header>

<nav>
    <a href="index.php"><i class="fa-solid fa-house"></i> Beranda</a>
    <a href="transaksi.php"><i class="fa-solid fa-file-lines"></i> Data Transaksi</a>
    <a href="tambah.php"><i class="fa-solid fa-circle-plus"></i> Tambah Transaksi</a>
    <a href="laporan.php"><i class="fa-solid fa-chart-column"></i> Laporan</a>
</nav>

<div class="container">
    
<form method="GET" action="laporan.php">
    <label>Pilih Bulan:</label>

    <input type="month" name="bulan"
    value="<?= htmlspecialchars($bulan) ?>">

    <button type="submit" class="tombol" style="background: silver; color: black;">
        Tampilkan Laporan
    </button>
</form>

<br>

    <h2>Ringkasan Keuangan</h2>

<div class="ringkasan" >
    <div class="card">
        <h3>Total Pemasukan</h3>
        <p>Rp <?= number_format($pemasukan,0,',','.') ?></p>
    </div>

    <div class="card">
        <h3>Total Pengeluaran</h3>
        <p>Rp <?= number_format($pengeluaran,0,',','.') ?></p>
    </div>

    <div class="card">
        <h3>Sisa Saldo</h3>
        <p>Rp <?= number_format($saldo,0,',','.') ?></p>
    </div>

    <button class="tombol" onclick="window.print()">
        Cetak Laporan
    </button>
</div>


</div>
    
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="container">
    <h2>Grafik Keuangan</h2>
    <canvas id="grafikKeuangan"></canvas>
</div>

<script>
new Chart(document.getElementById('grafikKeuangan'), {
    type: 'bar',
    data: {
        labels: ['Pemasukan', 'Pengeluaran'],
        datasets: [{
            label: 'Jumlah Uang',
            data: [
                <?= (float)$pemasukan ?>,
                <?= (float)$pengeluaran ?>
            ],
            backgroundColor: ['#15803d', '#b91c1c']
        }]
    }
});
</script>
</body>
</html>

