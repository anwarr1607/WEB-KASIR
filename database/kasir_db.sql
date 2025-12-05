-- ================================================
-- DATABASE SISTEM KASIR
-- ================================================

-- Buat database
CREATE DATABASE IF NOT EXISTS kasir_db;
USE kasir_db;

-- ================================================
-- TABEL USERS (Pengguna)
-- ================================================
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'kasir') DEFAULT 'kasir',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ================================================
-- TABEL KATEGORI PRODUK
-- ================================================
CREATE TABLE kategori (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama_kategori VARCHAR(50) NOT NULL,
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ================================================
-- TABEL PRODUK
-- ================================================
CREATE TABLE produk (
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
);

-- ================================================
-- TABEL TRANSAKSI
-- ================================================
CREATE TABLE transaksi (
    id INT PRIMARY KEY AUTO_INCREMENT,
    no_transaksi VARCHAR(20) UNIQUE NOT NULL,
    user_id INT,
    total_amount DECIMAL(10,2) NOT NULL,
    status ENUM('Pending', 'Diproses', 'Dikirim', 'Selesai', 'Dibatalkan') DEFAULT 'Pending',
    tanggal_transaksi TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- ================================================
-- TABEL DETAIL TRANSAKSI
-- ================================================
CREATE TABLE detail_transaksi (
    id INT PRIMARY KEY AUTO_INCREMENT,
    transaksi_id INT,
    produk_id INT,
    quantity INT NOT NULL,
    harga_satuan DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (transaksi_id) REFERENCES transaksi(id) ON DELETE CASCADE,
    FOREIGN KEY (produk_id) REFERENCES produk(id)
);

-- ================================================
-- TABEL PENGIRIMAN
-- ================================================
CREATE TABLE pengiriman (
    id INT PRIMARY KEY AUTO_INCREMENT,
    transaksi_id INT,
    no_do VARCHAR(20) UNIQUE NOT NULL,
    alamat_pengiriman TEXT,
    ongkir DECIMAL(10,2) DEFAULT 0,
    status_pengiriman ENUM('Diproses', 'Dikirim', 'Selesai') DEFAULT 'Diproses',
    progress INT DEFAULT 0,
    tanggal_kirim DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (transaksi_id) REFERENCES transaksi(id)
);

-- ================================================
-- INSERT DATA DUMMY
-- ================================================

-- Insert Users
INSERT INTO users (nama, email, password, role) VALUES
('Demo User', 'demo@kasir.com', 'demo123', 'kasir'),
('Administrator', 'admin@kasir.com', 'admin123', 'admin'),
('Kasir 1', 'kasir1@kasir.com', 'kasir123', 'kasir');

-- Insert Kategori
INSERT INTO kategori (nama_kategori, deskripsi) VALUES
('Rokok', 'Produk rokok dan tembakau'),
('Minuman', 'Minuman ringan dan air mineral'),
('Makanan', 'Makanan ringan dan instan'),
('Lainnya', 'Produk lain-lain');

-- Insert Produk
INSERT INTO produk (kode_produk, nama_produk, kategori_id, harga, stok, status) VALUES
('A11', 'Sampoerna Mild', 1, 20000, 150, 'Tersedia'),
('A12', 'Djarum Super', 1, 35000, 75, 'Tersedia'),
('A13', 'Dunhill', 1, 30000, 50, 'Terbatas'),
('B01', 'Aqua 600ml', 2, 3000, 200, 'Tersedia'),
('B02', 'Coca Cola 330ml', 2, 5000, 100, 'Tersedia'),
('C01', 'Indomie Goreng', 3, 3500, 100, 'Tersedia'),
('C02', 'Chitato', 3, 8000, 80, 'Tersedia'),
('D01', 'Pulsa 10k', 4, 11000, 50, 'Tersedia');

-- Insert Transaksi
INSERT INTO transaksi (no_transaksi, user_id, total_amount, status, tanggal_transaksi) VALUES
('TRX001', 1, 130000, 'Selesai', '2023-10-15 08:30:00'),
('TRX002', 1, 190000, 'Selesai', '2023-10-15 09:15:00'),
('TRX003', 1, 300000, 'Diproses', '2023-10-20 10:45:00');

-- Insert Detail Transaksi
INSERT INTO detail_transaksi (transaksi_id, produk_id, quantity, harga_satuan, subtotal) VALUES
-- TRX001
(1, 3, 4, 30000, 120000),
(1, 4, 10, 3000, 30000),
-- TRX002
(2, 2, 5, 35000, 175000),
(2, 6, 5, 3500, 17500),
-- TRX003
(3, 1, 15, 20000, 300000);

-- Insert Pengiriman
INSERT INTO pengiriman (transaksi_id, no_do, alamat_pengiriman, ongkir, status_pengiriman, progress, tanggal_kirim) VALUES
(1, 'DO2023001', 'Jl. Merdeka No. 123, Jakarta', 20000, 'Dikirim', 75, '2023-10-15'),
(2, 'DO2023002', 'Jl. Sudirman No. 456, Bandung', 35000, 'Selesai', 100, '2023-10-05'),
(3, 'DO2023003', 'Jl. Thamrin No. 789, Surabaya', 30000, 'Diproses', 50, '2023-10-20');

-- ================================================
-- VIEWS UNTUK LAPORAN
-- ================================================

-- View Laporan Harian
CREATE VIEW laporan_harian AS
SELECT 
    DATE(t.tanggal_transaksi) as tanggal,
    COUNT(t.id) as total_transaksi,
    SUM(t.total_amount) as total_penjualan,
    SUM(dt.quantity) as total_item
FROM transaksi t
LEFT JOIN detail_transaksi dt ON t.id = dt.transaksi_id
WHERE t.status = 'Selesai'
GROUP BY DATE(t.tanggal_transaksi)
ORDER BY tanggal DESC;

-- View Laporan Bulanan
CREATE VIEW laporan_bulanan AS
SELECT 
    YEAR(t.tanggal_transaksi) as tahun,
    MONTH(t.tanggal_transaksi) as bulan,
    COUNT(t.id) as total_transaksi,
    SUM(t.total_amount) as total_penjualan,
    AVG(t.total_amount) as rata_rata_transaksi
FROM transaksi t
WHERE t.status = 'Selesai'
GROUP BY YEAR(t.tanggal_transaksi), MONTH(t.tanggal_transaksi)
ORDER BY tahun DESC, bulan DESC;

-- View Produk Terlaris
CREATE VIEW produk_terlaris AS
SELECT 
    p.kode_produk,
    p.nama_produk,
    k.nama_kategori,
    SUM(dt.quantity) as total_terjual,
    SUM(dt.subtotal) as total_penjualan
FROM detail_transaksi dt
JOIN produk p ON dt.produk_id = p.id
JOIN kategori k ON p.kategori_id = k.id
JOIN transaksi t ON dt.transaksi_id = t.id
WHERE t.status = 'Selesai'
GROUP BY p.id
ORDER BY total_terjual DESC;

-- ================================================
-- STORED PROCEDURES
-- ================================================

-- Procedure untuk update stok
DELIMITER //
CREATE PROCEDURE UpdateStok(
    IN p_produk_id INT,
    IN p_quantity INT
)
BEGIN
    DECLARE current_stok INT;
    
    SELECT stok INTO current_stok FROM produk WHERE id = p_produk_id;
    
    UPDATE produk 
    SET stok = stok - p_quantity,
        status = CASE 
            WHEN (stok - p_quantity) <= 0 THEN 'Habis'
            WHEN (stok - p_quantity) <= 10 THEN 'Terbatas'
            ELSE 'Tersedia'
        END
    WHERE id = p_produk_id;
END //
DELIMITER ;

-- Procedure untuk membuat transaksi
DELIMITER //
CREATE PROCEDURE BuatTransaksi(
    IN p_no_transaksi VARCHAR(20),
    IN p_user_id INT,
    IN p_total_amount DECIMAL(10,2)
)
BEGIN
    INSERT INTO transaksi (no_transaksi, user_id, total_amount, status)
    VALUES (p_no_transaksi, p_user_id, p_total_amount, 'Pending');
    
    SELECT LAST_INSERT_ID() as transaksi_id;
END //
DELIMITER ;

-- ================================================
-- INDEXES UNTUK PERFORMA
-- ================================================
CREATE INDEX idx_transaksi_tanggal ON transaksi(tanggal_transaksi);
CREATE INDEX idx_transaksi_status ON transaksi(status);
CREATE INDEX idx_produk_kode ON produk(kode_produk);
CREATE INDEX idx_pengiriman_no_do ON pengiriman(no_do);
CREATE INDEX idx_users_email ON users(email);

-- ================================================
-- SELESAI
-- ================================================
SELECT 'Database kasir_db berhasil dibuat!' as status;