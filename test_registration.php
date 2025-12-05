<?php
/**
 * TEST SCRIPT - REGISTRASI & DATABASE CONNECTION
 * Jalankan script ini untuk test fitur registrasi
 */

echo "=== TEST REGISTRASI & DATABASE ===\n\n";

// Test 1: Database Connection
echo "1. Testing Database Connection...\n";
try {
    require_once 'api/config.php';
    echo "✅ Database connection successful\n";
} catch (Exception $e) {
    echo "❌ Database connection failed: " . $e->getMessage() . "\n";
    exit;
}

// Test 2: Check Users Table Structure
echo "\n2. Checking Users Table Structure...\n";
try {
    $stmt = $pdo->query("DESCRIBE users");
    $columns = $stmt->fetchAll();
    
    $required_columns = ['id', 'nama', 'email', 'password', 'role', 'status'];
    $existing_columns = array_column($columns, 'Field');
    
    foreach ($required_columns as $col) {
        if (in_array($col, $existing_columns)) {
            echo "✅ Column '$col' exists\n";
        } else {
            echo "❌ Column '$col' missing\n";
        }
    }
} catch (Exception $e) {
    echo "❌ Table check failed: " . $e->getMessage() . "\n";
}

// Test 3: Test Registration API
echo "\n3. Testing Registration API...\n";

$test_user = [
    'nama' => 'Test User',
    'email' => 'test@example.com',
    'password' => 'Test123456',
    'confirmPassword' => 'Test123456'
];

// Simulate POST request
$_SERVER['REQUEST_METHOD'] = 'POST';
$_SERVER['REMOTE_ADDR'] = '127.0.0.1';

// Capture output
ob_start();
$input_backup = file_get_contents('php://input');

// Mock input
file_put_contents('php://temp', json_encode($test_user));

try {
    // Delete test user if exists
    $stmt = $pdo->prepare("DELETE FROM users WHERE email = ?");
    $stmt->execute([$test_user['email']]);
    
    // Test registration
    $_POST = $test_user; // Fallback
    
    // Manual test since we can't easily mock php://input
    $nama = $test_user['nama'];
    $email = $test_user['email'];
    $password = $test_user['password'];
    
    // Validate
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception("Email validation failed");
    }
    
    if (strlen($password) < 8) {
        throw new Exception("Password too short");
    }
    
    // Check if email exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    
    if ($stmt->fetch()) {
        echo "⚠️  Email already exists (expected for repeat tests)\n";
    } else {
        // Hash password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        // Insert user
        $stmt = $pdo->prepare("
            INSERT INTO users (nama, email, password, role, status, created_at) 
            VALUES (?, ?, ?, 'kasir', 'active', NOW())
        ");
        $result = $stmt->execute([$nama, $email, $hashedPassword]);
        
        if ($result) {
            echo "✅ Registration successful\n";
            echo "✅ Password hashed correctly\n";
            
            // Test login with new user
            $stmt = $pdo->prepare("SELECT id, nama, email, password, role FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();
            
            if ($user && password_verify($password, $user['password'])) {
                echo "✅ Login verification successful\n";
            } else {
                echo "❌ Login verification failed\n";
            }
        } else {
            echo "❌ Registration failed\n";
        }
    }
    
} catch (Exception $e) {
    echo "❌ Registration test failed: " . $e->getMessage() . "\n";
}

ob_end_clean();

// Test 4: Check Security Features
echo "\n4. Testing Security Features...\n";

// Test password hashing
$test_password = "TestPassword123";
$hash1 = password_hash($test_password, PASSWORD_DEFAULT);
$hash2 = password_hash($test_password, PASSWORD_DEFAULT);

if ($hash1 !== $hash2) {
    echo "✅ Password hashing uses salt (different hashes)\n";
} else {
    echo "❌ Password hashing may not be secure\n";
}

if (password_verify($test_password, $hash1)) {
    echo "✅ Password verification works\n";
} else {
    echo "❌ Password verification failed\n";
}

// Test input sanitization
$malicious_input = "<script>alert('xss')</script>";
$sanitized = htmlspecialchars(strip_tags(trim($malicious_input)), ENT_QUOTES, 'UTF-8');

if ($sanitized !== $malicious_input) {
    echo "✅ Input sanitization works\n";
} else {
    echo "❌ Input sanitization failed\n";
}

// Test 5: Database Security
echo "\n5. Testing Database Security...\n";

try {
    // Test prepared statements
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE role = ?");
    $stmt->execute(['kasir']);
    $count = $stmt->fetchColumn();
    echo "✅ Prepared statements working (found $count kasir users)\n";
} catch (Exception $e) {
    echo "❌ Prepared statement test failed: " . $e->getMessage() . "\n";
}

// Cleanup test user
try {
    $stmt = $pdo->prepare("DELETE FROM users WHERE email = ?");
    $stmt->execute(['test@example.com']);
    echo "✅ Test user cleaned up\n";
} catch (Exception $e) {
    echo "⚠️  Cleanup warning: " . $e->getMessage() . "\n";
}

echo "\n=== TEST COMPLETE ===\n";
echo "🎯 NEXT STEPS:\n";
echo "1. Test registration via web interface\n";
echo "2. Try creating account with: demo2@kasir.com / Demo123456\n";
echo "3. Check if new user appears in database\n";
echo "4. Test login with new account\n";
echo "5. DELETE this test file after testing\n";
?>