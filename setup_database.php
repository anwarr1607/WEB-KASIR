<?php
/**
 * SETUP DATABASE SCRIPT
 * Jalankan script ini untuk membuat database dan tabel
 */

echo "=== SETUP DATABASE KASIR ===\n\n";

// Konfigurasi database default XAMPP
$host = 'localhost';
$username = 'root';
$password = '';
$dbname = 'kasir_db';

try {
    // 1. Koneksi ke MySQL tanpa database
    echo "1. Connecting to MySQL...\n";
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✅ MySQL connection successful\n";
    
    // 2. Buat database jika belum ada
    echo "\n2. Creating database...\n";
    $pdo->exec("CREATE DATABASE IF NOT EXISTS $dbname");
    echo "✅ Database '$dbname' created/exists\n";
    
    // 3. Gunakan database
    $pdo->exec("USE $dbname");
    echo "✅ Using database '$dbname'\n";
    
    // 4. Buat tabel users
    echo "\n3. Creating tables...\n";
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS users (
            id INT PRIMARY KEY AUTO_INCREMENT,
            nama VARCHAR(100) NOT NULL,
            email VARCHAR(100) UNIQUE NOT NULL,
            password VARCHAR(255) NOT NULL,
            role ENUM('admin', 'kasir') DEFAULT 'kasir',
            status ENUM('active', 'inactive', 'suspended') DEFAULT 'active',
            last_login TIMESTAMP NULL,
            failed_attempts INT DEFAULT 0,
            locked_until TIMESTAMP NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )
    ");
    echo "✅ Table 'users' created\n";
    
    // 5. Buat tabel lainnya
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS kategori (
            id INT PRIMARY KEY AUTO_INCREMENT,
            nama_kategori VARCHAR(50) NOT NULL,
            deskripsi TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
    
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS produk (
            id INT PRIMARY KEY AUTO_INCREMENT,
            kode_produk VARCHAR(20) UNIQUE NOT NULL,
            nama_produk VARCHAR(100) NOT NULL,
            kategori_id INT,
            harga DECIMAL(10,2) NOT NULL,
            stok INT DEFAULT 0,
            status ENUM('Tersedia', 'Terbatas', 'Habis') DEFAULT 'Tersedia',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (kategori_id) REFERENCES kategori(id)
        )
    ");
    
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS transaksi (
            id INT PRIMARY KEY AUTO_INCREMENT,
            no_transaksi VARCHAR(20) UNIQUE NOT NULL,
            user_id INT,
            total_amount DECIMAL(10,2) NOT NULL,
            status ENUM('Pending', 'Diproses', 'Dikirim', 'Selesai', 'Dibatalkan') DEFAULT 'Pending',
            tanggal_transaksi TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id)
        )
    ");
    
    echo "✅ All tables created\n";
    
    // 6. Insert data demo dengan password hashed
    echo "\n4. Inserting demo data...\n";
    
    // Cek apakah user demo sudah ada
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
    $stmt->execute(['demo@kasir.com']);
    $count = $stmt->fetchColumn();
    
    if ($count == 0) {
        // Hash password
        $demoPassword = password_hash('demo123', PASSWORD_DEFAULT);
        $adminPassword = password_hash('admin123', PASSWORD_DEFAULT);
        
        $pdo->exec("
            INSERT INTO users (nama, email, password, role, status) VALUES
            ('Demo User', 'demo@kasir.com', '$demoPassword', 'kasir', 'active'),
            ('Administrator', 'admin@kasir.com', '$adminPassword', 'admin', 'active')
        ");
        echo "✅ Demo users created with hashed passwords\n";
    } else {
        echo "✅ Demo users already exist\n";
    }
    
    // Insert kategori
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM kategori");
    $stmt->execute();
    $count = $stmt->fetchColumn();
    
    if ($count == 0) {
        $pdo->exec("
            INSERT INTO kategori (nama_kategori, deskripsi) VALUES
            ('Rokok', 'Produk rokok dan tembakau'),
            ('Minuman', 'Minuman ringan dan air mineral'),
            ('Makanan', 'Makanan ringan dan instan'),
            ('Lainnya', 'Produk lain-lain')
        ");
        echo "✅ Categories created\n";
    }
    
    // Insert produk
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM produk");
    $stmt->execute();
    $count = $stmt->fetchColumn();
    
    if ($count == 0) {
        $pdo->exec("
            INSERT INTO produk (kode_produk, nama_produk, kategori_id, harga, stok, status) VALUES
            ('A11', 'Sampoerna Mild', 1, 20000, 150, 'Tersedia'),
            ('A12', 'Djarum Super', 1, 35000, 75, 'Tersedia'),
            ('B01', 'Aqua 600ml', 2, 3000, 200, 'Tersedia'),
            ('B02', 'Coca Cola 330ml', 2, 5000, 100, 'Tersedia'),
            ('C01', 'Indomie Goreng', 3, 3500, 100, 'Tersedia')
        ");
        echo "✅ Products created\n";
    }
    
    echo "\n=== SETUP COMPLETE ===\n";
    echo "✅ Database: $dbname\n";
    echo "✅ Host: $host\n";
    echo "✅ Username: $username\n";
    echo "✅ Password: (empty)\n\n";
    
    echo "🎯 DEMO ACCOUNTS:\n";
    echo "Kasir: demo@kasir.com / demo123\n";
    echo "Admin: admin@kasir.com / admin123\n\n";
    
    echo "🚀 NEXT STEPS:\n";
    echo "1. Test login: http://localhost/web%20kasir/\n";
    echo "2. Try registration\n";
    echo "3. DELETE this setup file after testing\n";
    
} catch (PDOException $e) {
    echo "❌ Database error: " . $e->getMessage() . "\n";
    echo "\n🔧 TROUBLESHOOTING:\n";
    echo "1. Make sure XAMPP is running\n";
    echo "2. Start Apache and MySQL in XAMPP Control Panel\n";
    echo "3. Check if MySQL is running on port 3306\n";
    echo "4. Try accessing phpMyAdmin: http://localhost/phpmyadmin/\n";
}
?>