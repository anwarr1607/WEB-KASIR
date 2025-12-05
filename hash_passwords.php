<?php
require_once 'api/config.php';

echo "=== HASH PASSWORD SCRIPT ===\n";
echo "Mengupdate password existing menjadi hashed...\n\n";

try {
    // Data password yang akan di-hash
    $passwords = [
        'demo@kasir.com' => 'demo123',
        'admin@kasir.com' => 'admin123', 
        'kasir1@kasir.com' => 'kasir123'
    ];
    
    foreach ($passwords as $email => $plainPassword) {
        $hashedPassword = password_hash($plainPassword, PASSWORD_DEFAULT);
        
        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE email = ?");
        $result = $stmt->execute([$hashedPassword, $email]);
        
        if ($result) {
            echo "✅ Password untuk $email berhasil di-hash\n";
        } else {
            echo "❌ Gagal update password untuk $email\n";
        }
    }
    
    echo "\n=== SELESAI ===\n";
    echo "Semua password telah di-hash dengan aman.\n";
    echo "HAPUS FILE INI setelah selesai untuk keamanan!\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
?>