
<?php
session_start();
include "koneksi.php";

$error = "";

if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
    header("Location: index.php");
    exit;
}

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = mysqli_prepare($koneksi,
        "SELECT * FROM users WHERE username = ?"
    );

    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);

    $hasil = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($hasil);

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['login'] = true;
        $_SESSION['username'] = $user['username'];

        header("Location: index.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Catatan Keuangan</title>
    <link rel="stylesheet" href="css/style.css?v=2">
</head>
<body>

<header>
    <h1 class="judul-logo">
    <svg width="42" height="42" viewBox="0 0 24 24"
         fill="none" xmlns="http://www.w3.org/2000/svg">
        <rect x="3" y="6" width="18" height="15" rx="3"
              stroke="#ffffff" stroke-width="1.8"/>
        <path d="M3 9V6C3 4.9 3.9 4 5 4H18"
              stroke="#ffffff" stroke-width="1.8"
              stroke-linecap="round"/>
        <path d="M16 13H21V17H16C14.9 17 14 16.1 14 15C14 13.9 14.9 13 16 13Z"
              stroke="#E8BD65" stroke-width="1.8"/>
        <circle cx="17" cy="15" r="0.8" fill="#E8BD65"/>
    </svg>
    CATATAN KEUANGAN
</h1>
    <p>Silakan masuk ke akun kamu</p>
</header>

<div class="container">
    <h2>Login Admin</h2>

    <?php if ($error != ""): ?>
        <p><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST">
        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit" name="login" class="tombol">
            Login
        </button>
    </form>
</div>

</body>
</html>
