<?php
session_start();

// Set session dummy jika belum ada
if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 1;
    $_SESSION['user_name'] = 'Demo User';
}

$success = '';
$error = '';
$db_error = null;
$products = [];

// Koneksi database
try {
    require_once 'api/config.php';
    
    // Proses tambah produk
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_product'])) {
        $kode = $_POST['kodeBarang'] ?? '';
        $nama = $_POST['namaBarang'] ?? '';
        $harga = $_POST['harga'] ?? 0;
        $stok = $_POST['stok'] ?? 0;
        $status = $_POST['status'] ?? '';
        
        if (!empty($kode) && !empty($nama) && $harga > 0 && $stok >= 0 && !empty($status)) {
            // Cek kode sudah ada
            $stmt = $pdo->prepare("SELECT id FROM produk WHERE kode_produk = ?");
            $stmt->execute([$kode]);
            
            if (!$stmt->fetch()) {
                $stmt = $pdo->prepare("INSERT INTO produk (kode_produk, nama_produk, kategori_id, harga, stok, status) VALUES (?, ?, 1, ?, ?, ?)");
                $stmt->execute([$kode, $nama, $harga, $stok, $status]);
                $success = 'Produk berhasil ditambahkan ke database';
            } else {
                $error = 'Kode produk sudah ada';
            }
        } else {
            $error = 'Semua field harus diisi dengan benar';
        }
    }
    
    // Proses hapus produk
    if (isset($_GET['delete'])) {
        $stmt = $pdo->prepare("DELETE FROM produk WHERE id = ?");
        $stmt->execute([$_GET['delete']]);
        $success = 'Produk berhasil dihapus';
    }
    
    // Ambil data produk dari database
    $stmt = $pdo->query("SELECT * FROM produk ORDER BY kode_produk");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch(Exception $e) {
    $db_error = $e->getMessage();
    // Data dummy sebagai fallback
    $products = [
        ['id' => 1, 'kode_produk' => 'A11', 'nama_produk' => 'Sampoerna Mild', 'harga' => 20000, 'stok' => 150, 'status' => 'Tersedia'],
        ['id' => 2, 'kode_produk' => 'A12', 'nama_produk' => 'Djarum Super', 'harga' => 35000, 'stok' => 75, 'status' => 'Tersedia'],
        ['id' => 3, 'kode_produk' => 'A13', 'nama_produk' => 'Dunhill', 'harga' => 30000, 'stok' => 50, 'status' => 'Terbatas'],
        ['id' => 4, 'kode_produk' => 'B01', 'nama_produk' => 'Aqua 600ml', 'harga' => 3000, 'stok' => 200, 'status' => 'Tersedia'],
        ['id' => 5, 'kode_produk' => 'C01', 'nama_produk' => 'Indomie Goreng', 'harga' => 3500, 'stok' => 100, 'status' => 'Tersedia'],
    ];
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
    <title>Manajemen Stok - KASIR</title>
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
        
        .stok-main { 
            background: white; 
            margin: 2rem; 
            padding: 2rem; 
            border-radius: 12px; 
            box-shadow: 0 2px 8px rgba(0,0,0,0.1); 
        }
        
        .stok-header { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin-bottom: 2rem; 
        }
        
        .btn-primary { 
            background: #007bff; 
            color: white; 
            padding: 0.75rem 1.5rem; 
            text-decoration: none; 
            border-radius: 6px; 
            border: none;
            cursor: pointer;
            transition: background 0.3s;
        }
        
        .btn-primary:hover { background: #0056b3; }
        
        .stock-table { 
            width: 100%; 
            border-collapse: collapse; 
            border-radius: 8px; 
            overflow: hidden; 
            box-shadow: 0 2px 8px rgba(0,0,0,0.05); 
        }
        
        .stock-table th, .stock-table td { 
            padding: 1rem; 
            text-align: left; 
            border-bottom: 1px solid #e9ecef; 
        }
        
        .stock-table th { 
            background: #2c3e50; 
            color: white; 
            font-weight: 600; 
        }
        
        .stock-table tr:hover { 
            background: #f8f9fa; 
        }
        
        .action-btn { 
            padding: 0.25rem 0.75rem; 
            margin-right: 0.5rem; 
            border: none; 
            border-radius: 4px; 
            cursor: pointer; 
            font-size: 0.8rem; 
            text-decoration: none;
            display: inline-block;
        }
        
        .edit-btn { 
            background: #ffc107; 
            color: #212529; 
        }
        
        .delete-btn { 
            background: #dc3545; 
            color: white; 
        }
        
        .modal { 
            display: none; 
            position: fixed; 
            z-index: 1000; 
            left: 0; 
            top: 0; 
            width: 100%; 
            height: 100%; 
            background-color: rgba(0, 0, 0, 0.5); 
        }
        
        .modal-content { 
            background-color: white; 
            margin: 5% auto; 
            padding: 2rem; 
            border-radius: 12px; 
            width: 90%; 
            max-width: 500px; 
            position: relative; 
        }
        
        .close { 
            position: absolute; 
            top: 1rem; 
            right: 1.5rem; 
            font-size: 1.5rem; 
            cursor: pointer; 
        }
        
        .form-group { 
            margin-bottom: 1rem; 
        }
        
        .form-group label { 
            display: block; 
            margin-bottom: 0.5rem; 
            font-weight: 500; 
        }
        
        .form-group input, .form-group select { 
            width: 100%; 
            padding: 0.75rem; 
            border: 2px solid #e9ecef; 
            border-radius: 6px; 
            font-size: 1rem; 
        }
        
        .alert { 
            padding: 1rem; 
            margin-bottom: 1rem; 
            border-radius: 6px; 
        }
        
        .alert-success { 
            background-color: #d4edda; 
            color: #155724; 
            border: 1px solid #c3e6cb; 
        }
        
        .alert-error { 
            background-color: #f8d7da; 
            color: #721c24; 
            border: 1px solid #f5c6cb; 
        }
        
        .debug-info {
            padding: 0.5rem;
            text-align: center;
            font-size: 0.9rem;
            border-bottom: 1px solid #c3e6cb;
        }
    </style>
</head>
<body>
    <div class="debug-info" style="background: <?= $db_error ? '#f8d7da' : '#d4edda' ?>">
        <?php if ($db_error): ?>
            ❌ Database Error: <?= htmlspecialchars($db_error) ?> | Menggunakan data dummy
        <?php else: ?>
            ✅ Database terhubung | User: <?= $_SESSION['user_name'] ?> | Total produk: <?= count($products) ?>
        <?php endif; ?>
    </div>
    
    <div class="dashboard-container">
        <!-- Header -->
        <header class="dashboard-header">
            <div class="header-left">
                <img src="foto.jpeg" alt="Logo" class="logo">
                <h1>Manajemen Stok</h1>
            </div>
            <div class="header-right">
                <span class="greeting">Selamat datang, <?= $_SESSION['user_name'] ?></span>
                <a href="?logout=1" class="btn-secondary">Keluar</a>
            </div>
        </header>

        <!-- Navigation -->
        <nav class="dashboard-nav">
            <ul>
                <li><a href="dashboard.php" class="nav-link">Dashboard</a></li>
                <li><a href="stok.php" class="nav-link active">Manajemen Stok</a></li>
                <li><a href="tracking.php" class="nav-link">Tracking Transaksi</a></li>
            </ul>
        </nav>

        <!-- Main Content -->
        <main class="stok-main">
            <div class="stok-header">
                <h2 style="color: #2c3e50;">📦 Manajemen Stok Produk</h2>
                <button id="addStockBtn" class="btn-primary">+ Tambah Produk</button>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-error"><?= $error ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?= $success ?></div>
            <?php endif; ?>

            <!-- Tabel Stok -->
            <table class="stock-table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                    <tr>
                        <td><?= htmlspecialchars($product['kode_produk']) ?></td>
                        <td><?= htmlspecialchars($product['nama_produk']) ?></td>
                        <td>Rp <?= number_format($product['harga'], 0, ',', '.') ?></td>
                        <td><?= $product['stok'] ?></td>
                        <td><?= $product['status'] ?></td>
                        <td>
                            <button class="action-btn edit-btn" onclick="alert('Fitur edit akan segera tersedia')">Edit</button>
                            <?php if (!$db_error): ?>
                                <a href="?delete=<?= $product['id'] ?>" class="action-btn delete-btn" onclick="return confirm('Yakin hapus produk ini?')">Hapus</a>
                            <?php else: ?>
                                <button class="action-btn delete-btn" onclick="alert('Database tidak terhubung')">Hapus</button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </main>
    </div>

    <!-- Modal Tambah Stok -->
    <div id="addStockModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2 style="margin-bottom: 1.5rem; color: #2c3e50;">Tambah Produk Baru</h2>
            <form method="POST">
                <div class="form-group">
                    <label for="kodeBarang">Kode Barang</label>
                    <input type="text" id="kodeBarang" name="kodeBarang" placeholder="Contoh: A14" required>
                </div>
                <div class="form-group">
                    <label for="namaBarang">Nama Barang</label>
                    <input type="text" id="namaBarang" name="namaBarang" placeholder="Contoh: Marlboro Red" required>
                </div>
                <div class="form-group">
                    <label for="harga">Harga</label>
                    <input type="number" id="harga" name="harga" placeholder="Contoh: 25000" min="0" required>
                </div>
                <div class="form-group">
                    <label for="stok">Jumlah Stok</label>
                    <input type="number" id="stok" name="stok" placeholder="Contoh: 100" min="0" required>
                </div>
                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status" required>
                        <option value="">Pilih Status</option>
                        <option value="Tersedia">Tersedia</option>
                        <option value="Terbatas">Terbatas</option>
                        <option value="Habis">Habis</option>
                    </select>
                </div>
                <div style="display: flex; gap: 1rem;">
                    <?php if (!$db_error): ?>
                        <button type="submit" name="add_product" class="btn-primary">Simpan ke Database</button>
                    <?php else: ?>
                        <button type="button" class="btn-primary" onclick="alert('Database tidak terhubung')">Database Error</button>
                    <?php endif; ?>
                    <button type="button" class="btn-secondary" onclick="document.getElementById('addStockModal').style.display='none'">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <script>
    document.getElementById('addStockBtn').addEventListener('click', function() {
        document.getElementById('addStockModal').style.display = 'block';
    });
    
    document.querySelector('.close').addEventListener('click', function() {
        document.getElementById('addStockModal').style.display = 'none';
    });
    
    window.addEventListener('click', function(event) {
        if (event.target == document.getElementById('addStockModal')) {
            document.getElementById('addStockModal').style.display = 'none';
        }
    });
    </script>
</body>
</html>