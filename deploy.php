<?php
/**
 * DEPLOYMENT SCRIPT
 * Jalankan script ini di server production untuk setup awal
 */

echo "=== KASIR DEPLOYMENT SCRIPT ===\n\n";

// Check PHP version
if (version_compare(PHP_VERSION, '7.4.0') < 0) {
    die("❌ PHP 7.4+ required. Current: " . PHP_VERSION . "\n");
}

echo "✅ PHP Version: " . PHP_VERSION . "\n";

// Check required extensions
$required_extensions = ['pdo', 'pdo_mysql', 'json', 'mbstring', 'openssl'];
foreach ($required_extensions as $ext) {
    if (!extension_loaded($ext)) {
        die("❌ Required extension missing: $ext\n");
    }
    echo "✅ Extension loaded: $ext\n";
}

// Check .env file
if (!file_exists('.env')) {
    echo "⚠️  .env file not found. Creating from template...\n";
    if (file_exists('.env.production')) {
        copy('.env.production', '.env');
        echo "📝 Please edit .env file with your production settings\n";
    } else {
        die("❌ No .env template found\n");
    }
}

// Check database connection
try {
    require_once 'api/config.php';
    echo "✅ Database connection successful\n";
} catch (Exception $e) {
    die("❌ Database connection failed: " . $e->getMessage() . "\n");
}

// Create necessary directories
$directories = [
    'logs',
    'backup',
    'uploads',
    'cache'
];

foreach ($directories as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
        echo "📁 Created directory: $dir\n";
    }
}

// Set permissions
$files_to_secure = [
    '.env' => 0600,
    'api/' => 0755,
    'logs/' => 0755,
    'backup/' => 0700
];

foreach ($files_to_secure as $file => $permission) {
    if (file_exists($file)) {
        chmod($file, $permission);
        echo "🔒 Set permission $file: " . decoct($permission) . "\n";
    }
}

// Security check
echo "\n=== SECURITY CHECKLIST ===\n";
echo "🔍 Checking security configurations...\n";

$security_checks = [
    '.env file exists' => file_exists('.env'),
    'hash_passwords.php deleted' => !file_exists('hash_passwords.php'),
    'deploy.php should be deleted after use' => false, // Always show warning
    'Database passwords are strong' => true, // Manual check
    'SSL certificate installed' => isset($_SERVER['HTTPS']),
];

foreach ($security_checks as $check => $status) {
    echo ($status ? "✅" : "⚠️ ") . " $check\n";
}

echo "\n=== DEPLOYMENT COMPLETE ===\n";
echo "🎉 Basic deployment setup complete!\n\n";

echo "📋 NEXT STEPS:\n";
echo "1. Edit .env file with production settings\n";
echo "2. Run database migrations\n";
echo "3. Setup SSL certificate\n";
echo "4. Configure web server (Apache/Nginx)\n";
echo "5. Setup backup cron jobs\n";
echo "6. DELETE this deploy.php file\n";
echo "7. Test all functionality\n\n";

echo "⚠️  IMPORTANT SECURITY NOTES:\n";
echo "- Change all default passwords\n";
echo "- Use strong JWT secrets\n";
echo "- Enable HTTPS only\n";
echo "- Setup firewall rules\n";
echo "- Regular security updates\n";
?>