<?php
/**
 * BACKUP SCRIPT
 * Jalankan via cron job untuk backup otomatis
 * Contoh cron: 0 2 * * * /usr/bin/php /path/to/backup.php
 */

require_once 'api/config.php';

class BackupManager {
    private $pdo;
    private $backupPath;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->backupPath = __DIR__ . '/backup/';
        
        if (!is_dir($this->backupPath)) {
            mkdir($this->backupPath, 0700, true);
        }
    }
    
    public function createDatabaseBackup() {
        $filename = 'kasir_db_' . date('Y-m-d_H-i-s') . '.sql';
        $filepath = $this->backupPath . $filename;
        
        $host = $_ENV['DB_HOST'];
        $dbname = $_ENV['DB_NAME'];
        $username = $_ENV['DB_USER'];
        $password = $_ENV['DB_PASS'];
        
        $command = "mysqldump --host=$host --user=$username --password=$password $dbname > $filepath";
        
        exec($command, $output, $return_code);
        
        if ($return_code === 0) {
            echo "✅ Database backup created: $filename\n";
            return $filepath;
        } else {
            echo "❌ Database backup failed\n";
            return false;
        }
    }
    
    public function createFileBackup() {
        $filename = 'kasir_files_' . date('Y-m-d_H-i-s') . '.tar.gz';
        $filepath = $this->backupPath . $filename;
        
        $excludes = '--exclude=backup --exclude=logs --exclude=cache --exclude=.git';
        $command = "tar -czf $filepath $excludes .";
        
        exec($command, $output, $return_code);
        
        if ($return_code === 0) {
            echo "✅ File backup created: $filename\n";
            return $filepath;
        } else {
            echo "❌ File backup failed\n";
            return false;
        }
    }
    
    public function cleanOldBackups($days = 30) {
        $files = glob($this->backupPath . '*');
        $now = time();
        $deleted = 0;
        
        foreach ($files as $file) {
            if (is_file($file)) {
                if ($now - filemtime($file) >= 60 * 60 * 24 * $days) {
                    unlink($file);
                    $deleted++;
                }
            }
        }
        
        echo "🗑️  Deleted $deleted old backup files\n";
    }
    
    public function logBackup($type, $filename, $status) {
        try {
            $stmt = $this->pdo->prepare("
                INSERT INTO backup_log (type, filename, status, created_at) 
                VALUES (?, ?, ?, NOW())
            ");
            $stmt->execute([$type, $filename, $status]);
        } catch (Exception $e) {
            echo "⚠️  Could not log backup: " . $e->getMessage() . "\n";
        }
    }
}

// Create backup log table if not exists
try {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS backup_log (
            id INT PRIMARY KEY AUTO_INCREMENT,
            type ENUM('database', 'files') NOT NULL,
            filename VARCHAR(255) NOT NULL,
            status ENUM('success', 'failed') NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
} catch (Exception $e) {
    echo "⚠️  Could not create backup_log table: " . $e->getMessage() . "\n";
}

// Run backup
echo "=== KASIR BACKUP SCRIPT ===\n";
echo "Started at: " . date('Y-m-d H:i:s') . "\n\n";

$backup = new BackupManager($pdo);

// Database backup
$dbBackup = $backup->createDatabaseBackup();
if ($dbBackup) {
    $backup->logBackup('database', basename($dbBackup), 'success');
} else {
    $backup->logBackup('database', '', 'failed');
}

// File backup
$fileBackup = $backup->createFileBackup();
if ($fileBackup) {
    $backup->logBackup('files', basename($fileBackup), 'success');
} else {
    $backup->logBackup('files', '', 'failed');
}

// Clean old backups
$backup->cleanOldBackups(30);

echo "\n=== BACKUP COMPLETE ===\n";
echo "Finished at: " . date('Y-m-d H:i:s') . "\n";
?>