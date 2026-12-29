<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;

}
$uid = (int) ($_SESSION['user_id'] ?? 0);
if (isset($_GET['id'])){
    $id = $_GET['id'];
    $stmt = mysqli_prepare($koneksi, "DELETE FROM transaksi WHERE id = ? AND user_id=$uid");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    
}
header("Location: index.php");
    exit;
?>