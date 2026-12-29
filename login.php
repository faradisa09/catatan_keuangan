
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

    $stmt = mysqli_prepare($koneksi,"SELECT * FROM users WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $user = mysqli_fetch_assoc(mysqli_stmt_get_result ($stmt));

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['login'] = true;
        $_SESSION['username'] = $user['username'];
        $_SESSION['user_id'] = $user['id'];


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
   
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>

    * {
        box-sizing: border-box;
        margin: 0;
    }
    body {
        font-family: 'Segoe UI', sans-serif;
        background: #0f172a;
        color: white;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 16px;
    }
    .logo {
        width: 52px;
        height: 52px;
        display: grid;
        place-items: center;
        background: #3b82f6;
        border-radius: 12px;
        font-size: 24px;
    }
    h1 {
        font-size: 20px;
    }

    form {
        width: 90%;
        max-width: 300px;
        padding: 16px;
        background: #162038;
        border: 1px solid #24304d;
        border-radius: 12px;
    }
    label {
        display: block;
        margin-bottom: 6px;
        font-size: 13px;
    }
    .input {
        position: relative;
        margin-bottom: 14px;
    }
    input {
        width: 100%;
        padding: 10px 36px 10px 12px;
        color: white;
        background: #1c2744;
        border: 1px solid #2c3a5e;
        border-radius: 6px;
    }

    
    .mata {
        position: absolute;
        top: 12px;
        right: 12px;
        background: none;
        border: 0;
        color: #94a3b8;
        cursor: pointer;
    }
    .tombol {
        width: 100%;
        padding: 10px;
        background: #3b82f6;
        color: white;
        border: 0;
        border-radius: 6px;
        cursor: pointer;
    }
    .error {
        margin-bottom: 10px;
        color: #f87171;
        font-size: 13px;
    }
    small {
        color: #64748b;
    }
    * { box-sizing: border-box; }
        body { margin: 0; }
    </style>
</head>
<body>

<div class="logo"><i class="fa-solid fa-wallet"></i></div>
<h1>Catatan Keuangan</h1>


    <form method="POST">
    <?php if ($error != ""): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <label>Username</label>
    <div class="input">
        <input type="text" name="username"  required>
    </div>
        <label>Password</label>
        <div class="input">
            <input type="password" name="password" id="password" required>
            <button type="button" class="mata" aria-label="Lihat password"
                onclick="const p = document.getElementById('password'); p.type = p.type === 'password' ? 'text' : 'password';">
                <i class="fa-regular fa-eye"></i>
            </button>
        </div>

        <button type="submit" name="login" class="tombol">
            Masuk
        </button>
    </form>
    <a href="register.php" style="color:#60a5fa">Belum punya akun? Daftar</a>
<small>&copy; 2026 Catatan Keuangan </small>

</body>
</html>
