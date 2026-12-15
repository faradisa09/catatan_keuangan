
<?php
include "koneksi.php";
include "cek_login.php";


$id = $_GET['id'];

$query = mysqli_query($koneksi, "SELECT * FROM transaksi WHERE id='$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Data transaksi tidak ditemukan.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Transaksi</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
    <h1>EDIT TRANSAKSI</h1>
    <p>Perbaiki data keuangan kamu</p>
</header>

<nav>
    <a href="index.php">Beranda</a>
    <a href="transaksi.php">Data Transaksi</a>
    <a href="tambah.php">Tambah Transaksi</a>
    <a href="laporan.php">Laporan</a>
</nav>

<div class="container">
    <h2>Form Edit Transaksi</h2>

    <form action="update.php" method="POST">

        <input type="hidden" name="id" value="<?= $data['id'] ?>">

        <label>Tanggal</label>
        <input type="date" name="tanggal"
        value="<?= htmlspecialchars($data['tanggal']) ?>" required>

        <label>Keterangan</label>
        <input type="text" name="keterangan"
        value="<?= htmlspecialchars($data['keterangan']) ?>" required>

        <label>Jenis Transaksi</label>
        <select name="jenis">
            <option value="Pemasukan" <?= $data['jenis']=='Pemasukan'?'selected':'' ?>>Pemasukan</option>
            <option value="Pengeluaran" <?= $data['jenis']=='Pengeluaran'?'selected':'' ?>>Pengeluaran</option>
        </select>

        <label>Jumlah</label>
        <input type="number" name="jumlah"
        value="<?= $data['jumlah'] ?>" min="1" required>

        <button type="submit" class="tombol">Simpan Perubahan</button>

    </form>
</div>

</body>
</html>
