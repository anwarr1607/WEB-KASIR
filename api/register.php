<?php
require_once 'config.php';

// Handle OPTIONS request for CORS
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

// Sanitize and validate input
$nama = sanitizeInput($input['nama'] ?? '');
$email = sanitizeInput($input['email'] ?? '');
$password = $input['password'] ?? '';
$confirmPassword = $input['confirmPassword'] ?? '';

// Validation
if (empty($nama) || empty($email) || empty($password)) {
    echo json_encode(['success' => false, 'message' => 'Semua field harus diisi']);
    exit;
}

if (!validateEmail($email)) {
    echo json_encode(['success' => false, 'message' => 'Format email tidak valid']);
    exit;
}

if (strlen($password) < 8) {
    echo json_encode(['success' => false, 'message' => 'Password harus minimal 8 karakter']);
    exit;
}

if ($password !== $confirmPassword) {
    echo json_encode(['success' => false, 'message' => 'Konfirmasi password tidak cocok']);
    exit;
}

// Password strength validation
if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)[a-zA-Z\d@$!%*?&]{8,}$/', $password)) {
    echo json_encode([
        'success' => false, 
        'message' => 'Password harus mengandung minimal 1 huruf besar, 1 huruf kecil, dan 1 angka'
    ]);
    exit;
}

// Rate limiting
if (!checkRateLimit('register_' . $_SERVER['REMOTE_ADDR'], 3, 300)) {
    echo json_encode(['success' => false, 'message' => 'Terlalu banyak percobaan registrasi. Coba lagi dalam 5 menit.']);
    exit;
}

try {
    // Check if email already exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    
    if ($stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Email sudah terdaftar']);
        exit;
    }
    
    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    // Insert new user
    $stmt = $pdo->prepare("
        INSERT INTO users (nama, email, password, role, status, created_at) 
        VALUES (?, ?, ?, 'kasir', 'active', NOW())
    ");
    $result = $stmt->execute([$nama, $email, $hashedPassword]);
    
    if ($result) {
        $userId = $pdo->lastInsertId();
        
        // Log registration
        error_log("New user registered: $email (ID: $userId) from IP: " . $_SERVER['REMOTE_ADDR']);
        
        echo json_encode([
            'success' => true, 
            'message' => 'Registrasi berhasil! Silakan login dengan akun Anda.'
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal membuat akun']);
    }
    
} catch(PDOException $e) {
    error_log("Registration database error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan sistem']);
}
?>