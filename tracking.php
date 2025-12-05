<?php
session_start();

// Cek login
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

require_once 'api/config.php';

$tracking_result = null;
$all_shipments = [];

// Proses pencarian tracking
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['search_do'])) {
    $do_number = $_POST['doNumber'] ?? '';
    
    if (!empty($do_number)) {
        try {
            $stmt = $pdo->prepare("
                SELECT p.*, t.no_transaksi, t.total_amount, t.tanggal_transaksi 
                FROM pengiriman p 
                JOIN transaksi t ON p.transaksi_id = t.id 
                WHERE p.no_do = ?
            ");
            $stmt->execute([$do_number]);
            $tracking_result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$tracking_result) {
                $error = 'Nomor DO tidak ditemukan';
            }
        } catch(PDOException $e) {
            $error = 'Database error: ' . $e->getMessage();
        }
    } else {
        $error = 'Nomor DO harus diisi';
    }
}

// Ambil semua data pengiriman untuk tabel
try {
    $stmt = $pdo->query("
        SELECT p.*, t.no_transaksi 
        FROM pengiriman p 
        JOIN transaksi t ON p.transaksi_id = t.id 
        ORDER BY p.created_at DESC
    ");
    $all_shipments = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $all_shipments = [];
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
    <title>Tracking Transaksi - KASIR</title>
    <link rel="stylesheet" href="sty.css">
</head>
<body>
    <div class="dashboard-container">
        <!-- Header -->
        <header class="dashboard-header">
            <div class="header-left">
                <img src="foto.jpeg" alt="Logo" class="logo" style="max-width: 50px;">
                <h1>Tracking Transaksi</h1>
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
                <li><a href="stok.php" class="nav-link">Manajemen Stok</a></li>
                <li><a href="tracking.php" class="nav-link active">Tracking Transaksi</a></li>
                <li class="dropdown">
                    <a href="#" class="nav-link">Laporan</a>
                    <div class="dropdown-content">
                        <a href="laporan-harian.php">Laporan Harian</a>
                        <a href="laporan-bulanan.php">Laporan Bulanan</a>
                        <a href="laporan-tahunan.php">Laporan Tahunan</a>
                    </div>
                </li>
            </ul>
        </nav>

        <!-- Main Content -->
        <main class="tracking-main">
            <h2 style="margin-bottom: 2rem; color: #2c3e50;">🚚 Tracking Transaksi</h2>
            
            <!-- Form Pencarian -->
            <form method="POST" class="tracking-form">
                <div class="form-group">
                    <label for="doNumber">Nomor DO (Delivery Order)</label>
                    <input type="text" id="doNumber" name="doNumber" placeholder="Masukkan nomor DO, contoh: DO2023001" value="<?= $_POST['doNumber'] ?? '' ?>">
                </div>
                <button type="submit" name="search_do" class="btn-primary">Cari Transaksi</button>
            </form>

            <?php if (isset($error)): ?>
                <div class="alert alert-error"><?= $error ?></div>
            <?php endif; ?>

            <!-- Hasil Pencarian -->
            <?php if ($tracking_result): ?>
            <div class="tracking-result">
                <div class="tracking-details">
                    <h3>Detail Pengiriman</h3>
                    <p><strong>No DO:</strong> <?= htmlspecialchars($tracking_result['no_do']) ?></p>
                    <p><strong>No Transaksi:</strong> <?= htmlspecialchars($tracking_result['no_transaksi']) ?></p>
                    <p><strong>Status:</strong> <span class="status-badge status-<?= strtolower($tracking_result['status_pengiriman']) ?>"><?= $tracking_result['status_pengiriman'] ?></span></p>
                    
                    <div class="progress-bar">
                        <div class="progress" style="width: <?= $tracking_result['progress'] ?>%"></div>
                    </div>
                    <p>Progress: <?= $tracking_result['progress'] ?>%</p>
                    
                    <p><strong>Alamat:</strong> <?= htmlspecialchars($tracking_result['alamat_pengiriman']) ?></p>
                    <p><strong>Ongkir:</strong> Rp <?= number_format($tracking_result['ongkir'], 0, ',', '.') ?></p>
                    <p><strong>Tanggal Kirim:</strong> <?= date('d/m/Y', strtotime($tracking_result['tanggal_kirim'])) ?></p>
                    <p><strong>Total Pembayaran:</strong> Rp <?= number_format($tracking_result['total_amount'], 0, ',', '.') ?></p>
                </div>
            </div>
            <?php endif; ?>

            <!-- Data Pengiriman Tersedia -->
            <div class="dummy-section">
                <h3 style="margin-bottom: 1rem; color: #2c3e50;">📋 Data Pengiriman Tersedia</h3>
                <p style="color: #718096; margin-bottom: 1rem;">Klik nomor DO untuk mengisi form pencarian</p>
                
                <table class="stock-table dummy-table">
                    <thead>
                        <tr>
                            <th>Nomor DO</th>
                            <th>No Transaksi</th>
                            <th>Status</th>
                            <th>Progress</th>
                            <th>Ongkir</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($all_shipments as $shipment): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($shipment['no_do']) ?></strong></td>
                            <td><?= htmlspecialchars($shipment['no_transaksi']) ?></td>
                            <td><span class="status-badge status-<?= strtolower($shipment['status_pengiriman']) ?>"><?= $shipment['status_pengiriman'] ?></span></td>
                            <td>
                                <div class="progress-mini">
                                    <div class="progress-fill" style="width: <?= $shipment['progress'] ?>%"></div>
                                </div>
                                <span><?= $shipment['progress'] ?>%</span>
                            </td>
                            <td>Rp <?= number_format($shipment['ongkir'], 0, ',', '.') ?></td>
                            <td class="action-buttons">
                                <button class="copy-do-btn" onclick="copyDO('<?= $shipment['no_do'] ?>')">Salin</button>
                                <button class="use-do-btn" onclick="useDO('<?= $shipment['no_do'] ?>')">Gunakan</button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <script>
    function copyDO(doNumber) {
        navigator.clipboard.writeText(doNumber).then(() => {
            alert('Nomor DO ' + doNumber + ' berhasil disalin!');
        }).catch(() => {
            alert('Nomor DO: ' + doNumber);
        });
    }
    
    function useDO(doNumber) {
        document.getElementById('doNumber').value = doNumber;
        document.getElementById('doNumber').focus();
        document.getElementById('doNumber').scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
    </script>
</body>
</html>