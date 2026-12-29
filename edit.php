
<?php
include "koneksi.php";
include "cek_login.php";


$id = (int) ($_GET['id'] ?? 0);

$query = mysqli_query($koneksi, "SELECT * FROM transaksi WHERE id='$id' AND user_id=$uid");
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
    <link rel="stylesheet" href="css/style.css?v=10">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    <style>
        .container { 
            max-width: 560px; 
            margin: 24px auto; 
            padding: 0 16px; 
        }
        .container h2 { 
            text-align: 
            center; 
        }
        .container form { 
            margin: 0 auto !important;
         }
        .container button { 
            width: 100%;
         }
        header {
            position: static !important;
            border: none !important;
            border-radius: 0 !important;
            padding: 20px 10px 4px !important;

    }
    </style>
</head>
<body>

<header>
    <h1><i class="fa-solid fa-pen-to-square"></i>EDIT TRANSAKSI</h1>
    <p>Perbaiki data keuangan kamu</p>
</header>

<nav>
    <a href="index.php"><i class="fa-solid fa-house"></i>Beranda</a>
    <a href="transaksi.php"><i class="fa-solid fa-file-lines"></i>Data Transaksi</a>
    <a href="tambah.php"><i class="fa-solid fa-circle-plus"></i>Tambah Transaksi</a>
    <a href="laporan.php"><i class="fa-solid fa-chart-column"></i>Laporan</a>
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
