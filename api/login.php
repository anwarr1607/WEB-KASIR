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

// Validate input
$email = sanitizeInput($input['email'] ?? '');
$password = $input['password'] ?? '';
$csrf_token = $input['csrf_token'] ?? '';

if (empty($email) || empty($password)) {
    echo json_encode(['success' => false, 'message' => 'Email dan password harus diisi']);
    exit;
}

if (!validateEmail($email)) {
    echo json_encode(['success' => false, 'message' => 'Format email tidak valid']);
    exit;
}

// Rate limiting
if (!checkRateLimit($email, 5, 300)) {
    echo json_encode(['success' => false, 'message' => 'Terlalu banyak percobaan login. Coba lagi dalam 5 menit.']);
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT id, nama, email, password, role, created_at FROM users WHERE email = ? AND status = 'active'");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['password'])) {
        // Regenerate session ID for security
        session_regenerate_id(true);
        
        // Store user session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['login_time'] = time();
        
        // Update last login
        $updateStmt = $pdo->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
        $updateStmt->execute([$user['id']]);
        
        echo json_encode([
            'success' => true,
            'message' => 'Login berhasil',
            'user' => [
                'id' => $user['id'],
                'nama' => $user['nama'],
                'email' => $user['email'],
                'role' => $user['role']
            ],
            'csrf_token' => generateCSRFToken()
        ]);
    } else {
        // Log failed attempt
        error_log("Failed login attempt for email: $email from IP: " . $_SERVER['REMOTE_ADDR']);
        
        echo json_encode(['success' => false, 'message' => 'Email atau password salah']);
    }
} catch(PDOException $e) {
    error_log("Login database error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan sistem']);
}
?>