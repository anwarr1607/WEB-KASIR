/**
 * LAPORAN JAVASCRIPT
 * Fungsi untuk mengelola laporan harian, bulanan, dan tahunan
 */

// Setup laporan harian
function setupLaporanHarian() {
    // Load semua transaksi terbaru
    loadAllTransactions();
}

// Load semua transaksi terbaru
function loadAllTransactions() {
    try {
        // Ambil semua transaksi dan urutkan berdasarkan tanggal + waktu terbaru
        const allTransactions = [...window.dataPengiriman].sort((a, b) => {
            const dateA = new Date(a.tanggalKirim + ' ' + (a.waktu || '00:00'));
            const dateB = new Date(b.tanggalKirim + ' ' + (b.waktu || '00:00'));
            return dateB - dateA; // Terbaru dulu
        });
        
        const totalSales = window.DataUtils.calculateTotalSales(allTransactions);
        const totalItems = window.DataUtils.calculateTotalItems(allTransactions);
        
        // Update summary cards
        document.getElementById('totalPenjualan').textContent = window.DataUtils.formatRupiah(totalSales);
        document.getElementById('jumlahTransaksi').textContent = `${allTransactions.length} transaksi`;
        document.getElementById('produkTerjual').textContent = `${totalItems} item`;
        
        // Update tabel dengan semua transaksi
        window.LaporanUtils.updateTransactionTable(allTransactions);
        
        console.log('Semua transaksi loaded:', allTransactions.length);
    } catch (error) {
        console.error('Error loading all transactions:', error);
    }
}

// Setup laporan bulanan
function setupLaporanBulanan() {
    // Load semua data bulanan
    loadAllMonthlyData();
}

// Load laporan bulanan
function loadLaporanBulanan(bulan, tahun) {
    try {
        // Filter transaksi berdasarkan bulan dan tahun
        const transactions = window.dataPengiriman?.filter(item => {
            const date = new Date(item.tanggalKirim);
            return date.getMonth() + 1 == bulan && date.getFullYear() == tahun;
        }) || [];
        
        const totalSales = window.DataUtils.calculateTotalSales(transactions);
        const totalItems = window.DataUtils.calculateTotalItems(transactions);
        
        // Update summary
        document.getElementById('totalPenjualanBulanan').textContent = window.DataUtils.formatRupiah(totalSales);
        document.getElementById('jumlahTransaksiBulanan').textContent = `${transactions.length} transaksi`;
        document.getElementById('produkTerjualBulanan').textContent = `${totalItems} item`;
        
        // Update tabel bulanan
        updateTabelBulanan(transactions);
        
    } catch (error) {
        console.error('Error loading laporan bulanan:', error);
    }
}

// Update tabel laporan bulanan
function updateTabelBulanan(transactions) {
    const tableBody = document.getElementById('laporanBulananTableBody');
    if (!tableBody) return;
    
    tableBody.innerHTML = '';
    
    if (transactions.length === 0) {
        tableBody.innerHTML = '<tr><td colspan=\"5\" style=\"text-align: center;\">Tidak ada transaksi pada bulan ini</td></tr>';
        return;
    }
    
    // Group by date
    const groupedByDate = {};
    transactions.forEach(transaction => {
        const date = transaction.tanggalKirim;
        if (!groupedByDate[date]) {
            groupedByDate[date] = [];
        }
        groupedByDate[date].push(transaction);
    });
    
    // Display grouped data
    Object.keys(groupedByDate).sort().forEach(date => {
        const dayTransactions = groupedByDate[date];
        const dayTotal = window.DataUtils.calculateTotalSales(dayTransactions);
        const dayItems = window.DataUtils.calculateTotalItems(dayTransactions);
        
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${date}</td>
            <td>${dayTransactions.length}</td>
            <td>${dayItems}</td>
            <td>${window.DataUtils.formatRupiah(dayTotal)}</td>
            <td><button class="btn-small" onclick="showDetailHarian('${date}')">Detail</button></td>
        `;
        tableBody.appendChild(row);
    });
}

// Show detail harian dari laporan bulanan
function showDetailHarian(date) {
    // Redirect ke laporan harian dengan tanggal tertentu
    window.location.href = `laporan-harian.html?date=${date}`;
}

// Setup laporan tahunan
function setupLaporanTahunan() {
    // Load semua data tahunan
    loadAllYearlyData();
}

// Load semua data bulanan
function loadAllMonthlyData() {
    try {
        const allTransactions = window.dataPengiriman || [];
        const totalSales = window.DataUtils.calculateTotalSales(allTransactions);
        const totalItems = window.DataUtils.calculateTotalItems(allTransactions);
        
        // Update summary
        document.getElementById('totalPenjualanBulanan').textContent = window.DataUtils.formatRupiah(totalSales);
        document.getElementById('jumlahTransaksiBulanan').textContent = `${allTransactions.length} transaksi`;
        document.getElementById('produkTerjualBulanan').textContent = `${totalItems} item`;
        
        // Group by month-year
        const groupedByMonth = {};
        allTransactions.forEach(transaction => {
            const date = new Date(transaction.tanggalKirim);
            const monthYear = `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}`;
            if (!groupedByMonth[monthYear]) {
                groupedByMonth[monthYear] = [];
            }
            groupedByMonth[monthYear].push(transaction);
        });
        
        // Update tabel
        const tableBody = document.getElementById('laporanBulananTableBody');
        if (tableBody) {
            tableBody.innerHTML = '';
            
            Object.keys(groupedByMonth).sort().reverse().forEach(monthYear => {
                const monthTransactions = groupedByMonth[monthYear];
                const monthTotal = window.DataUtils.calculateTotalSales(monthTransactions);
                const monthItems = window.DataUtils.calculateTotalItems(monthTransactions);
                
                const [year, month] = monthYear.split('-');
                const monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
                const monthName = monthNames[parseInt(month) - 1];
                
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${monthName} ${year}</td>
                    <td>${monthTransactions.length}</td>
                    <td>${monthItems}</td>
                    <td>${window.DataUtils.formatRupiah(monthTotal)}</td>
                    <td><button class="btn-small" onclick="showDetailHarian('${monthYear}')">Detail</button></td>
                `;
                tableBody.appendChild(row);
            });
        }
        
    } catch (error) {
        console.error('Error loading monthly data:', error);
    }
}

// Load semua data tahunan
function loadAllYearlyData() {
    try {
        const allTransactions = window.dataPengiriman || [];
        const totalSales = window.DataUtils.calculateTotalSales(allTransactions);
        const totalItems = window.DataUtils.calculateTotalItems(allTransactions);
        const avgPerTransaction = allTransactions.length > 0 ? totalSales / allTransactions.length : 0;
        
        // Update summary
        document.getElementById('totalPenjualanTahunan').textContent = window.DataUtils.formatRupiah(totalSales);
        document.getElementById('jumlahTransaksiTahunan').textContent = `${allTransactions.length} transaksi`;
        document.getElementById('produkTerjualTahunan').textContent = `${totalItems} item`;
        document.getElementById('rataRataTransaksi').textContent = window.DataUtils.formatRupiah(avgPerTransaction);
        
        // Group by year
        const groupedByYear = {};
        allTransactions.forEach(transaction => {
            const year = new Date(transaction.tanggalKirim).getFullYear();
            if (!groupedByYear[year]) {
                groupedByYear[year] = [];
            }
            groupedByYear[year].push(transaction);
        });
        
        // Update tabel
        const tableBody = document.getElementById('laporanTahunanTableBody');
        if (tableBody) {
            tableBody.innerHTML = '';
            
            Object.keys(groupedByYear).sort().reverse().forEach(year => {
                const yearTransactions = groupedByYear[year];
                const yearTotal = window.DataUtils.calculateTotalSales(yearTransactions);
                const yearItems = window.DataUtils.calculateTotalItems(yearTransactions);
                const avgPerMonth = yearTotal / 12;
                
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td><strong>${year}</strong></td>
                    <td>${yearTransactions.length}</td>
                    <td>${yearItems}</td>
                    <td>${window.DataUtils.formatRupiah(yearTotal)}</td>
                    <td>${window.DataUtils.formatRupiah(avgPerMonth)}</td>
                `;
                tableBody.appendChild(row);
            });
        }
        
    } catch (error) {
        console.error('Error loading yearly data:', error);
    }
}

// Update tabel laporan tahunan
function updateTabelTahunan(transactions, tahun) {
    const tableBody = document.getElementById('laporanTahunanTableBody');
    if (!tableBody) return;
    
    tableBody.innerHTML = '';
    
    const monthNames = [
        'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    
    // Group by month
    const groupedByMonth = {};
    for (let i = 0; i < 12; i++) {
        groupedByMonth[i] = [];
    }
    
    transactions.forEach(transaction => {
        const date = new Date(transaction.tanggalKirim);
        const month = date.getMonth();
        groupedByMonth[month].push(transaction);
    });
    
    // Display monthly data
    for (let i = 0; i < 12; i++) {
        const monthTransactions = groupedByMonth[i];
        const monthTotal = window.DataUtils.calculateTotalSales(monthTransactions);
        const monthItems = window.DataUtils.calculateTotalItems(monthTransactions);
        
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${monthNames[i]} ${tahun}</td>
            <td>${monthTransactions.length}</td>
            <td>${monthItems}</td>
            <td>${window.DataUtils.formatRupiah(monthTotal)}</td>
            <td><button class="btn-small" onclick="showDetailBulanan(${i + 1}, ${tahun})">Detail</button></td>
        `;
        tableBody.appendChild(row);
    }
}

// Show detail bulanan dari laporan tahunan
function showDetailBulanan(bulan, tahun) {
    window.location.href = `laporan-bulanan.html?bulan=${bulan}&tahun=${tahun}`;
}

// Check URL parameters untuk auto-load data
function checkURLParameters() {
    const urlParams = new URLSearchParams(window.location.search);
    
    // Untuk laporan harian
    const dateParam = urlParams.get('date');
    if (dateParam && document.getElementById('tanggal')) {
        document.getElementById('tanggal').value = dateParam;
        loadLaporanHarian(dateParam);
    }
    
    // Untuk laporan bulanan
    const bulanParam = urlParams.get('bulan');
    const tahunParam = urlParams.get('tahun');
    if (bulanParam && tahunParam) {
        if (document.getElementById('bulan')) {
            document.getElementById('bulan').value = bulanParam;
            document.getElementById('tahun').value = tahunParam;
            loadLaporanBulanan(bulanParam, tahunParam);
        }
    }
}

// Initialize laporan functions
document.addEventListener('DOMContentLoaded', function() {
    // Check URL parameters first
    checkURLParameters();
    
    // Setup based on current page
    if (window.location.pathname.includes('laporan-harian.html')) {
        setupLaporanHarian();
    } else if (window.location.pathname.includes('laporan-bulanan.html')) {
        setupLaporanBulanan();
    } else if (window.location.pathname.includes('laporan-tahunan.html')) {
        setupLaporanTahunan();
    }
});