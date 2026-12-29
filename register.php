<?php
include "koneksi.php";
$pesan = "";

if (isset($_POST['daftar'])) {
    $username = trim($_POST['username']);
    $hash = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $cek = mysqli_prepare($koneksi, "SELECT id FROM users WHERE username = ?");
    mysqli_stmt_bind_param($cek, "s", $username);
    mysqli_stmt_execute($cek);

    if (mysqli_fetch_assoc(mysqli_stmt_get_result($cek))) {
        $pesan = "Username sudah dipakai.";
    } else {
        $stmt = mysqli_prepare($koneksi, "INSERT INTO users (username, password) VALUES (?, ?)");
        mysqli_stmt_bind_param($stmt, "ss", $username, $hash);
        mysqli_stmt_execute($stmt);
        header("Location: login.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Daftar Akun</title></head>
<body style="background:#0f172a; color:white; font-family:sans-serif; text-align:center; padding-top:80px">
    <h2>Daftar Akun</h2>
    <p><?= $pesan ?></p>
    <form method="POST">
        <p><input type="text" name="username" placeholder="Username" required></p>
        <p><input type="password" name="password" placeholder="Password" required></p>
        <button type="submit" name="daftar">Daftar</button>
    </form>
    <p><a href="login.php" style="color:#60a5fa">Sudah punya akun? Masuk</a></p>
</body>
</html>