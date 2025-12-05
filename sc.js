/**
 * ========================================
 * SISTEM KASIR - JAVASCRIPT UTAMA
 * ========================================
 * File ini berisi semua fungsi JavaScript untuk aplikasi kasir
 * Termasuk: Login, Dashboard, Manajemen Stok, Tracking Transaksi
 */

/**
 * KONFIGURASI APLIKASI
 * Berisi semua konstanta dan pengaturan aplikasi
 */
const CONFIG = {
    MIN_PASSWORD_LENGTH: 6,
    EMAIL_REGEX: /^[^\s@]+@[^\s@]+\.[^\s@]+$/,
    DEMO_CREDENTIALS: {
        email: 'demo@kasir.com',
        password: 'demo123'
    },
    GREETING_HOURS: {
        MORNING: 12,
        AFTERNOON: 15,
        EVENING: 19
    }
};

/**
 * FUNGSI-FUNGSI UTILITY
 * Kumpulan fungsi bantuan yang digunakan di seluruh aplikasi
 */
const Utils = {
    // SANITASI HTML - Mencegah serangan XSS
    sanitizeHTML: (str) => {
        const div = document.createElement('div');
        div.textContent = str;
        return div.innerHTML;
    },
    
    // TAMPILKAN NOTIFIKASI - Menampilkan pesan ke pengguna
    showNotification: (message, type = 'info') => {
        // Log ke console untuk debugging
        console.log(`[${type.toUpperCase()}] ${message}`);
        alert(message); // Sementara masih pakai alert, nanti bisa diganti toast
    },
    
    // VALIDASI EMAIL - Memeriksa format email yang benar
    validateEmail: (email) => {
        return CONFIG.EMAIL_REGEX.test(email);
    },
    
    // PENANGANAN ERROR - Menangani error dan menampilkan pesan yang user-friendly
    handleError: (error, context = '') => {
        console.error(`Error in ${context}:`, error);
        Utils.showNotification('Terjadi kesalahan. Silakan coba lagi.', 'error');
    }
};

/**
 * TAMPILKAN SALAM BERDASARKAN WAKTU
 * Menampilkan salam yang sesuai dengan waktu saat ini
 * Pagi (00-12), Siang (12-15), Sore (15-19), Malam (19-24)
 */
function displayGreeting() {
    try {
        const greetingElement = document.getElementById('greeting');
        if (!greetingElement) return;
        
        const hour = new Date().getHours();
        let greeting = '';
        
        if (hour < CONFIG.GREETING_HOURS.MORNING) {
            greeting = 'Selamat pagi';
        } else if (hour < CONFIG.GREETING_HOURS.AFTERNOON) {
            greeting = 'Selamat siang';
        } else if (hour < CONFIG.GREETING_HOURS.EVENING) {
            greeting = 'Selamat sore';
        } else {
            greeting = 'Selamat malam';
        }
        
        greetingElement.textContent = greeting;
    } catch (error) {
        Utils.handleError(error, 'displayGreeting');
    }
}

/**
 * SETUP MODAL DIALOG
 * Mengatur semua modal (popup) dalam aplikasi:
 * - Modal Lupa Password
 * - Modal Registrasi
 * - Modal Tambah Stok
 */
function setupModals() {
    // Modal Lupa Password
    const forgotPasswordBtn = document.getElementById('forgotPasswordBtn');
    const forgotPasswordModal = document.getElementById('forgotPasswordModal');
    
    if (forgotPasswordBtn && forgotPasswordModal) {
        forgotPasswordBtn.addEventListener('click', function() {
            forgotPasswordModal.style.display = 'block';
        });
    }
    
    // Modal Daftar
    const registerBtn = document.getElementById('registerBtn');
    const registerModal = document.getElementById('registerModal');
    
    if (registerBtn && registerModal) {
        registerBtn.addEventListener('click', function() {
            registerModal.style.display = 'block';
        });
    }
    
    // Modal Tambah Stok
    const addStockBtn = document.getElementById('addStockBtn');
    const addStockModal = document.getElementById('addStockModal');
    
    if (addStockBtn && addStockModal) {
        addStockBtn.addEventListener('click', function() {
            addStockModal.style.display = 'block';
        });
    }
    
    // Tutup modal
    const closeButtons = document.querySelectorAll('.close');
    closeButtons.forEach(button => {
        button.addEventListener('click', function() {
            const modal = this.closest('.modal');
            modal.style.display = 'none';
        });
    });
    
    // Tutup modal saat klik di luar
    window.addEventListener('click', function(event) {
        const modals = document.querySelectorAll('.modal');
        modals.forEach(modal => {
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        });
    });
}

/**
 * SETUP FORM LOGIN
 * Mengatur validasi dan proses login pengguna
 * Memeriksa email dan password, lalu redirect ke dashboard
 */
function setupLoginForm() {
    try {
        const loginForm = document.getElementById('loginForm');
        if (!loginForm) return;
        
        loginForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            try {
                const email = document.getElementById('email')?.value?.trim();
                const password = document.getElementById('password')?.value;
                
                // Validasi input
                if (!email || !password) {
                    Utils.showNotification('Email dan password harus diisi', 'warning');
                    return;
                }
                
                if (!Utils.validateEmail(email)) {
                    Utils.showNotification('Format email tidak valid', 'warning');
                    return;
                }
                
                // Login menggunakan API PHP
                fetch('api/login.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        email: email,
                        password: password
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Simpan session
                        sessionStorage.setItem('isLoggedIn', 'true');
                        sessionStorage.setItem('userEmail', data.user.email);
                        sessionStorage.setItem('userName', data.user.nama);
                        sessionStorage.setItem('userRole', data.user.role);
                        
                        Utils.showNotification(data.message, 'success');
                        window.location.href = 'dashboard.html';
                    } else {
                        Utils.showNotification(data.message, 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    Utils.showNotification('Terjadi kesalahan koneksi', 'error');
                });
            } catch (error) {
                Utils.handleError(error, 'login form submission');
            }
        });
    } catch (error) {
        Utils.handleError(error, 'setupLoginForm');
    }
}

/**
 * SETUP FORM LUPA PASSWORD
 * Mengatur form untuk reset password (simulasi)
 * Validasi email dan tampilkan pesan konfirmasi
 */
function setupForgotPasswordForm() {
    try {
        const forgotPasswordForm = document.getElementById('forgotPasswordForm');
        if (!forgotPasswordForm) return;
        
        forgotPasswordForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            try {
                const email = document.getElementById('resetEmail')?.value?.trim();
                
                if (!email) {
                    Utils.showNotification('Email harus diisi', 'warning');
                    return;
                }
                
                if (!Utils.validateEmail(email)) {
                    Utils.showNotification('Format email tidak valid', 'warning');
                    return;
                }
                
                Utils.showNotification(`Link reset password telah dikirim ke ${Utils.sanitizeHTML(email)}`, 'success');
                document.getElementById('forgotPasswordModal').style.display = 'none';
                forgotPasswordForm.reset();
            } catch (error) {
                Utils.handleError(error, 'forgot password form submission');
            }
        });
    } catch (error) {
        Utils.handleError(error, 'setupForgotPasswordForm');
    }
}

/**
 * SETUP FORM REGISTRASI
 * Mengatur form pendaftaran pengguna baru (simulasi)
 * Validasi semua field termasuk kekuatan password
 */
function setupRegisterForm() {
    try {
        const registerForm = document.getElementById('registerForm');
        if (!registerForm) return;
        
        registerForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            try {
                const name = document.getElementById('regName')?.value?.trim();
                const email = document.getElementById('regEmail')?.value?.trim();
                const password = document.getElementById('regPassword')?.value;
                const confirmPassword = document.getElementById('regConfirmPassword')?.value;
                
                // Validasi lengkap
                if (!name || !email || !password || !confirmPassword) {
                    Utils.showNotification('Semua field harus diisi', 'warning');
                    return;
                }
                
                if (!Utils.validateEmail(email)) {
                    Utils.showNotification('Format email tidak valid', 'warning');
                    return;
                }
                
                if (password !== confirmPassword) {
                    Utils.showNotification('Konfirmasi password tidak sesuai', 'warning');
                    return;
                }
                
                if (password.length < 8) {
                    Utils.showNotification('Password harus minimal 8 karakter', 'warning');
                    return;
                }
                
                // Validasi kekuatan password
                const passwordRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)[a-zA-Z\d@$!%*?&]{8,}$/;
                if (!passwordRegex.test(password)) {
                    Utils.showNotification('Password harus mengandung minimal 1 huruf besar, 1 huruf kecil, dan 1 angka', 'warning');
                    return;
                }
                
                // Register menggunakan API PHP
                fetch('api/register.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        nama: name,
                        email: email,
                        password: password,
                        confirmPassword: confirmPassword
                    })
                })
                .then(response => response.json())
                .then(data => {
                    Utils.showNotification(data.message, data.success ? 'success' : 'error');
                    
                    if (data.success) {
                        document.getElementById('registerModal').style.display = 'none';
                        registerForm.reset();
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    Utils.showNotification('Terjadi kesalahan koneksi', 'error');
                });
            } catch (error) {
                Utils.handleError(error, 'register form submission');
            }
        });
    } catch (error) {
        Utils.handleError(error, 'setupRegisterForm');
    }
}

/**
 * SETUP TRACKING TRANSAKSI
 * Mengatur pencarian dan tampilan detail transaksi
 * Berdasarkan nomor DO (Delivery Order)
 */
function setupTracking() {
    try {
        const searchBtn = document.getElementById('searchBtn');
        if (!searchBtn) return;
        
        searchBtn.addEventListener('click', function() {
            try {
                const doNumber = document.getElementById('doNumber')?.value?.trim();
                const resultDiv = document.getElementById('trackingResult');
                
                if (!doNumber) {
                    Utils.showNotification('Nomor DO harus diisi', 'warning');
                    return;
                }
                
                if (!resultDiv) {
                    Utils.showNotification('Element hasil tidak ditemukan', 'error');
                    return;
                }
                
                // Cari data pengiriman dengan error handling
                const pengiriman = window.dataPengiriman?.find(item => item.noDO === doNumber);
                
                if (pengiriman) {
                    const statusClass = getStatusClass(pengiriman.status);
                    
                    // Sanitasi data sebelum ditampilkan
                    const sanitizedData = {
                        noDO: Utils.sanitizeHTML(pengiriman.noDO),
                        namaMahasiswa: Utils.sanitizeHTML(pengiriman.namaMahasiswa),
                        status: Utils.sanitizeHTML(pengiriman.status),
                        progress: Math.max(0, Math.min(100, pengiriman.progress || 0)),
                        ekspedisi: Utils.sanitizeHTML(pengiriman.ekspedisi),
                        tanggalKirim: Utils.sanitizeHTML(pengiriman.tanggalKirim),
                        totalPembayaran: pengiriman.totalPembayaran || 0
                    };
                    
                    resultDiv.innerHTML = `
                        <div class="tracking-details">
                            <h3>Detail Pengiriman</h3>
                            <p><strong>No transaksi:</strong> ${sanitizedData.noDO}</p>
                            <p><strong>kode barang:</strong> ${sanitizedData.namaMahasiswa}</p>
                            <p><strong>jumlah:</strong> <span class="status-badge ${statusClass}">${sanitizedData.status}</span></p>
                            
                            <div class="progress-bar">
                                <div class="progress" style="width: ${sanitizedData.progress}%"></div>
                            </div>
                            <p>Progress: ${sanitizedData.progress}%</p>
                            
                            <p><strong>harga satuan:</strong> ${sanitizedData.ekspedisi}</p>
                            <p><strong>Tanggal Kirim:</strong> ${sanitizedData.tanggalKirim}</p>
                            <p><strong>Total Pembayaran:</strong> Rp ${sanitizedData.totalPembayaran.toLocaleString('id-ID')}</p>
                        </div>
                    `;
                } else {
                    resultDiv.innerHTML = '<div class="alert alert-error">Nomor DO tidak ditemukan</div>';
                }
            } catch (error) {
                Utils.handleError(error, 'tracking search');
            }
        });
    } catch (error) {
        Utils.handleError(error, 'setupTracking');
    }
}

/**
 * HELPER: DAPATKAN CLASS CSS UNTUK STATUS
 * Mengembalikan nama class CSS berdasarkan status transaksi
 * Untuk styling warna yang berbeda per status
 */
function getStatusClass(status) {
    const statusMap = {
        'Dikirim': 'status-dikirim',
        'Diproses': 'status-diproses',
        'Selesai': 'status-selesai'
    };
    return statusMap[status] || '';
}

/**
 * SETUP MANAJEMEN STOK PRODUK
 * Mengatur tampilan dan pengelolaan stok produk:
 * - Tampilkan daftar produk
 * - Form tambah produk baru
 * - Validasi input
 */
function setupStokBahanAjar() {
    try {
        const tableBody = document.getElementById('stockTableBody');
        if (!tableBody) return;
        
        // Tampilkan data awal
        displayStokData();
        
        // Setup form tambah stok
        const addStockForm = document.getElementById('addStockForm');
        if (!addStockForm) return;
        
        addStockForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            try {
                const kodeBahan = document.getElementById('kodeBarang')?.value?.trim();
                const namaBahan = document.getElementById('namaBarang')?.value?.trim();
                const stokValue = document.getElementById('stok')?.value;
                const status = document.getElementById('status')?.value;
                
                // Validasi lengkap
                if (!kodeBahan || !namaBahan || !stokValue || !status) {
                    Utils.showNotification('Semua field harus diisi', 'warning');
                    return;
                }
                
                const stok = parseInt(stokValue);
                if (isNaN(stok) || stok < 0) {
                    Utils.showNotification('Stok harus berupa angka positif', 'warning');
                    return;
                }
                
                // Cek duplikasi kode
                if (window.dataBahanAjar?.some(item => item.kode === kodeBahan)) {
                    Utils.showNotification('Kode barang sudah ada', 'warning');
                    return;
                }
                
                // Tambahkan data baru dengan sanitasi
                const newItem = {
                    kode: Utils.sanitizeHTML(kodeBahan),
                    nama: Utils.sanitizeHTML(namaBahan),
                    stok: stok,
                    status: Utils.sanitizeHTML(status)
                };
                
                if (window.dataBahanAjar) {
                    window.dataBahanAjar.push(newItem);
                } else {
                    window.dataBahanAjar = [newItem];
                }
                
                // Perbarui tabel
                displayStokData();
                
                // Tutup modal dan reset form
                const modal = document.getElementById('addStockModal');
                if (modal) modal.style.display = 'none';
                addStockForm.reset();
                
                Utils.showNotification('Stok berhasil ditambahkan', 'success');
            } catch (error) {
                Utils.handleError(error, 'add stock form submission');
            }
        });
    } catch (error) {
        Utils.handleError(error, 'setupStokBahanAjar');
    }
}

/**
 * TAMPILKAN DATA STOK PRODUK
 * Menampilkan semua produk dalam bentuk tabel
 * Dengan tombol Edit dan Hapus untuk setiap produk
 */
function displayStokData() {
    try {
        const tableBody = document.getElementById('stockTableBody');
        if (!tableBody) return;
        
        tableBody.innerHTML = '';
        
        if (!window.dataBahanAjar || !Array.isArray(window.dataBahanAjar)) {
            tableBody.innerHTML = '<tr><td colspan="5">Tidak ada data</td></tr>';
            return;
        }
        
        window.dataBahanAjar.forEach(item => {
            if (!item || typeof item !== 'object') return;
            
            const row = document.createElement('tr');
            
            // Sanitasi data sebelum ditampilkan
            const sanitizedItem = {
                kode: Utils.sanitizeHTML(item.kode || ''),
                nama: Utils.sanitizeHTML(item.nama || ''),
                stok: parseInt(item.stok) || 0,
                status: Utils.sanitizeHTML(item.status || '')
            };
            
            row.innerHTML = `
                <td>${sanitizedItem.kode}</td>
                <td>${sanitizedItem.nama}</td>
                <td>${sanitizedItem.stok}</td>
                <td>${sanitizedItem.status}</td>
                <td>
                    <button class="action-btn edit-btn" data-kode="${sanitizedItem.kode}">Edit</button>
                    <button class="action-btn delete-btn" data-kode="${sanitizedItem.kode}">Hapus</button>
                </td>
            `;
            
            tableBody.appendChild(row);
        });
        
        // Setup event listener untuk tombol edit dan hapus
        setupActionButtons();
    } catch (error) {
        Utils.handleError(error, 'displayStokData');
    }
}

/**
 * SETUP TOMBOL AKSI PRODUK
 * Fungsi ini mengatur tombol Edit dan Hapus di tabel produk
 * - Edit: Untuk mengubah data produk (belum diimplementasi)
 * - Hapus: Untuk menghapus produk dari daftar
 */
function setupActionButtons() {
    try {
        // TOMBOL EDIT PRODUK
        // Class: .edit-btn - Tombol untuk mengedit data produk (fitur belum aktif)
        const editButtons = document.querySelectorAll('.edit-btn');
        
        // TOMBOL HAPUS PRODUK
        // Class: .delete-btn - Tombol untuk menghapus produk dari daftar
        const deleteButtons = document.querySelectorAll('.delete-btn');
        
        editButtons.forEach(button => {
            button.addEventListener('click', function() {
                try {
                    const kode = this.getAttribute('data-kode');
                    Utils.showNotification(`Fitur edit untuk kode ${Utils.sanitizeHTML(kode)} akan diimplementasikan`, 'info');
                } catch (error) {
                    Utils.handleError(error, 'edit button click');
                }
            });
        });
        
        deleteButtons.forEach(button => {
            button.addEventListener('click', function() {
                try {
                    const kode = this.getAttribute('data-kode');
                    
                    if (confirm(`Apakah Anda yakin ingin menghapus stok dengan kode ${Utils.sanitizeHTML(kode)}?`)) {
                        if (!window.dataBahanAjar || !Array.isArray(window.dataBahanAjar)) {
                            Utils.showNotification('Data tidak ditemukan', 'error');
                            return;
                        }
                        
                        const index = window.dataBahanAjar.findIndex(item => item && item.kode === kode);
                        if (index !== -1) {
                            window.dataBahanAjar.splice(index, 1);
                            displayStokData();
                            Utils.showNotification('Stok berhasil dihapus', 'success');
                        } else {
                            Utils.showNotification('Data tidak ditemukan', 'error');
                        }
                    }
                } catch (error) {
                    Utils.handleError(error, 'delete button click');
                }
            });
        });
    } catch (error) {
        Utils.handleError(error, 'setupActionButtons');
    }
}

/**
 * SETUP TOMBOL LOGOUT
 * Fungsi ini mengatur tombol keluar dari aplikasi
 * - Menghapus data session pengguna
 * - Redirect ke halaman login
 */
function setupLogout() {
    try {
        const logoutBtn = document.getElementById('logoutBtn');
        if (!logoutBtn) return;
        
        logoutBtn.addEventListener('click', function() {
            try {
                if (confirm('Apakah Anda yakin ingin keluar?')) {
                    // Hapus session data
                    sessionStorage.removeItem('isLoggedIn');
                    sessionStorage.removeItem('userEmail');
                    
                    // Redirect ke halaman login
                    window.location.href = 'index.html';
                }
            } catch (error) {
                Utils.handleError(error, 'logout process');
            }
        });
    } catch (error) {
        Utils.handleError(error, 'setupLogout');
    }
}

/**
 * CEK STATUS LOGIN PENGGUNA
 * Fungsi ini memeriksa apakah pengguna sudah login atau belum
 * - Jika belum login tapi akses dashboard → redirect ke login
 * - Jika sudah login tapi di halaman login → redirect ke dashboard
 */
function checkLoginSession() {
    try {
        const isLoggedIn = sessionStorage.getItem('isLoggedIn');
        const currentPage = window.location.pathname;
        
        // Jika di halaman dashboard tapi belum login, redirect ke login
        if (currentPage.includes('dashboard.html') && !isLoggedIn) {
            window.location.href = 'index.html';
            return false;
        }
        
        // Jika di halaman login tapi sudah login, redirect ke dashboard
        if (currentPage.includes('index.html') && isLoggedIn) {
            window.location.href = 'dashboard.html';
            return false;
        }
        
        return true;
    } catch (error) {
        Utils.handleError(error, 'checkLoginSession');
        return false;
    }
}

/**
 * INISIALISASI APLIKASI
 * Fungsi utama yang dijalankan saat halaman selesai dimuat
 * Menginisialisasi semua fitur aplikasi kasir
 */
document.addEventListener('DOMContentLoaded', function() {
    try {
        // Cek session login terlebih dahulu
        if (!checkLoginSession()) return;
        
        // Inisialisasi semua fungsi
        displayGreeting();
        setupModals();
        setupLoginForm();
        setupForgotPasswordForm();
        setupRegisterForm();
        setupTracking();
        setupStokBahanAjar();
        setupLogout();
        
        // Tampilkan data dummy di halaman tracking
        if (window.location.pathname.includes('tracking.html')) {
            displayDummyDataInTracking();
        }
        
        console.log('Aplikasi kasir berhasil diinisialisasi');
    } catch (error) {
        Utils.handleError(error, 'DOM initialization');
    }
});
/**
 * TAMPILKAN DATA TRANSAKSI DI HALAMAN TRACKING
 * Fungsi ini menampilkan daftar transaksi dummy dalam bentuk tabel
 * Setiap baris memiliki tombol 'Salin' dan 'Gunakan' untuk nomor DO
 */
function displayDummyDataInTracking() {
    try {
        const tableBody = document.getElementById('dummyTableBody');
        if (!tableBody) return;
        
        if (!window.dataPengiriman || !Array.isArray(window.dataPengiriman)) {
            tableBody.innerHTML = '<tr><td colspan="6">Tidak ada data pengiriman</td></tr>';
            return;
        }
        
        tableBody.innerHTML = '';
        
        window.dataPengiriman.forEach(item => {
            if (!item || typeof item !== 'object') return;
            
            const row = document.createElement('tr');
            const statusClass = getStatusClass(item.status);
            const progress = Math.max(0, Math.min(100, item.progress || 0));
            
            // Sanitasi data
            const sanitizedItem = {
                noDO: Utils.sanitizeHTML(item.noDO || ''),
                namaMahasiswa: Utils.sanitizeHTML(item.namaMahasiswa || ''),
                status: Utils.sanitizeHTML(item.status || ''),
                ekspedisi: Utils.sanitizeHTML(item.ekspedisi || '')
            };
            
            row.innerHTML = `
                <td><strong>${sanitizedItem.noDO}</strong></td>
                <td>${sanitizedItem.namaMahasiswa}</td>
                <td><span class="${statusClass}">${sanitizedItem.status}</span></td>
                <td class="progress-cell">
                    <div class="progress-mini">
                        <div class="progress-fill" style="width: ${progress}%"></div>
                    </div>
                    <span>${progress}%</span>
                </td>
                <td>${sanitizedItem.ekspedisi}</td>
                <td class="action-buttons">
                    <button class="copy-do-btn" data-do="${sanitizedItem.noDO}">Salin</button>
                    <button class="use-do-btn" data-do="${sanitizedItem.noDO}">Gunakan</button>
                </td>
            `;
            
            tableBody.appendChild(row);
        });
        
        // Setup event listener untuk tombol
        setupDummyTableButtons();
    } catch (error) {
        Utils.handleError(error, 'displayDummyDataInTracking');
    }
}

/**
 * SETUP TOMBOL DI TABEL TRANSAKSI
 * Fungsi ini mengatur tombol-tombol di tabel data transaksi:
 * - Tombol 'Salin': Menyalin nomor DO ke clipboard
 * - Tombol 'Gunakan': Mengisi nomor DO ke form pencarian
 */
function setupDummyTableButtons() {
    try {
        // TOMBOL SALIN NOMOR DO
        // Class: .copy-do-btn - Tombol untuk menyalin nomor DO ke clipboard
        const copyButtons = document.querySelectorAll('.copy-do-btn');
        copyButtons.forEach(button => {
            button.addEventListener('click', function() {
                try {
                    const doNumber = this.getAttribute('data-do');
                    if (!doNumber) return;
                    
                    if (navigator.clipboard && navigator.clipboard.writeText) {
                        navigator.clipboard.writeText(doNumber).then(() => {
                            Utils.showNotification(`Nomor DO ${Utils.sanitizeHTML(doNumber)} berhasil disalin!`, 'success');
                        }).catch(() => {
                            // Fallback untuk browser yang tidak support clipboard API
                            Utils.showNotification(`Nomor DO: ${Utils.sanitizeHTML(doNumber)}`, 'info');
                        });
                    } else {
                        Utils.showNotification(`Nomor DO: ${Utils.sanitizeHTML(doNumber)}`, 'info');
                    }
                } catch (error) {
                    Utils.handleError(error, 'copy button click');
                }
            });
        });
        
        // TOMBOL GUNAKAN NOMOR DO
        // Class: .use-do-btn - Tombol untuk mengisi nomor DO ke form pencarian
        const useButtons = document.querySelectorAll('.use-do-btn');
        useButtons.forEach(button => {
            button.addEventListener('click', function() {
                try {
                    const doNumber = this.getAttribute('data-do');
                    const doInput = document.getElementById('doNumber');
                    
                    if (doInput && doNumber) {
                        doInput.value = doNumber;
                        doInput.focus();
                        
                        // Scroll ke form pencarian dengan smooth behavior
                        if (doInput.scrollIntoView) {
                            doInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        }
                    }
                } catch (error) {
                    Utils.handleError(error, 'use button click');
                }
            });
        });
    } catch (error) {
        Utils.handleError(error, 'setupDummyTableButtons');
    }
}

