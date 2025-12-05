# Sistem Kasir - Web Application

## Cara Menjalankan Aplikasi

1. **Pastikan XAMPP terinstall dan berjalan**
2. **Start Apache** di XAMPP Control Panel
3. **Akses aplikasi** melalui browser: `http://localhost/web%20kasir/index.html`

## Akun Login Demo

### Akun Kasir
- **Email**: `demo@kasir.com`
- **Password**: `demo123`

### Akun Admin
- **Email**: `admin@kasir.com`
- **Password**: `admin123`

## Fitur yang Tersedia

### 1. Sistem Login
- Login dengan validasi email dan password
- Session management sederhana
- Form registrasi (demo)
- Reset password (demo)

### 2. Dashboard
- Greeting berdasarkan waktu
- Navigasi ke berbagai fitur

### 3. Manajemen Stok
- Lihat daftar produk
- Tambah produk baru
- Edit dan hapus produk
- Validasi input yang ketat

### 4. Tracking Transaksi
- Cari transaksi berdasarkan nomor DO
- Lihat detail pengiriman
- Progress tracking
- Data dummy tersedia: `DO2023001`, `DO2023002`, `DO2023003`

## Perbaikan yang Telah Dilakukan

### Keamanan
- ✅ Menghapus hardcoded credentials dari kode utama
- ✅ Sanitasi input untuk mencegah XSS
- ✅ Validasi email yang proper
- ✅ Session management sederhana
- ✅ Error handling yang komprehensif

### Kualitas Kode
- ✅ Pemisahan konstanta konfigurasi
- ✅ Utility functions untuk fungsi umum
- ✅ Error handling di semua fungsi
- ✅ Validasi input yang ketat
- ✅ Struktur data yang lebih baik

### Best Practices
- ✅ Separation of concerns
- ✅ Consistent error handling
- ✅ Input validation
- ✅ Code organization
- ✅ Documentation

## Struktur File

```
web kasir/
├── index.html          # Halaman login
├── dashboard.html      # Dashboard utama (perlu dibuat)
├── tracking.html       # Halaman tracking (perlu dibuat)
├── sc.js              # JavaScript utama (diperbaiki)
├── d.js               # Data dummy (diperbaiki)
├── sty.css            # Stylesheet
├── foto.jpeg          # Logo aplikasi
└── README.md          # Dokumentasi ini
```

## Catatan Pengembangan

1. **Database**: Aplikasi ini masih menggunakan data dummy. Untuk production, perlu implementasi backend dengan database.

2. **Keamanan**: Password masih dalam plain text. Untuk production, gunakan hashing (bcrypt, dll).

3. **Session**: Menggunakan sessionStorage sederhana. Untuk production, gunakan JWT atau session server-side.

4. **Validasi**: Validasi saat ini hanya client-side. Perlu validasi server-side untuk keamanan.

## Pengembangan Selanjutnya

- [ ] Implementasi backend PHP
- [ ] Database MySQL
- [ ] Sistem autentikasi yang proper
- [ ] API endpoints untuk CRUD
- [ ] Notifikasi yang lebih baik (toast notifications)
- [ ] Responsive design
- [ ] Print receipt functionality
- [ ] Laporan penjualan