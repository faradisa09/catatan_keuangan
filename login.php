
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        .container { 
            max-width: 380px; 
            width: 90%; 
            margin: 30px auto;
            padding: 24px; 
            background: white; 
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,.08);
         }
        .container h2 { 
            color: #1e3a8a;
             margin: 0 0 16px;
             }
        .container form { 
            background: transparent; 
            box-shadow: none;
            padding: 0; 
            margin: 0;
            width: 100%; 
        }
        .container input { 
            width: 100%;             
            box-sizing: border-box; 
        }
        .container .tombol {
             width: 100%;
             }
        .footer { 
            text-align: center; 
            padding: 20px;
             color: #64748b; 
            }
        body {
             min-height: 100vh; 
             margin: 0;
              display: flex;
               flex-direction: column;
             }
        .footer { 
            margin-top: auto;
             background: white;
            border-top: 1px solid #dee2e6;
             font-size: 14px;
             }
    </style>
</head>
<body>

<header>
    <h1 class="judul-logo">
   <i class="fa-solid fa-wallet"></i> CATATAN KEUANGAN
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
<div class="footer">&copy; 2026 Catatan Keuangan </div>

</body>
</html>
