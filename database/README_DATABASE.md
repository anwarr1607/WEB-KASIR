# Database Sistem Kasir

## 📋 Cara Install Database

### 1. Buka phpMyAdmin
- Start XAMPP Apache & MySQL
- Buka browser: `http://localhost/phpmyadmin`

### 2. Import Database
- Klik tab **"Import"**
- Pilih file: `kasir_db.sql`
- Klik **"Go"**

### 3. Verifikasi
Database `kasir_db` akan terbuat dengan tabel:
- ✅ users
- ✅ kategori  
- ✅ produk
- ✅ transaksi
- ✅ detail_transaksi
- ✅ pengiriman

## 🗂️ Struktur Database

### 📊 **Tabel Users**
```sql
id, nama, email, password, role, created_at, updated_at
```

### 📦 **Tabel Produk**
```sql
id, kode_produk, nama_produk, kategori_id, harga, stok, status
```

### 🛒 **Tabel Transaksi**
```sql
id, no_transaksi, user_id, total_amount, status, tanggal_transaksi
```

### 📋 **Tabel Detail Transaksi**
```sql
id, transaksi_id, produk_id, quantity, harga_satuan, subtotal
```

### 🚚 **Tabel Pengiriman**
```sql
id, transaksi_id, no_do, alamat_pengiriman, ongkir, status_pengiriman, progress
```

## 👤 Data User Default

| Email | Password | Role |
|-------|----------|------|
| demo@kasir.com | demo123 | kasir |
| admin@kasir.com | admin123 | admin |
| kasir1@kasir.com | kasir123 | kasir |

## 📦 Data Produk Default

| Kode | Nama | Harga | Stok |
|------|------|-------|------|
| A11 | Sampoerna Mild | 20,000 | 150 |
| A12 | Djarum Super | 35,000 | 75 |
| A13 | Dunhill | 30,000 | 50 |
| B01 | Aqua 600ml | 3,000 | 200 |
| C01 | Indomie Goreng | 3,500 | 100 |

## 🔍 Views untuk Laporan

- **laporan_harian** - Laporan penjualan harian
- **laporan_bulanan** - Laporan penjualan bulanan  
- **produk_terlaris** - Ranking produk terlaris

## ⚙️ Stored Procedures

- **UpdateStok()** - Update stok produk
- **BuatTransaksi()** - Membuat transaksi baru

## 🚀 Query Contoh

```sql
-- Lihat semua produk
SELECT * FROM produk;

-- Lihat transaksi hari ini
SELECT * FROM transaksi WHERE DATE(tanggal_transaksi) = CURDATE();

-- Lihat laporan harian
SELECT * FROM laporan_harian;

-- Cari pengiriman berdasarkan DO
SELECT * FROM pengiriman WHERE no_do = 'DO2023001';
```