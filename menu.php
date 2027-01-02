<?php
$halaman = basename($_SERVER['PHP_SELF']);
?>

<style>
    header.menu-atas {
        display: flex;
        flex-direction: row;
        justify-content: space-between;
        align-items: center;
        padding: 14px 40px;
        background: #1e3a8a;
    }

    header.menu-atas .logo {
        color: white;
        font-size: 20px;
        font-weight: bold;
    }

    header.menu-atas nav {
        display: flex;
        gap: 8px;
        background: none;
        padding: 0;
        margin: 0;
    }

    header.menu-atas a {
        color: white;
        text-decoration: none;
        margin: 0;
        padding: 8px 14px;
        border-radius: 16px;
    }

    header.menu-atas a.aktif {
        background: #3b82f6;
    }

    header.menu-atas a.logout {
        position: static;
        border: 1px solid white;
    }
</style>

<header class="menu-atas">
    <div class="logo">
        <i class="fa-solid fa-wallet"></i> Catatan Keuangan
    </div>

    <nav>
        <a href="index.php"
           class="<?= $halaman == 'index.php' ? 'aktif' : '' ?>">
            Beranda
        </a>

        <a href="transaksi.php"
           class="<?= $halaman == 'transaksi.php' ? 'aktif' : '' ?>">
            Data Transaksi
        </a>

        <a href="tambah.php"
           class="<?= $halaman == 'tambah.php' ? 'aktif' : '' ?>">
            Tambah Transaksi
        </a>

        <a href="laporan.php"
           class="<?= $halaman == 'laporan.php' ? 'aktif' : '' ?>">
            Laporan
        </a>
    </nav>

    <a href="logout.php" class="logout">Logout</a>
</header>