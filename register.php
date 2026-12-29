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
<head>
    <meta charset="UTF-8">
    <title>Daftar Akun</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        * {
         box-sizing: border-box;
        margin: 0;
    }

    body {
        font-family: Arial, sans-serif;
        background: #0f172a;
        color: white;
        text-align: center;
        padding-top: 80px;
    }

    .logo {
        font-size: 40px;
        color: #3b82f6;
    }

    h1 {
        font-size: 20px;
        margin: 15px 0;
    }

    form {
        width: 300px;
        margin: 0 auto 15px;
        padding: 20px;
        background: #162038;
        border-radius: 10px;
        text-align: left;
    }

    .input {
        position: relative;
        margin: 6px 0 15px;
    }

    input {
        width: 100%;
        padding: 10px 36px 10px 10px;
        background: #1c2744;
        color: white;
        border: 1px solid #2c3a5e;
        border-radius: 6px;
    }

    .mata {
        position: absolute;
        top: 10px;
        right: 10px;
        background: none;
        border: none;
        color: #94a3b8;
        cursor: pointer;
    }

    .tombol {
        width: 100%;
        padding: 10px;
        background: #3b82f6;
        color: white;
        border: none;
        border-radius: 6px;
        cursor: pointer;
    }

    .error {
        color: #f87171;
        margin-bottom: 10px;
    }

    a {
        color: #60a5fa;
    }

    small {
        display: block;
        margin-top: 15px;
        color: #64748b;
     }
    </style>
</head>
<body style="background:#0f172a; color:white; font-family:sans-serif; text-align:center; padding-top:80px">
    <h2>Daftar Akun</h2>
    <p><?= $pesan ?></p>
    <form method="POST">
         <?php if ($pesan != ""): 
            ?>
            <p class="error"><?= htmlspecialchars($pesan) ?></p>

        <?php endif; 
        ?>

        <label for="username">Username</label>
        <div class="input">
            <input type="text" name="username" id="username" required>
        </div>

        <label for="password">Password</label>
        <div class="input">
            <input type="password" name="password" id="password" autocomplete="new-password" required>
            <button type="button" class="mata" aria-label="Lihat password"
                onclick="const p = document.getElementById('password'); p.type = p.type === 'password' ? 'text' : 'password';">
                <i class="fa-regular fa-eye"></i>
            </button>
        </div>

        <button type="submit" name="daftar" class="tombol">Daftar</button>
    </form>
    <p><a href="login.php" style="color:#60a5fa">Sudah punya akun? Masuk</a></p>

</body>
</html>