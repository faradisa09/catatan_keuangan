<?php
include "koneksi.php";

$username = "faradisa";
$password = password_hash("faracantik", PASSWORD_DEFAULT);

$stmt = mysqli_prepare($koneksi,
    "INSERT INTO users (username, password) VALUES (?, ?)"
);

mysqli_stmt_bind_param($stmt, "ss", $username, $password);

if (mysqli_stmt_execute($stmt)) {
    echo "Akun admin berhasil dibuat!";
} else {
    echo "Akun gagal dibuat: " . mysqli_error($koneksi);
}
?>