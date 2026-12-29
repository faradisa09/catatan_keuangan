
<?php
include "koneksi.php";
include "cek_login.php";


$id = $_POST['id'];
$tanggal = $_POST['tanggal'];
$keterangan = $_POST['keterangan'];
$jenis = $_POST['jenis'];
$jumlah = $_POST['jumlah'];

$query = mysqli_prepare($koneksi,
"UPDATE transaksi SET tanggal=?, keterangan=?, jenis=?, jumlah=? WHERE id=? AND user_id=$uid");

mysqli_stmt_bind_param($query, "sssii",
$tanggal, $keterangan, $jenis, $jumlah, $id);

mysqli_stmt_execute($query);

header("Location: transaksi.php");
exit;

?>