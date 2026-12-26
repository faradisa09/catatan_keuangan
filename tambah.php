<?php
include "cek_login.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Transaksi</title>
    <link rel="stylesheet" href="css/style.css?v=10">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>

<header>
    <h1><i class="fa-solid fa-wallet"></i>TAMBAH TRANSAKSI</h1>
    <p>Catat pemasukan dan pengeluaran kamu</p>
</header>

<nav>
    <a href="index.php"><i class="fa-solid fa-house"></i>Beranda</a>
    <a href="transaksi.php"><i class="fa-solid fa-file-lines"></i> Data Transaksi</a>
    <a href="tambah.php"><i class="fa-solid fa-circle-plus"></i> Tambah Transaksi</a>
    <a href="laporan.php"><i class="fa-solid fa-chart-column"></i> Laporan</a>
</nav>

<div class="container">
    <h2>Form Tambah Transaksi</h2>

    <form action="simpan.php" method="POST">

        <label>Tanggal</label><br>
        <input type="date" name="tanggal" required><br><br>

        <label>Keterangan</label><br>
        <input type="text" name="keterangan"
        placeholder="Contoh: Uang saku" required><br><br>

        <label>Jenis Transaksi</label><br>
        <select name="jenis" required>
            <option value="Pemasukan">Pemasukan</option>
            <option value="Pengeluaran">Pengeluaran</option>
        </select><br><br>

        <label>Jumlah (Rp)</label><br>
        <input type="number" name="jumlah"
        min="1" placeholder="Contoh: 50000" required><br><br>

        <button type="submit" class="tombol">Simpan</button>
        <a href="transaksi.php" class="batal">Batal</a>

    </form>
</div>

</body>
</html>
