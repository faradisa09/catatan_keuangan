
<?php
include "koneksi.php";
include "cek_login.php";


$bulan = $_GET['bulan'] ?? date('Y-m');

$stmt = mysqli_prepare($koneksi,
    "SELECT
    SUM(CASE WHEN jenis='Pemasukan' THEN jumlah ELSE 0 END) AS pemasukan,
    SUM(CASE WHEN jenis='Pengeluaran' THEN jumlah ELSE 0 END) AS pengeluaran
    FROM transaksi
    WHERE DATE_FORMAT(tanggal, '%Y-%m') = ?"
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
    <link rel="stylesheet" href="css/style.css?v=2">
</head>
<body>

<header>
    <h1>LAPORAN KEUANGAN</h1>
    <p>Ringkasan keuangan pribadi</p>
</header>

<nav>
    <a href="index.php">Beranda</a>
    <a href="transaksi.php">Data Transaksi</a>
    <a href="tambah.php">Tambah Transaksi</a>
    <a href="laporan.php">Laporan</a>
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

