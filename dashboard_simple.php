<?php
session_start();

// Set session untuk test
if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 1;
    $_SESSION['user_name'] = 'Test User';
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Simple</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f5f7fa; }
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        .header { background: white; padding: 20px; margin-bottom: 20px; border-radius: 8px; }
        .cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; }
        .card { background: white; padding: 20px; border-radius: 8px; text-align: center; }
        .btn { background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; display: inline-block; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Dashboard Kasir</h1>
            <p>Selamat datang, <?= $_SESSION['user_name'] ?></p>
        </div>
        
        <div class="cards">
            <div class="card">
                <h3>📦 Manajemen Stok</h3>
                <p>Kelola produk dan inventory</p>
                <a href="stok.php" class="btn">Kelola Stok</a>
            </div>
            
            <div class="card">
                <h3>🚚 Tracking</h3>
                <p>Lacak status pengiriman</p>
                <a href="tracking.php" class="btn">Lacak Transaksi</a>
            </div>
            
            <div class="card">
                <h3>💰 Penjualan</h3>
                <p>Rp 0</p>
                <small>Hari ini</small>
            </div>
            
            <div class="card">
                <h3>📊 Laporan</h3>
                <p>Lihat laporan penjualan</p>
                <a href="laporan-harian.php" class="btn">Lihat Laporan</a>
            </div>
        </div>
        
        <p><a href="index.php">Logout</a></p>
    </div>
</body>
</html>