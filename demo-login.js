/**
 * DEMO LOGIN UNTUK GITHUB PAGES
 * Simulasi login tanpa PHP untuk demo online
 */

// Demo users untuk GitHub Pages
const demoUsers = [
    {
        email: 'demo@kasir.com',
        password: 'demo123',
        nama: 'Demo User',
        role: 'kasir'
    },
    {
        email: 'admin@kasir.com', 
        password: 'admin123',
        nama: 'Administrator',
        role: 'admin'
    }
];

// Override login function untuk demo
function setupDemoLogin() {
    const loginForm = document.getElementById('loginForm');
    if (!loginForm) return;
    
    loginForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const email = document.getElementById('email')?.value?.trim();
        const password = document.getElementById('password')?.value;
        
        // Validasi input
        if (!email || !password) {
            alert('Email dan password harus diisi');
            return;
        }
        
        // Cek demo user
        const user = demoUsers.find(u => u.email === email && u.password === password);
        
        if (user) {
            // Simpan session
            sessionStorage.setItem('isLoggedIn', 'true');
            sessionStorage.setItem('userEmail', user.email);
            sessionStorage.setItem('userName', user.nama);
            sessionStorage.setItem('userRole', user.role);
            
            alert('Login berhasil! (Demo Mode)');
            window.location.href = 'dashboard.html';
        } else {
            alert('Email atau password salah');
        }
    });
}

// Override register function untuk demo
function setupDemoRegister() {
    const registerForm = document.getElementById('registerForm');
    if (!registerForm) return;
    
    registerForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const name = document.getElementById('regName')?.value?.trim();
        const email = document.getElementById('regEmail')?.value?.trim();
        const password = document.getElementById('regPassword')?.value;
        const confirmPassword = document.getElementById('regConfirmPassword')?.value;
        
        // Validasi
        if (!name || !email || !password || !confirmPassword) {
            alert('Semua field harus diisi');
            return;
        }
        
        if (password !== confirmPassword) {
            alert('Konfirmasi password tidak sesuai');
            return;
        }
        
        if (password.length < 6) {
            alert('Password harus minimal 6 karakter');
            return;
        }
        
        // Simulasi registrasi berhasil
        alert('Registrasi berhasil! (Demo Mode)\nSilakan login dengan akun demo yang tersedia.');
        document.getElementById('registerModal').style.display = 'none';
        registerForm.reset();
    });
}

// Initialize demo functions
document.addEventListener('DOMContentLoaded', function() {
    // Cek jika di GitHub Pages
    if (window.location.hostname.includes('github.io')) {
        console.log('🌐 Running in GitHub Pages Demo Mode');
        
        // Override original functions
        setupDemoLogin();
        setupDemoRegister();
        
        // Show demo notice
        const demoNotice = document.createElement('div');
        demoNotice.innerHTML = `
            <div style="background: #fff3cd; border: 1px solid #ffeaa7; padding: 10px; margin: 10px; border-radius: 5px; text-align: center;">
                <strong>🌐 DEMO MODE</strong><br>
                Login: demo@kasir.com / demo123<br>
                Admin: admin@kasir.com / admin123
            </div>
        `;
        document.body.insertBefore(demoNotice, document.body.firstChild);
    }
});