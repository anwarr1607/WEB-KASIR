# Panduan Class CSS - Sistem Kasir

## Daftar Class CSS dan Fungsinya

### 🔘 **Class untuk Tombol (Buttons)**

| Class | Fungsi | Lokasi Penggunaan |
|-------|--------|-------------------|
| `.btn-primary` | Tombol utama (login, submit) | Form login, registrasi |
| `.link-btn` | Tombol berbentuk link | Lupa password, daftar |
| `.edit-btn` | Tombol edit produk | Tabel manajemen stok |
| `.delete-btn` | Tombol hapus produk | Tabel manajemen stok |
| `.copy-do-btn` | Tombol salin nomor DO | Tabel tracking transaksi |
| `.use-do-btn` | Tombol gunakan nomor DO | Tabel tracking transaksi |
| `.action-btn` | Tombol aksi umum | Berbagai tabel |

### 📋 **Class untuk Modal/Popup**

| Class | Fungsi | Lokasi Penggunaan |
|-------|--------|-------------------|
| `.modal` | Container modal utama | Semua popup |
| `.modal-content` | Konten dalam modal | Isi popup |
| `.close` | Tombol tutup modal (X) | Header modal |

### 📊 **Class untuk Status dan Progress**

| Class | Fungsi | Warna/Style |
|-------|--------|-------------|
| `.status-badge` | Badge status umum | Sesuai status |
| `.status-dikirim` | Status "Dikirim" | Biru |
| `.status-diproses` | Status "Diproses" | Kuning |
| `.status-selesai` | Status "Selesai" | Hijau |
| `.progress-bar` | Container progress bar | - |
| `.progress` | Bar progress aktual | Hijau |
| `.progress-mini` | Progress bar kecil | Untuk tabel |
| `.progress-fill` | Isi progress bar mini | Hijau |

### 🏗️ **Class untuk Layout**

| Class | Fungsi | Lokasi Penggunaan |
|-------|--------|-------------------|
| `.login-container` | Container halaman login | index.html |
| `.login-form` | Form login | index.html |
| `.logo-section` | Area logo dan judul | Header |
| `.form-group` | Grup input form | Semua form |
| `.form-options` | Opsi tambahan form | Area lupa password |
| `.register-section` | Area registrasi | Bawah form login |

### 📋 **Class untuk Tabel**

| Class | Fungsi | Lokasi Penggunaan |
|-------|--------|-------------------|
| `.progress-cell` | Cell dengan progress bar | Tabel tracking |
| `.action-buttons` | Container tombol aksi | Kolom aksi tabel |

### 🚨 **Class untuk Alert/Notifikasi**

| Class | Fungsi | Warna/Style |
|-------|--------|-------------|
| `.alert` | Alert umum | - |
| `.alert-error` | Alert error | Merah |
| `.alert-success` | Alert sukses | Hijau |
| `.alert-warning` | Alert peringatan | Kuning |
| `.alert-info` | Alert informasi | Biru |

### 📄 **Class untuk Konten**

| Class | Fungsi | Lokasi Penggunaan |
|-------|--------|-------------------|
| `.tracking-details` | Detail tracking transaksi | Hasil pencarian DO |

## 🎨 **Contoh Penggunaan dalam HTML**

```html
<!-- Tombol Utama -->
<button class="btn-primary">Masuk</button>

<!-- Status Badge -->
<span class="status-badge status-selesai">Selesai</span>

<!-- Progress Bar -->
<div class="progress-bar">
    <div class="progress" style="width: 75%"></div>
</div>

<!-- Tombol Aksi -->
<button class="action-btn edit-btn" data-kode="A11">Edit</button>
<button class="action-btn delete-btn" data-kode="A11">Hapus</button>

<!-- Alert -->
<div class="alert alert-error">Nomor DO tidak ditemukan</div>
```

## 📝 **Tips Penggunaan**

1. **Konsistensi**: Gunakan class yang sama untuk elemen serupa
2. **Kombinasi**: Beberapa class bisa digabung (contoh: `action-btn edit-btn`)
3. **Data Attributes**: Gunakan `data-*` untuk menyimpan data tambahan
4. **Responsive**: Pastikan class mendukung tampilan mobile

## 🔧 **Class yang Perlu Ditambahkan di CSS**

Jika belum ada di file `sty.css`, tambahkan styling untuk:
- `.status-dikirim`, `.status-diproses`, `.status-selesai`
- `.progress-mini`, `.progress-fill`
- `.alert-error`, `.alert-success`, `.alert-warning`, `.alert-info`
- `.action-buttons`