<?php
session_start();

// Set session dummy untuk test
$_SESSION['user_id'] = 1;
$_SESSION['user_name'] = 'Test User';
$_SESSION['user_role'] = 'kasir';

echo "<h2>Test Dashboard</h2>";
echo "<p>Session User ID: " . ($_SESSION['user_id'] ?? 'Not set') . "</p>";
echo "<p>Session User Name: " . ($_SESSION['user_name'] ?? 'Not set') . "</p>";

// Test database
try {
    require_once 'api/config.php';
    echo "<p style='color: green;'>✅ Database connection: OK</p>";
    
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
    $result = $stmt->fetch();
    echo "<p>Total users in database: " . $result['count'] . "</p>";
    
} catch(Exception $e) {
    echo "<p style='color: red;'>❌ Database error: " . $e->getMessage() . "</p>";
}

echo "<p><a href='dashboard.php'>Go to Dashboard</a></p>";
echo "<p><a href='index.php'>Go to Login</a></p>";
?>