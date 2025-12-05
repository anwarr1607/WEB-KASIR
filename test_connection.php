<?php
/**
 * QUICK DATABASE CONNECTION TEST
 */

echo "=== DATABASE CONNECTION TEST ===\n\n";

// Test 1: Basic MySQL Connection
echo "1. Testing basic MySQL connection...\n";
try {
    $pdo = new PDO("mysql:host=localhost", "root", "");
    echo "✅ MySQL server connection OK\n";
} catch (PDOException $e) {
    echo "❌ MySQL server connection failed: " . $e->getMessage() . "\n";
    echo "\n🔧 SOLUTIONS:\n";
    echo "1. Start XAMPP Control Panel\n";
    echo "2. Click 'Start' for Apache and MySQL\n";
    echo "3. Wait for green status\n";
    echo "4. Try again\n";
    exit;
}

// Test 2: Check if database exists
echo "\n2. Checking if database exists...\n";
try {
    $stmt = $pdo->query("SHOW DATABASES LIKE 'kasir_db'");
    $result = $stmt->fetch();
    
    if ($result) {
        echo "✅ Database 'kasir_db' exists\n";
    } else {
        echo "⚠️  Database 'kasir_db' not found\n";
        echo "🔧 Run setup_database.php to create it\n";
    }
} catch (PDOException $e) {
    echo "❌ Database check failed: " . $e->getMessage() . "\n";
}

// Test 3: Test with kasir_db
echo "\n3. Testing connection to kasir_db...\n";
try {
    $pdo = new PDO("mysql:host=localhost;dbname=kasir_db", "root", "");
    echo "✅ kasir_db connection OK\n";
    
    // Test users table
    $stmt = $pdo->query("SHOW TABLES LIKE 'users'");
    $result = $stmt->fetch();
    
    if ($result) {
        echo "✅ Users table exists\n";
        
        // Count users
        $stmt = $pdo->query("SELECT COUNT(*) FROM users");
        $count = $stmt->fetchColumn();
        echo "✅ Found $count users in database\n";
    } else {
        echo "⚠️  Users table not found\n";
        echo "🔧 Run setup_database.php to create tables\n";
    }
    
} catch (PDOException $e) {
    echo "❌ kasir_db connection failed: " . $e->getMessage() . "\n";
    echo "🔧 Run setup_database.php to create database\n";
}

// Test 4: Test config.php
echo "\n4. Testing config.php...\n";
try {
    ob_start();
    include 'api/config.php';
    $output = ob_get_clean();
    
    if (isset($pdo)) {
        echo "✅ config.php loaded successfully\n";
        echo "✅ PDO connection established\n";
    } else {
        echo "❌ config.php failed to create PDO connection\n";
    }
} catch (Exception $e) {
    echo "❌ config.php error: " . $e->getMessage() . "\n";
}

echo "\n=== TEST COMPLETE ===\n";
echo "🎯 If all tests pass, try: http://localhost/web%20kasir/\n";
echo "🔧 If tests fail, run: http://localhost/web%20kasir/setup_database.php\n";
?>