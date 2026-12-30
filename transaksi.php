
<?php
include "koneksi.php";
include "cek_login.php";

$cari = $_GET['cari'] ?? '';

$
$cari = $_GET['cari'] ?? '';
$jenis = $_GET['jenis'] ?? '';

$sql = "SELECT * FROM transaksi WHERE keterangan LIKE ? AND user_id=$uid";
$kata = "%" . $cari . "%";

if ($jenis == "Pemasukan" || $jenis == "Pengeluaran") {
    $sql .= " AND jenis = ?";
}

$sql .= " ORDER BY tanggal DESC";

$stmt = mysqli_prepare($koneksi, $sql);

if ($jenis == "Pemasukan" || $jenis == "Pengeluaran") {
    mysqli_stmt_bind_param($stmt, "ss", $kata, $jenis);
} else {
    mysqli_stmt_bind_param($stmt, "s", $kata);
}

mysqli_stmt_execute($stmt);
$query = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Transaksi</title>
    <link rel="stylesheet" href="css/style.css?v=4">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>

<header>
    <h1><i class="fa-solid fa-wallet"></i> DATA TRANSAKSI</h1>
    <p>Daftar pemasukan dan pengeluaran</p>
</header>

<nav>
    <a href="index.php"><i class="fa-solid fa-house"></i>Beranda</a>
    <a href="transaksi.php"><i class="fa-solid fa-file-lines"></i>Data Transaksi</a>
    <a href="tambah.php"><i class="fa-solid fa-circle-plus"></i>Tambah Transaksi</a>
    <a href="laporan.php"><i class="fa-solid fa-chart-column"></i>Laporan</a>
</nav>


<div class="container">
    <h2><i class="fa-solid fa-calculator"></i>Daftar Transaksi</h2>


<form method="GET" action="transaksi.php">
    <span class="kotak-cari">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="text" name="cari"
        placeholder="Cari transaksi...">

    </span>
    
    <select name="jenis">
        <option value="">Semua Transaksi</option>
        <option value="Pemasukan">Pemasukan</option>
        <option value="Pengeluaran">Pengeluaran</option>
    </select>

    <button type="submit" class="tombol">Filter</button>
</form>


    <form method="GET" action="transaksi.php" class="form-cari">
        <input
            type="text"
            name="cari"
            placeholder="Cari keterangan transaksi..."
            value="<?= htmlspecialchars($_GET['cari'] ?? '') ?>"
        >
        <button type="submit" class="tombol"><i class="fa-solid fa-magnifying-glass"></i>Cari</button>
        <a href="transaksi.php" class="tombol"><i class="fa-solid fa-rotate"></i>Reset</a>
    </form>

    <br>
    <a href="tambah.php" class="tombol">+ Tambah Transaksi</a>

    <?php if (($_GET['pesan'] ?? '') == 'simpan'): ?>
        <p style="background:#dcfce7; color:#166534; padding:10px; border-radius:6px;">
           <i class="fa-solid fa-circle-check"></i> Data berhasil disimpan.
        </p>
    <?php endif; ?>

    <table>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Keterangan</th>
            <th>Jenis</th>
            <th>Jumlah</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;
        while ($data = mysqli_fetch_assoc($query)) {
            $warna = $data['jenis'] == 'Pemasukan' ? '#166534' : '#b91c1c';
        ?>
         <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($data['tanggal']) ?></td>
            <td><?= htmlspecialchars($data['keterangan']) ?></td>
            <td style="font-weight:bold; color:<?= $warna ?>"><?= htmlspecialchars($data['jenis']) ?></td>
            <td>Rp <?= number_format($data['jumlah'], 0, ',', '.') ?></td>
            <td>
                <a href="edit.php?id=<?= $data['id'] ?>">Edit</a> 
                <a href="hapus.php?id=<?= ($data['id']) ?>
                 onclick="return confirm('Yakin mau hapus data ini? ')">Hapus</a>
                </a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>

