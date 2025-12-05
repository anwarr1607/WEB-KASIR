// Data dummy untuk produk kasir
window.dataBahanAjar = [
    {
        kode: "A11",
        nama: "Sampoerna Mild",
        stok: 150,
        status: "Tersedia",
        harga: 20000,
        kategori: "Rokok"
    },
    {
        kode: "A12",
        nama: "Djarum Super",
        stok: 75,
        status: "Tersedia",
        harga: 35000,
        kategori: "Rokok"
    },
    {
        kode: "A13",
        nama: "Dunhill",
        stok: 50,
        status: "Terbatas",
        harga: 30000,
        kategori: "Rokok"
    },
    {
        kode: "B01",
        nama: "Aqua 600ml",
        stok: 200,
        status: "Tersedia",
        harga: 3000,
        kategori: "Minuman"
    },
    {
        kode: "C01",
        nama: "Indomie Goreng",
        stok: 100,
        status: "Tersedia",
        harga: 3500,
        kategori: "Makanan"
    }
];

// Data dummy untuk transaksi/pengiriman
window.dataPengiriman = [
    // Oktober 2023
    {
        noDO: "DO2023001",
        namaMahasiswa: "A13",
        status: "Dikirim",
        progress: 75,
        ekspedisi: "Rp 20.000",
        tanggalKirim: "2023-10-15",
        totalPembayaran: 130000,
        waktu: "09:15",
        items: [
            { kode: "A13", nama: "Dunhill", qty: 4, harga: 30000 },
            { kode: "B01", nama: "Aqua 600ml", qty: 10, harga: 3000 }
        ]
    },
    {
        noDO: "DO2023002",
        namaMahasiswa: "A12",
        status: "Selesai",
        progress: 100,
        ekspedisi: "Rp 35.000",
        tanggalKirim: "2023-10-05",
        totalPembayaran: 190000,
        waktu: "11:30",
        items: [
            { kode: "A12", nama: "Djarum Super", qty: 5, harga: 35000 },
            { kode: "C01", nama: "Indomie Goreng", qty: 5, harga: 3500 }
        ]
    },
    {
        noDO: "DO2023003",
        namaMahasiswa: "A11",
        status: "Diproses",
        progress: 50,
        ekspedisi: "Rp 30.000",
        tanggalKirim: "2023-10-20",
        totalPembayaran: 300000,
        waktu: "08:30",
        items: [
            { kode: "A11", nama: "Sampoerna Mild", qty: 15, harga: 20000 }
        ]
    },
    {
        noDO: "DO2023004",
        namaMahasiswa: "B01",
        status: "Selesai",
        progress: 100,
        ekspedisi: "Rp 15.000",
        tanggalKirim: "2023-10-20",
        totalPembayaran: 60000,
        waktu: "10:15",
        items: [
            { kode: "B01", nama: "Aqua 600ml", qty: 20, harga: 3000 }
        ]
    },
    {
        noDO: "DO2023005",
        namaMahasiswa: "C01",
        status: "Selesai",
        progress: 100,
        ekspedisi: "Rp 10.000",
        tanggalKirim: "2023-10-20",
        totalPembayaran: 52500,
        waktu: "12:45",
        items: [
            { kode: "C01", nama: "Indomie Goreng", qty: 15, harga: 3500 }
        ]
    },
    {
        noDO: "DO2023006",
        namaMahasiswa: "A12",
        status: "Selesai",
        progress: 100,
        ekspedisi: "Rp 25.000",
        tanggalKirim: "2023-10-20",
        totalPembayaran: 175000,
        waktu: "14:20",
        items: [
            { kode: "A12", nama: "Djarum Super", qty: 5, harga: 35000 }
        ]
    },
    {
        noDO: "DO2023007",
        namaMahasiswa: "A13",
        status: "Selesai",
        progress: 100,
        ekspedisi: "Rp 20.000",
        tanggalKirim: "2023-10-20",
        totalPembayaran: 120000,
        waktu: "16:30",
        items: [
            { kode: "A13", nama: "Dunhill", qty: 4, harga: 30000 }
        ]
    },
    // September 2023
    {
        noDO: "DO2023008",
        namaMahasiswa: "A11",
        status: "Selesai",
        progress: 100,
        ekspedisi: "Rp 25.000",
        tanggalKirim: "2023-09-15",
        totalPembayaran: 200000,
        waktu: "10:30",
        items: [
            { kode: "A11", nama: "Sampoerna Mild", qty: 10, harga: 20000 }
        ]
    },
    {
        noDO: "DO2023009",
        namaMahasiswa: "A12",
        status: "Selesai",
        progress: 100,
        ekspedisi: "Rp 30.000",
        tanggalKirim: "2023-09-10",
        totalPembayaran: 350000,
        waktu: "14:15",
        items: [
            { kode: "A12", nama: "Djarum Super", qty: 10, harga: 35000 }
        ]
    },
    {
        noDO: "DO2023010",
        namaMahasiswa: "B01",
        status: "Selesai",
        progress: 100,
        ekspedisi: "Rp 12.000",
        tanggalKirim: "2023-09-25",
        totalPembayaran: 90000,
        waktu: "16:45",
        items: [
            { kode: "B01", nama: "Aqua 600ml", qty: 30, harga: 3000 }
        ]
    },
    // Agustus 2023
    {
        noDO: "DO2023011",
        namaMahasiswa: "A13",
        status: "Selesai",
        progress: 100,
        ekspedisi: "Rp 22.000",
        tanggalKirim: "2023-08-20",
        totalPembayaran: 240000,
        waktu: "11:20",
        items: [
            { kode: "A13", nama: "Dunhill", qty: 8, harga: 30000 }
        ]
    },
    {
        noDO: "DO2023012",
        namaMahasiswa: "C01",
        status: "Selesai",
        progress: 100,
        ekspedisi: "Rp 8.000",
        tanggalKirim: "2023-08-15",
        totalPembayaran: 70000,
        waktu: "13:30",
        items: [
            { kode: "C01", nama: "Indomie Goreng", qty: 20, harga: 3500 }
        ]
    },
    // Juli 2023
    {
        noDO: "DO2023013",
        namaMahasiswa: "A11",
        status: "Selesai",
        progress: 100,
        ekspedisi: "Rp 20.000",
        tanggalKirim: "2023-07-10",
        totalPembayaran: 160000,
        waktu: "09:45",
        items: [
            { kode: "A11", nama: "Sampoerna Mild", qty: 8, harga: 20000 }
        ]
    },
    {
        noDO: "DO2023014",
        namaMahasiswa: "A12",
        status: "Selesai",
        progress: 100,
        ekspedisi: "Rp 28.000",
        tanggalKirim: "2023-07-25",
        totalPembayaran: 280000,
        waktu: "15:20",
        items: [
            { kode: "A12", nama: "Djarum Super", qty: 8, harga: 35000 }
        ]
    },
    // Data 2022
    {
        noDO: "DO2022001",
        namaMahasiswa: "A11",
        status: "Selesai",
        progress: 100,
        ekspedisi: "Rp 18.000",
        tanggalKirim: "2022-12-15",
        totalPembayaran: 180000,
        waktu: "10:30",
        items: [
            { kode: "A11", nama: "Sampoerna Mild", qty: 9, harga: 20000 }
        ]
    },
    {
        noDO: "DO2022002",
        namaMahasiswa: "A12",
        status: "Selesai",
        progress: 100,
        ekspedisi: "Rp 25.000",
        tanggalKirim: "2022-11-20",
        totalPembayaran: 315000,
        waktu: "14:15",
        items: [
            { kode: "A12", nama: "Djarum Super", qty: 9, harga: 35000 }
        ]
    }
];

// Data dummy untuk user (untuk development)
window.dummyUsers = [
    {
        email: "demo@kasir.com",
        password: "demo123", // Dalam aplikasi nyata, ini harus di-hash
        name: "Demo User",
        role: "kasir"
    },
    {
        email: "admin@kasir.com",
        password: "admin123",
        name: "Administrator",
        role: "admin"
    }
];

// Fungsi utility untuk data
window.DataUtils = {
    // Cari produk berdasarkan kode
    findProductByCode: (code) => {
        return window.dataBahanAjar?.find(item => item.kode === code) || null;
    },
    
    // Cari transaksi berdasarkan nomor DO
    findTransactionByDO: (doNumber) => {
        return window.dataPengiriman?.find(item => item.noDO === doNumber) || null;
    },
    
    // Update stok produk
    updateProductStock: (code, newStock) => {
        const product = window.DataUtils.findProductByCode(code);
        if (product) {
            product.stok = Math.max(0, newStock);
            product.status = newStock > 10 ? 'Tersedia' : newStock > 0 ? 'Terbatas' : 'Habis';
            return true;
        }
        return false;
    },
    
    // Validasi data produk
    validateProduct: (product) => {
        return product && 
               typeof product.kode === 'string' && product.kode.length > 0 &&
               typeof product.nama === 'string' && product.nama.length > 0 &&
               typeof product.stok === 'number' && product.stok >= 0 &&
               typeof product.harga === 'number' && product.harga > 0;
    },
    
    // Filter transaksi berdasarkan tanggal
    filterTransactionsByDate: (date) => {
        return window.dataPengiriman?.filter(item => item.tanggalKirim === date) || [];
    },
    
    // Hitung total penjualan
    calculateTotalSales: (transactions) => {
        return transactions.reduce((total, item) => total + item.totalPembayaran, 0);
    },
    
    // Hitung total item terjual
    calculateTotalItems: (transactions) => {
        return transactions.reduce((total, transaction) => {
            return total + transaction.items.reduce((itemTotal, item) => itemTotal + item.qty, 0);
        }, 0);
    },
    
    // Format rupiah
    formatRupiah: (amount) => {
        return 'Rp ' + amount.toLocaleString('id-ID');
    }
};

// Fungsi untuk laporan
window.LaporanUtils = {
    // Generate laporan harian
    generateDailyReport: (selectedDate) => {
        const transactions = window.DataUtils.filterTransactionsByDate(selectedDate);
        const totalSales = window.DataUtils.calculateTotalSales(transactions);
        const totalItems = window.DataUtils.calculateTotalItems(transactions);
        
        return {
            transactions,
            totalSales,
            totalTransactions: transactions.length,
            totalItems,
            date: selectedDate
        };
    },
    
    // Update tampilan summary cards
    updateSummaryCards: (report) => {
        document.getElementById('totalPenjualan').textContent = window.DataUtils.formatRupiah(report.totalSales);
        document.getElementById('jumlahTransaksi').textContent = `${report.totalTransactions} transaksi`;
        document.getElementById('produkTerjual').textContent = `${report.totalItems} item`;
    },
    
    // Update tabel transaksi
    updateTransactionTable: (transactions) => {
        const tableBody = document.getElementById('laporanTableBody');
        if (!tableBody) return;
        
        tableBody.innerHTML = '';
        
        if (transactions.length === 0) {
            tableBody.innerHTML = '<tr><td colspan="6" style="text-align: center;">Tidak ada transaksi</td></tr>';
            return;
        }
        
        transactions.forEach(transaction => {
            transaction.items.forEach(item => {
                const row = document.createElement('tr');
                const statusClass = transaction.status === 'Selesai' ? 'status-selesai' : 
                                  transaction.status === 'Diproses' ? 'status-diproses' : 'status-dikirim';
                
                row.innerHTML = `
                    <td>${transaction.tanggalKirim} ${transaction.waktu || ''}</td>
                    <td>${transaction.noDO}</td>
                    <td>${item.nama}</td>
                    <td>${item.qty}</td>
                    <td>${window.DataUtils.formatRupiah(item.qty * item.harga)}</td>
                    <td><span class="status-badge ${statusClass}">${transaction.status}</span></td>
                `;
                
                tableBody.appendChild(row);
            });
        });
    }
}

// Log untuk debugging
console.log('Data dummy berhasil dimuat:', {
    produk: window.dataBahanAjar?.length || 0,
    transaksi: window.dataPengiriman?.length || 0,
    users: window.dummyUsers?.length || 0
});  