<?php
session_start();

// Set session dummy jika belum ada
if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 1;
    $_SESSION['user_name'] = 'Demo User';
}

// Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - KASIR</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f5f7fa; }
        
        .dashboard-container { min-height: 100vh; }
        
        .dashboard-header { 
            background: white; 
            padding: 1rem 2rem; 
            box-shadow: 0 2px 4px rgba(0,0,0,0.1); 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
        }
        
        .header-left { display: flex; align-items: center; }
        .header-left h1 { margin-left: 1rem; color: #2c3e50; }
        .logo { max-width: 50px; border-radius: 8px; }
        
        .header-right { display: flex; align-items: center; gap: 1rem; }
        .greeting { color: #495057; }
        
        .btn-secondary { 
            background: #6c757d; 
            color: white; 
            padding: 0.5rem 1rem; 
            text-decoration: none; 
            border-radius: 4px; 
        }
        
        .dashboard-nav { background: #2c3e50; }
        .dashboard-nav ul { 
            list-style: none; 
            margin: 0; 
            padding: 0; 
            display: flex; 
        }
        
        .nav-link { 
            color: white; 
            text-decoration: none; 
            padding: 1rem 1.5rem; 
            display: block; 
            transition: background 0.3s;
        }
        
        .nav-link:hover, .nav-link.active { background: #34495e; }
        
        .dashboard-main { padding: 2rem; }
        
        .dashboard-cards { 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); 
            gap: 1.5rem; 
        }
        
        .card { 
            background: white; 
            padding: 1.5rem; 
            border-radius: 12px; 
            box-shadow: 0 2px 8px rgba(0,0,0,0.1); 
            text-align: center; 
            transition: transform 0.3s;
        }
        
        .card:hover { transform: translateY(-4px); }
        
        .card-icon { 
            font-size: 3rem; 
            margin-bottom: 1rem; 
        }
        
        .card h3 { 
            margin-bottom: 0.5rem; 
            color: #2c3e50; 
        }
        
        .card p { 
            margin-bottom: 1rem; 
            color: #6c757d; 
        }
        
        .btn-primary { 
            background: #007bff; 
            color: white; 
            padding: 0.75rem 1.5rem; 
            text-decoration: none; 
            border-radius: 6px; 
            display: inline-block; 
            transition: background 0.3s;
        }
        
        .btn-primary:hover { background: #0056b3; }
        
        .debug-info {
            background: #d4edda;
            padding: 0.5rem;
            text-align: center;
            font-size: 0.9rem;
            border-bottom: 1px solid #c3e6cb;
        }
    </style>
</head>
<body>
    <div class="debug-info">
        ✅ Dashboard berhasil dimuat | User: <?= $_SESSION['user_name'] ?>
    </div>
    
    <div class="dashboard-container">
        <!-- Header -->
        <header class="dashboard-header">
            <div class="header-left">
                <img src="foto.jpeg" alt="Logo" class="logo">
                <h1>KASIR Dashboard</h1>
            </div>
            <div class="header-right">
                <span class="greeting">Selamat datang, <?= $_SESSION['user_name'] ?></span>
                <a href="?logout=1" class="btn-secondary">Keluar</a>
            </div>
        </header>

        <!-- Navigation -->
        <nav class="dashboard-nav">
            <ul>
                <li><a href="dashboard.php" class="nav-link active">Dashboard</a></li>
                <li><a href="stok.php" class="nav-link">Manajemen Stok</a></li>
                <li><a href="tracking.php" class="nav-link">Tracking Transaksi</a></li>
            </ul>
        </nav>

        <!-- Main Content -->
        <main class="dashboard-main">
            <div class="dashboard-cards">
                <div class="card">
                    <div class="card-icon">📦</div>
                    <h3>Manajemen Stok</h3>
                    <p>Kelola inventori produk, tambah stok baru, dan pantau ketersediaan barang</p>
                    <a href="stok.php" class="btn-primary">Kelola Stok</a>
                </div>

                <div class="card">
                    <div class="card-icon">🚚</div>
                    <h3>Tracking Transaksi</h3>
                    <p>Lacak status pengiriman dan transaksi berdasarkan nomor DO</p>
                    <a href="tracking.php" class="btn-primary">Lacak Transaksi</a>
                </div>

                <div class="card">
                    <div class="card-icon">💰</div>
                    <h3>Penjualan Hari Ini</h3>
                    <p style="font-size: 1.5rem; font-weight: bold; color: #28a745;">Rp 2.450.000</p>
                    <small style="color: #28a745;">↗ +12% dari kemarin</small>
                </div>

                <div class="card">
                    <div class="card-icon">📊</div>
                    <h3>Total Transaksi</h3>
                    <p style="font-size: 1.5rem; font-weight: bold; color: #007bff;">47 transaksi</p>
                    <small style="color: #6c757d;">Hari ini</small>
                </div>

                <div class="card">
                    <div class="card-icon">⚠️</div>
                    <h3>Stok Menipis</h3>
                    <p style="font-size: 1.5rem; font-weight: bold; color: #ffc107;">3 produk</p>
                    <a href="stok.php" class="btn-primary">Lihat Detail</a>
                </div>

                <div class="card">
                    <div class="card-icon">📈</div>
                    <h3>Laporan</h3>
                    <p>Lihat laporan penjualan dan analisis bisnis</p>
                    <a href="#" class="btn-primary">Lihat Laporan</a>
                </div>
            </div>
        </main>
    </div>
</body>
</html>