<?php
session_start();

// Jika sudah login, redirect ke dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

// Proses login
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    require_once 'api/config.php';
    
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if (!empty($email) && !empty($password)) {
        try {
            $stmt = $pdo->prepare("SELECT id, nama, email, password, role FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($user && $password === $user['password']) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['nama'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_role'] = $user['role'];
                
                header('Location: dashboard.php');
                exit;
            } else {
                $error = 'Email atau password salah';
            }
        } catch(PDOException $e) {
            $error = 'Database error: ' . $e->getMessage();
        }
    } else {
        $error = 'Email dan password harus diisi';
    }
}

// Proses registrasi
if (isset($_POST['register'])) {
    require_once 'api/config.php';
    
    $nama = $_POST['regName'] ?? '';
    $email = $_POST['regEmail'] ?? '';
    $password = $_POST['regPassword'] ?? '';
    $confirmPassword = $_POST['regConfirmPassword'] ?? '';
    
    if (!empty($nama) && !empty($email) && !empty($password) && !empty($confirmPassword)) {
        if ($password === $confirmPassword) {
            if (strlen($password) >= 6) {
                try {
                    // Cek email sudah ada
                    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
                    $stmt->execute([$email]);
                    
                    if (!$stmt->fetch()) {
                        // Insert user baru
                        $stmt = $pdo->prepare("INSERT INTO users (nama, email, password, role) VALUES (?, ?, ?, 'kasir')");
                        $stmt->execute([$nama, $email, $password]);
                        
                        $success = 'Registrasi berhasil! Silakan login.';
                    } else {
                        $register_error = 'Email sudah terdaftar';
                    }
                } catch(PDOException $e) {
                    $register_error = 'Database error: ' . $e->getMessage();
                }
            } else {
                $register_error = 'Password harus minimal 6 karakter';
            }
        } else {
            $register_error = 'Konfirmasi password tidak sesuai';
        }
    } else {
        $register_error = 'Semua field harus diisi';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - KASIR</title>
    <link rel="stylesheet" href="sty.css">
</head>
<body>
    <div class="login-container">
        <div class="login-form">
            <div class="logo-section">
                <img src="foto.jpeg" alt="Logo UT" class="logo">
                <h1>KASIR</h1>
                <p>SISTEM MANAGEMENT KASIR</p>
            </div>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-error"><?= $error ?></div>
            <?php endif; ?>
            
            <?php if (isset($success)): ?>
                <div class="alert alert-success"><?= $success ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <div class="form-options">
                    <button type="button" id="forgotPasswordBtn" class="link-btn">Lupa Password?</button>
                </div>
                
                <button type="submit" class="btn-primary">Masuk</button>
                
                <div class="register-section">
                    <p>Belum punya akun? <button type="button" id="registerBtn" class="link-btn">Daftar</button></p>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Lupa Password -->
    <div id="forgotPasswordModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Lupa Password</h2>
            <form>
                <div class="form-group">
                    <label for="resetEmail">Email</label>
                    <input type="email" id="resetEmail" name="resetEmail" required>
                </div>
                <button type="button" class="btn-primary" onclick="alert('Fitur akan segera tersedia')">Kirim Link Reset</button>
            </form>
        </div>
    </div>

    <!-- Modal Daftar -->
    <div id="registerModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Daftar Akun Baru</h2>
            
            <?php if (isset($register_error)): ?>
                <div class="alert alert-error"><?= $register_error ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label for="regName">Nama Lengkap</label>
                    <input type="text" id="regName" name="regName" required>
                </div>
                <div class="form-group">
                    <label for="regEmail">Email</label>
                    <input type="email" id="regEmail" name="regEmail" required>
                </div>
                <div class="form-group">
                    <label for="regPassword">Password</label>
                    <input type="password" id="regPassword" name="regPassword" required>
                </div>
                <div class="form-group">
                    <label for="regConfirmPassword">Konfirmasi Password</label>
                    <input type="password" id="regConfirmPassword" name="regConfirmPassword" required>
                </div>
                <button type="submit" name="register" class="btn-primary">Daftar</button>
            </form>
        </div>
    </div>

    <script>
    // Modal functionality
    document.getElementById('registerBtn').addEventListener('click', function() {
        document.getElementById('registerModal').style.display = 'block';
    });
    
    document.getElementById('forgotPasswordBtn').addEventListener('click', function() {
        document.getElementById('forgotPasswordModal').style.display = 'block';
    });
    
    document.querySelectorAll('.close').forEach(button => {
        button.addEventListener('click', function() {
            this.closest('.modal').style.display = 'none';
        });
    });
    
    window.addEventListener('click', function(event) {
        if (event.target.classList.contains('modal')) {
            event.target.style.display = 'none';
        }
    });
    </script>
</body>
</html>